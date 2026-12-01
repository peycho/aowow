<?php
namespace Aowow {
    class SetupScript {}
    class TextResponse {protected array $_get=[]; public mixed $result=null;protected function assertGET():bool{return true;}}
    class CLISetup {
        public const int ARGV_PARAM=1, ARGV_OPTIONAL=2;
        public static object $script;
        public static array $options=[];
        public static function registerSetup(string $name, object $script):void {self::$script=$script;}
        public static function getOpt(string ...$names):array {return array_replace(array_fill_keys($names,false),self::$options);}
    }
    class CLI {public const int LOG_WARN=1,LOG_BLANK=2,LOG_INFO=3;public static function write(...$args):void{} public static function bold(string $s):string{return $s;}}
    class Timer {public function __construct(...$args){}public function update():bool{return false;}public function reset():void{}}
    class DB {
        public static array $calls=[];
        public static array $rows=[];
        public static function Aowow():self{return new self;}
        public static function World():self{return new self;}
        public function selectAssoc(string $sql,...$args):array {
            self::$calls[]=[$sql,$args];
            if(str_contains($sql,'dbc_soundemitters') || str_contains($sql,'FROM   dbc_taxipathnode')) return self::$rows;
            return [];
        }
        public function selectCol(string $sql,...$args):array {self::$calls[]=[$sql,$args];return str_contains($sql,'s2.`guid`')?[200]:[];}
        public function selectCell(string $sql,...$args):int {return 0;}
        public function qry(string $sql,...$args):int {self::$calls[]=[$sql,$args];return 1;}
    }
    class WorldPosition {
        public static function getStorageByType(int $type):string {return '::fixture_'.$type;}
        public static function getForGUID(int $type,int ...$guids):array {return [$guids[0]=>['mapId'=>1,'mapX'=>5,'mapY'=>6]];}
        public static function toZonePos(int $map,float $x,float $y,int $area=0,int $floor=-1):array {
            return $map<0?[]:[['areaId'=>100,'posX'=>$x,'posY'=>$y,'floor'=>0]];
        }
        public static function checkZonePos(array $points):array {return $points[0];}
    }
}
namespace {
    use Aowow\{CLISetup,DB,Type};
    define('AOWOW_REVISION',1);define('CLI',true);
    require dirname(__DIR__).'/includes/type.class.php';
    require dirname(__DIR__).'/includes/defines.php';
    require dirname(__DIR__).'/includes/components/SmartAI/SmartAI.class.php';
    require dirname(__DIR__).'/includes/components/SmartAI/SmartAction.class.php';
    require dirname(__DIR__).'/includes/components/SmartAI/SmartTarget.class.php';
    require dirname(__DIR__).'/setup/tools/sqlgen/spawns.ss.php';

    set_error_handler(static function(int $severity,string $message,string $file,int $line):never {throw new ErrorException($message,0,$severity,$file,$line);});
    $checks=0;
    function check(bool $ok,string $label):void {global $checks;++$checks;if(!$ok)throw new RuntimeException($label);}
    foreach([false,true] as $creatureOnly){
        require dirname(__DIR__).'/setup/tools/sqlgen/spawns.ss.php';
        DB::$calls=[];
        CLISetup::$options=$creatureOnly?['creatures'=>true]:[];
        check(CLISetup::$script->generate(), 'Generation completes');
        check(count(array_filter(DB::$calls,fn($c)=>str_contains($c[0],'vehicle_template_accessory')))===1,'Full and creature-only generation include accessories');
    }
    foreach ([false,true] as $waypoint) {
        foreach ([[],[false],[true],[true,false],[false,true],array_fill(0,1000,true),array_merge(array_fill(0,999,true),[false,true,false]),array_merge(array_fill(0,1000,true),[false])] as $validity) {
            require dirname(__DIR__).'/setup/tools/sqlgen/spawns.ss.php';
            $script=CLISetup::$script;$ref=new ReflectionClass($script);
            $steps=$ref->getProperty('steps')->getValue($script);
            $step=$waypoint?64:4;
            $ref->getProperty('steps')->setValue($script,[$step=>$steps[$step]]);
            DB::$rows=[];CLISetup::$options=[];DB::$calls=[];
            foreach($validity as $idx=>$valid)
                DB::$rows[]=['guid'=>$idx+1,'typeId'=>10,'flags'=>0,'mapId'=>$valid?1:-1,'mapX'=>10,'mapY'=>20,'pathId'=>1,'point'=>$idx];
            check($script->generate(),'Batch fixture completes');
            $inserts=array_values(array_filter(DB::$calls,fn($c)=>str_starts_with($c[0],$waypoint?'REPLACE INTO':'INSERT INTO')));
            $ids=[];
            foreach($inserts as [$sql,$args]) {
                check(!empty($args[1]['areaId']),'No empty batch writes');
                array_push($ids,...$args[1]['point']);
                check($args[0]===($waypoint?'::objects_waypoints':'::fixture_19'),'Correct spawn/waypoint destination');
            }
            check($ids===array_keys(array_filter($validity)),'Every valid row survives an invalid final/boundary row exactly once');
        }
    }
    // The fallback retains flags even when no drawable coordinates are available.
    $ref->getProperty('areaParents')->setValue($script,[100=>99]);
    $notice='';
    $point=['guid'=>1,'flags'=>4,'areaId'=>100,'mapId'=>-1,'mapX'=>10,'mapY'=>20];
    $result=$ref->getMethod('transformPoint')->invokeArgs($script,[$point,Type::NPC,0,&$notice]);
    check($result===[[99,0,0,0,4,1]],'Unmapped area fallback retains summon flags');
    echo "PASS: $checks spawn generation, accessory selection, batch and fallback checks\n";
}
