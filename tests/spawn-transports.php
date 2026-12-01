<?php

// Run with php tests/spawn-transports.php
// Exercises the actual generator without application config, databases or client files.
namespace Aowow;

define('AOWOW_REVISION', 0);
define('CLI', true);

class SetupScript {}

class CLISetup
{
    public const int ARGV_PARAM = 1;
    public const int ARGV_OPTIONAL = 2;
    public static object $script;

    public static function registerSetup(string $mode, object $script) : void
    {
        self::$script = $script;
    }
}

class WorldPosition
{
    public static array $calls = [];

    public static function toZonePos(int $map, float $x, float $y, int $area, int $floor) : array
    {
        self::$calls[] = [$map, $x, $y];

        // Keep coordinates unchanged so the transport offsets can be checked independently.
        return [['areaId' => $area, 'posX' => $x, 'posY' => $y, 'floor' => 0]];
    }
}

$sourceRoot = dirname(__DIR__);
require $sourceRoot.'/includes/type.class.php';
require $sourceRoot.'/setup/tools/sqlgen/spawns.ss.php';

set_error_handler(static function (int $severity, string $message, string $file, int $line) : never
{
    throw new \ErrorException($message, 0, $severity, $file, $line);
});

$script = CLISetup::$script;
$class = new \ReflectionClass($script);
$method = $class->getMethod('transformPoint');
$transportable = $class->getConstant('STEP_FLAG_TRANSPORTABLE');
$waypoint = $class->getConstant('STEP_FLAG_WAYPOINT');
$checks = 0;

function check(mixed $actual, mixed $expected, string $label) : void
{
    global $checks;
    if ($actual !== $expected)
        throw new \RuntimeException($label.': expected '.json_encode($expected).', got '.json_encode($actual));

    $checks++;
}

$point = ['guid' => 25, 'mapId' => 672, 'mapX' => 1, 'mapY' => 2, 'areaId' => 100, 'flags' => 4];
$transports = [
    ['moMapId' => 672, 'mapId' => 1,   'mapX' => 10,  'mapY' => 20],
    ['moMapId' => 672, 'mapId' => 571, 'mapX' => 100, 'mapY' => 200],
    ['moMapId' => 672, 'mapId' => 631, 'mapX' => -30, 'mapY' => -40]
];

// Include an unrelated transport; matching transports are processed in reverse array order.
$unrelated = ['moMapId' => 673, 'mapId' => 530, 'mapX' => 900, 'mapY' => 900];
$cases = [
    'no transports' => [[], $point, $transportable, [[672, 1.0, 2.0]]],
    'different transport map' => [[$unrelated], $point, $transportable, [[672, 1.0, 2.0]]],
    'not transportable' => [[$transports[0]], $point, 0, [[672, 1.0, 2.0]]],
    'world map zero' => [[$transports[0]], array_replace($point, ['mapId' => 0]), $transportable, [[0, 1.0, 2.0]]],
    'one transport' => [[$unrelated, $transports[0]], $point, $transportable, [[1, 11.0, 22.0]]],
    'two transports' => [[$unrelated, $transports[1], $transports[0]], $point, $transportable, [[1, 11.0, 22.0], [571, 101.0, 202.0]]],
    'three transports' => [[$transports[2], $unrelated, $transports[1], $transports[0]], $point, $transportable, [[1, 11.0, 22.0], [571, 101.0, 202.0], [631, -29.0, -38.0]]]
];

foreach ([Type::NPC, Type::OBJECT] as $type)
    foreach ([0, $waypoint] as $mode)
        foreach ($cases as $label => [$mots, $source, $flags, $expected])
        {
            $class->getProperty('transports')->setValue($script, $mots);
            $class->getProperty('vGUIDSs')->setValue($script, [Type::NPC => -40, Type::OBJECT => -40, Type::AREATRIGGER => 0]);
            WorldPosition::$calls = [];
            $notice = '';
            $result = $method->invokeArgs($script, [$source, $type, $flags | $mode, &$notice]);
            $context = $label.' / type '.$type.' / waypoint '.$mode;

            check(WorldPosition::$calls, $expected, $context.' coordinates and destination maps');
            check(count($result), count($expected), $context.' copy count');

            $expectedGuids = [25];
            for ($i = 1; $i < count($expected); $i++)
                $expectedGuids[] = -40 - $i;

            check(array_column($result, 5), $expectedGuids, $context.' original and virtual GUIDs');
            $expectedFlags = 4 | (count($expected) > 1 || $label === 'one transport' ? 672 << 8 : 0);
            check(array_column($result, 4), array_fill(0, count($expected), $expectedFlags), $context.' spawn and passenger flags');

            $counters = $class->getProperty('vGUIDSs')->getValue($script);
            check($counters[$type], -40 - count($expected) + 1, $context.' virtual GUID counter');
            check($counters[$type === Type::NPC ? Type::OBJECT : Type::NPC], -40, $context.' other entity counter');
        }

echo 'PASS: '.$checks.' transport passenger checks'.PHP_EOL;
