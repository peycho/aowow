<?php
namespace Aowow;
define('AOWOW_REVISION', 1);
require dirname(__DIR__).'/includes/defines.php';
require dirname(__DIR__).'/includes/type.class.php';
require dirname(__DIR__).'/includes/components/jsexpression.class.php';
class Loot { protected function storeJSGlobals(array $data):void {} }
class CreatureList {
    public static array $rows=[];
    public bool $error=false;
    public int $id=0;
    private array $selected=[];
    public function __construct(array $conditions) {
        [$field,$ids]=$conditions[0];
        $this->selected=array_filter(self::$rows,fn($row)=>in_array($row[$field],$ids,true));
        $this->error=!$this->selected;
    }
    public function iterate():\Generator {foreach($this->selected as $id=>$row){$this->id=$id;yield $id=>$row;}}
    public function getField(string $field):int {return self::$rows[$this->id][$field];}
    public function getJSGlobals(int $mask=0):array {return [];}
    public function getListviewData():array {return array_map(fn($row)=>['id'=>$row['id']],$this->selected);}
}
require dirname(__DIR__).'/includes/game/loot/lootbyitem.class.php';

$checks=0;
function check(bool $ok,string $label):void {global $checks;++$checks;if(!$ok)throw new \RuntimeException($label);}
set_error_handler(static function(int $severity,string $message,string $file,int $line):never {throw new \ErrorException($message,0,$severity,$file,$line);});
foreach (['lootId'=>LootByItem::NPC_DROPPED,'pickpocketLootId'=>LootByItem::NPC_PICKPOCKETED] as $field=>$tabId) {
    foreach ([
        'distinct base and difficulty'=>[[10,0,100],[11,10,200]],
        'shared base and difficulty'=>[[10,0,200],[11,10,200]],
        'shared difficulties'=>[[10,0,300],[11,10,200],[12,10,200]],
        'missing parent'=>[[11,10,200]],
        'unrelated creatures sharing loot'=>[[10,0,200],[20,0,200]]
    ] as $label=>$rows) {
        CreatureList::$rows=[];
        foreach($rows as [$id,$parent,$loot])CreatureList::$rows[$id]=['id'=>$id,'parentId'=>$parent,$field=>$loot];
        $ref=new \ReflectionClass(LootByItem::class);
        $obj=$ref->newInstanceWithoutConstructor();
        check($ref->getMethod('handleNpcLoot')->invoke($obj,[100,200],[100=>['percent'=>10],200=>['percent'=>90]],$tabId,$field),'Loot method succeeds');
        $tab=$ref->getProperty('listviewTabs')->getValue($obj)[$tabId];
        $expected=match($label) {
            'distinct base and difficulty'=>[['id'=>10,'percent'=>10],['id'=>10,'percent'=>90]],
            'missing parent'=>[['id'=>11,'percent'=>90]],
            'unrelated creatures sharing loot'=>[['id'=>10,'percent'=>90],['id'=>20,'percent'=>90]],
            default=>[['id'=>10,'percent'=>90]]
        };
        check($tab[1]===$expected,$field.': '.$label.' preserves distinct base/loot pairs');
        foreach($tab[4] as $column)check($column instanceof JsExpression,'Percent columns retain typed serialization');
    }
}
echo "PASS: $checks base/difficulty loot and serialization checks\n";
