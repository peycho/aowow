<?php
// Exercise the real zone classification and bitmask utility without a database.
namespace Aowow {
    class TemplateResponse { public const TAB_DATABASE = 0; }
    interface ICache {}
    trait TrDetailPage {}
    trait TrCache {}
    class Type { public const ZONE = 7, ITEM = 3, NPC = 1, OBJECT = 2; }
    class Cfg {
        public static bool $debug = false;
        public static function get(string $key) : int { return $key === 'DEBUG' ? (int)self::$debug : 3600; }
    }
    class DB {
        public const string OR = 'OR', AND = 'AND';
        public static ?array $row = null;
        public static array $writes = [];
        public static function Aowow() : self { return new self; }
        public function selectRow(string $sql, mixed ...$args) : ?array { return self::$row; }
        public function qry(string $sql, mixed ...$args) : void { self::$writes[] = [$sql, $args]; }
    }
}
namespace {
    define('AOWOW_REVISION', 83);
    require __DIR__.'/../includes/defines.php';
    require __DIR__.'/../includes/utilities.php';
    require __DIR__.'/../endpoints/zone/zone.php';
    require __DIR__.'/../includes/components/profiler.class.php';
    $method = (new ReflectionClass(Aowow\ZoneBaseResponse::class))->getMethod('questIndicators');
    $checks = 0;
    function check(bool $ok, string $message) : void { global $checks; $checks++; if (!$ok) throw new RuntimeException($message); }
    $relations = [10 => [101 => 1], 20 => [102 => 2], -30 => [103 => 3]];
    $items = [0 => 104, 7 => 0];
    $npcs = [10, 20, 99]; $objects = [30, 88];
    $run = fn($id, $requirements = [], $at = []) => $method->invoke(null, $id, $relations, $items, $requirements, $npcs, $objects, $at);
    check($run(101) === 2, 'quest starter');
    check($run(102) === 4, 'quest finisher');
    check($run(103) === 6, 'combined starter and finisher');
    check($run(104) === 10, 'item-start quest, including a zero array key');
    check($run(105, [Aowow\Type::ITEM => [7]]) === 8, 'item objective');
    check($run(105, [Aowow\Type::NPC => [99]]) === 8, 'non-quest-giver NPC objective');
    check($run(105, [Aowow\Type::OBJECT => [88]]) === 8, 'non-quest-giver object objective');
    check($run(105, [], [105]) === 8, 'area-trigger objective');
    check($run(105) === 0, 'unrelated quest');
    $conditions = (new ReflectionClass(Aowow\ZoneBaseResponse::class))->getMethod('questConditions')->invoke(null, 42, [42 => [43]], $relations, $items, $npcs, $objects, [106], true);
    check(in_array(['questSortId', [42, 43]], $conditions, true), 'parent and subzone categories remain searchable');
    check(in_array(['id', [101, 102, 103, 104, 106]], $conditions, true), 'starters, finishers, item starts and area objectives enter the query');
    check(in_array(['reqItemId1', [0, 7]], $conditions, true), 'zone item objective IDs enter the query');
    check(in_array(['reqNpcOrGo1', [10, 20, 99, -30, -88]], $conditions, true), 'ordinary NPC and object objective IDs enter the query');
    $public = (new ReflectionClass(Aowow\ZoneBaseResponse::class))->getMethod('questConditions')->invoke(null, 42, [42 => [43]], $relations, $items, $npcs, $objects, [106], false);
    check($public[0] === Aowow\DB::AND && $public[1] === $conditions, 'public visibility applies to the whole OR group');
    check($public[2] === [['cuFlags', CUSTOM_DISABLED | CUSTOM_UNAVAILABLE, '&'], 0], 'public query excludes disabled and unavailable custom flags');
    check($public[3] === [['flags', QUEST_FLAG_UNAVAILABLE, '&'], 0], 'public query also excludes unavailable raw quest flags');
    $startItems = (new ReflectionClass(Aowow\ZoneBaseResponse::class))->getMethod('visibleQuestStartItems')->invoke(null, [10=>101, 11=>102, 12=>0, 13=>999], [101=>['id'=>101]]);
    check($startItems === [10=>101], 'quest-start items only link to quests present in the filtered list');
    check(count(Aowow\Util::mask2bits(-1)) === 32, 'negative masks terminate with 32 bits');
    check(Aowow\Util::mask2bits(1 << 40) === [40 => 40], 'positive masks preserve bits above 32');
    $queue = (new ReflectionClass(Aowow\Profiler::class))->getMethod('queueInsert');
    $runQueue = function (?array $row, bool $debug = false) use ($queue) : array {
        Aowow\DB::$row = $row; Aowow\DB::$writes = []; Aowow\Cfg::$debug = $debug;
        $queue->invoke(null, 1, 2, 3, 4);
        return Aowow\DB::$writes;
    };
    check(str_starts_with($runQueue(null)[0][0], 'INSERT'), 'new profiles enter the queue');
    foreach ([PR_QUEUE_STATUS_WAITING, PR_QUEUE_STATUS_WORKING] as $status)
        check($runQueue([$status, time() - 7200]) === [], 'waiting and working profiles are not rescheduled');
    check($runQueue([PR_QUEUE_STATUS_READY, time()]) === [], 'recently ready profiles are not queued');
    check(str_starts_with($runQueue([PR_QUEUE_STATUS_READY, time() - 7200])[0][0], 'UPDATE'), 'stale ready profiles are queued');
    check(str_starts_with($runQueue([PR_QUEUE_STATUS_READY, time()], true)[0][0], 'UPDATE'), 'debug permits immediate resync');
    check(str_starts_with($runQueue([PR_QUEUE_STATUS_ERROR, time()])[0][0], 'UPDATE'), 'failed profiles can retry');
    echo "PASS: $checks December upstream adaptation checks\n";
}
