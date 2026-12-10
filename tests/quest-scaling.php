<?php
// Exercise the real reward builder with synthetic fixed- and player-level quests.
namespace Aowow {
    class TemplateResponse { public const TAB_DATABASE = 0; }
    interface ICache {}
    trait TrDetailPage {}
    trait TrCache {}
    class Type { public const QUEST = 5, ITEM = 3, CURRENCY = 10; }
    class QuestList {
        public array $choices = [], $rewards = [];
        public function __construct(public array $fields) {}
        public function getField(string $name) : mixed { return $this->fields[$name] ?? 0; }
    }
    class DB {
        public static function Aowow() : self { return new self; }
        public function selectCol(string $sql, mixed ...$args) : array {
            return array_combine(range($args[1], $args[2]), array_map(fn($level) => $level * 20, range($args[1], $args[2])));
        }
    }
}
namespace {
    define('AOWOW_REVISION', 82);
    require __DIR__.'/../includes/defines.php';
    require __DIR__.'/../endpoints/quest/quest.php';
    $class = new ReflectionClass(Aowow\QuestBaseResponse::class);
    $fixtures = [];
    foreach (['quest8' => [5, 1, 110, 0, 60], 'money' => [5, 1, 110, 25, 60], 'dynamic' => [-1, 1, 110, 25, 60], 'cap' => [80, 70, 1000, 25, 60], 'aboveCap' => [83, 70, 1000, 25, 60]] as $name => [$level, $min, $xp, $money, $cap]) {
        $page = $class->newInstanceWithoutConstructor();
        $class->getProperty('subject')->setValue($page, new Aowow\QuestList(['level' => $level, 'minLevel' => $min, 'rewardXPId' => 1, 'rewardXP' => $xp, 'rewardOrReqMoney' => $money, 'rewardMoneyMaxLevel' => $cap]));
        $class->getMethod('createRewards')->invoke($page);
        $class->getMethod('createGains')->invoke($page, 0);
        $fixtures[$name] = $page->rewardsScaler + ['minLevel' => $min, 'maxLevel' => $class->getMethod('rewardMaxLevel')->invoke($page)];
    }
    echo json_encode($fixtures, JSON_THROW_ON_ERROR);
}
