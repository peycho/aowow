<?php
// Exercise the real zone predicates through DBTypeList against disposable MySQL.
namespace Aowow {
    class FixtureLocale { public int $value = 0; public function json() : string { return 'enus'; } }
    class Lang { public static function getLocale() : FixtureLocale { return new FixtureLocale; } }
    class TemplateResponse { public const TAB_DATABASE = 0; }
    interface ICache {}
    trait TrDetailPage {}
    trait TrCache {}
}
namespace {
    if (getenv('AOWOW_TEST_DATABASE') !== 'aowow_security_test_spawns' || (getenv('AOWOW_TEST_DB_HOST') ?: '127.0.0.1') !== '127.0.0.1')
        throw new RuntimeException('Use only the disposable localhost spawn fixture.');
    define('AOWOW_REVISION', 84); define('CLI', true);
    $root = dirname(__DIR__);
    require $root.'/includes/libs/autoload.php';
    foreach (['includes/defines.php', 'includes/type.class.php', 'includes/utilities.php', 'includes/database.php', 'includes/components/dbtypelist.class.php', 'endpoints/zone/zone.php'] as $file)
        require $root.'/'.$file;
}
namespace Aowow {
    class ZoneVisibilityFixture extends DBTypeList {
        protected string $queryBase = 'SELECT q.*, q.id AS ARRAY_KEY FROM ::zone_visibility_fixture q';
        public static int $type = Type::QUEST;
        public function getListviewData() : array { return []; }
        public function getJSGlobals(int $addMask = GLOBALINFO_ANY) : array { return []; }
        public function renderTooltip() : ?string { return null; }
    }
}
namespace {
    $db = new Aowow\DibiConnection(['driver'=>'mysqli', 'host'=>'127.0.0.1', 'port'=>(int)(getenv('AOWOW_TEST_DB_PORT') ?: 3306), 'username'=>'root', 'password'=>'', 'database'=>'aowow_security_test_spawns', 'charset'=>'utf8mb4', 'substitutes'=>[''=>'aowow_']]);
    (new ReflectionProperty(Aowow\DB::class, 'interfaceCache'))->setValue(null, [DB_AOWOW=>$db]);
    (new ReflectionProperty(Aowow\DB::class, 'interfaceTimes'))->setValue(null, [DB_AOWOW=>[time()+3600,3600]]);
    $db->query('CREATE TEMPORARY TABLE ::zone_visibility_fixture (id INT PRIMARY KEY, questSortId INT NOT NULL, cuFlags INT UNSIGNED NOT NULL, flags INT UNSIGNED NOT NULL)');
    foreach ([[1,42,0,0],[2,42,CUSTOM_DISABLED,0],[3,42,CUSTOM_UNAVAILABLE,0],[4,42,0,QUEST_FLAG_UNAVAILABLE],[5,99,0,0],[6,99,CUSTOM_DISABLED,0],[7,99,0,0]] as $row)
        $db->query('INSERT INTO ::zone_visibility_fixture VALUES (%i, %i, %i, %i)', ...$row);
    $build = (new ReflectionClass(Aowow\ZoneBaseResponse::class))->getMethod('questConditions');
    $conditions = fn(bool $staff) => $build->invoke(null, 42, [], [10=>[5=>1,6=>1]], [], [], [], [], $staff);
    $ids = function (array $conditions) : array { $ids = (new Aowow\ZoneVisibilityFixture($conditions))->getFoundIds(); sort($ids); return array_map('intval', $ids); };
    if ($ids($conditions(false)) !== [1,5]) throw new RuntimeException('Public query leaked unavailable quests or excluded available related quests');
    if ($ids($conditions(true)) !== [1,2,3,4,5,6]) throw new RuntimeException('Staff query or category/objective OR grouping is incorrect');
    if ($ids([['id',6]]) !== [6]) throw new RuntimeException('Direct quest ID lookups must remain possible');
    echo "PASS: 3 real SQL zone quest visibility and direct lookup checks\n";
}
