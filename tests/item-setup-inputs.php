<?php
// Exercise the real setup requirements loader independently of the optional sounds step.
namespace Aowow;
define('AOWOW_REVISION', 81); define('CLI', true);
class CLISetup {
    public const int ARGV_PARAM=1, ARGV_OPTIONAL=2;
    public static SetupScript $script;
    public static array $loaded=[];
    public static function registerSetup(string $command,SetupScript $script):void {self::$script=$script;}
    public static function loadDBC(string $name):bool {self::$loaded[]=$name;return true;}
}
require dirname(__DIR__).'/includes/defines.php';
require dirname(__DIR__).'/setup/tools/setupScript.class.php';
require dirname(__DIR__).'/setup/tools/sqlgen/items.ss.php';
if (!CLISetup::$script->fulfillRequirements() || !in_array('material',CLISetup::$loaded,true) || !in_array('itemgroupsounds',CLISetup::$loaded,true))
    throw new \RuntimeException('Fresh item setup must load its own sound metadata DBCs.');
if (array_intersect(['soundentries','soundemitters','soundambience'],CLISetup::$loaded))
    throw new \RuntimeException('Item metadata must not require audio generation inputs.');
require dirname(__DIR__).'/includes/type.class.php';
require dirname(__DIR__).'/setup/tools/sqlgen/spawns.ss.php';
$dependencies=CLISetup::$script->getRemoteDependencies();
foreach (['vehicle_template_accessory','creature_summon_groups','waypoints','areatrigger_scripts'] as $table)
    if (!in_array($table,$dependencies,true)) throw new \RuntimeException('World sync must react to '.$table);
echo "PASS: fresh item metadata inputs and spawn world-sync dependencies\n";
