<?php
// Only disposable MySQL: real migration journal, schema parity, recovery SQL,
// SmartAI owner query and moderator handler. No application config is loaded.
namespace Aowow;
if (getenv('AOWOW_TEST_DATABASE') !== 'aowow_security_test_spawns' ||
    (getenv('AOWOW_TEST_DB_HOST') ?: '127.0.0.1') !== '127.0.0.1')
    throw new \RuntimeException('Use only the disposable localhost spawn fixture.');
define('AOWOW_REVISION',81); define('CLI',true); define('CLI_HAS_E',false); define('OS_WIN',false);
$root=dirname(__DIR__);
require $root.'/includes/libs/autoload.php';
foreach (['includes/defines.php','includes/type.class.php','includes/database.php','includes/setup/cli.class.php',
    'includes/setup/sqlupdate.class.php','includes/setup/schemavalidator.class.php','includes/game/worldposition.class.php',
    'includes/components/SmartAI/SmartAI.class.php','includes/components/SmartAI/SmartAction.class.php'] as $file) require $root.'/'.$file;
$db=new DibiConnection(['driver'=>'mysqli','host'=>'127.0.0.1','port'=>(int)(getenv('AOWOW_TEST_DB_PORT')?:3306),
    'username'=>'root','password'=>'','database'=>'aowow_security_test_spawns','charset'=>'utf8mb4','substitutes'=>[''=>'aowow_']]);
(new \ReflectionProperty(DB::class,'interfaceCache'))->setValue(null,[DB_AOWOW=>$db,DB_WORLD=>$db]);
(new \ReflectionProperty(DB::class,'interfaceTimes'))->setValue(null,[DB_AOWOW=>[time()+3600,3600],DB_WORLD=>[time()+3600,3600]]);
$sqlErrors=[];
$db->onEvent[]=static function(\Dibi\Event $event) use (&$sqlErrors):void {if($event->result instanceof \Throwable)$sqlErrors[]=$event->result->getMessage();};
$checks=0;
function check(bool $ok,string $label):void {global $checks;++$checks;if(!$ok)throw new \RuntimeException($label);}
function seed(string $name,array $values):void {
    global $db;
    foreach($db->query('SHOW COLUMNS FROM %n',$name)->fetchAll() as $c) {
        if(array_key_exists($c->Field,$values)||$c->Null==='YES'||$c->Default!==null||str_contains($c->Extra,'auto_increment')||str_contains($c->Extra,'GENERATED'))continue;
        $values[$c->Field]=preg_match('/int|float|double|decimal/',$c->Type)?0:'';
    }
    $db->query('INSERT INTO %n %v',$name,$values);
}
$db->query('SET FOREIGN_KEY_CHECKS=0');
foreach($db->query('SHOW TABLES')->fetchPairs() as $table)$db->query('DROP TABLE %n',$table);
$db->query("SET SESSION sql_mode=''");
if($db->query("SHOW VARIABLES LIKE 'restrict_fk_on_non_standard_key'")->fetch())$db->query('SET SESSION restrict_fk_on_non_standard_key=OFF');
preg_match_all('/^CREATE TABLE .*?^\).*?;/ms',file_get_contents($root.'/tests/fixtures/schema-before-spawns.sql'),$matches);
foreach($matches[0] as $ddl)$db->nativeQuery($ddl);
$db->query('SET FOREIGN_KEY_CHECKS=1');
$db->query("INSERT INTO ::dbversion VALUES (1795564800,1,'quests soundemitters','tooltips')");
foreach([[7,-100,100,0],[1,123,100,0],[503,-10,200,1],[503,-20,201,1],[503,-30,202,2],[503,-40,203,3],[1,-50,204,4]] as [$type,$guid,$area,$floor])
    seed('aowow_spawns_override',['type'=>$type,'typeGuid'=>$guid,'areaId'=>$area,'floor'=>$floor,'revision'=>80]);
seed('aowow_profiler_sync',['realm'=>1,'realmGUID'=>22,'type'=>1,'typeId'=>22,'requestTime'=>1700000000,'status'=>3,'errorCode'=>0]);
$pending=SqlUpdate::pendingFiles(1795564800,1,$root.'/setup/sql/updates');
check(count($pending)===11 && array_column($pending,1)===[1796083200,1796083200,1796083200,1796083200,1796083200,1796083200,1796083200,1796083200,1796166563,1796546392,1796764338],'Spawn and December migrations are newer than revision 80 and ordered');
$version=SqlUpdate::apply($db,$root.'/setup/sql/updates');
check([(int)$version['date'],(int)$version['part']] === [1796764338,1],'Upgrade reaches current sequence');
check(count($db->query('SELECT * FROM ::sql_update_journal')->fetchAll())===11,'Every imported migration is journaled');
foreach($pending as [$file,$date,$part])check($db->query('SELECT checksum FROM ::sql_update_journal WHERE date=%i AND part=%i',$date,$part)->fetchSingle()===hash_file('sha256',$file),'Journal retains the exact migration checksum');
check((int)$db->query('SELECT UNIX_TIMESTAMP(lastUpdated) FROM ::profiler_sync WHERE realm=1 AND realmGUID=22')->fetchSingle()===1700000000,'Profiler migration preserves the existing request timestamp');
check(!SchemaValidator::inspect($db)['issues'],'Revision 80 upgrade matches every current reference definition: '.json_encode(SchemaValidator::inspect($db)['issues']));
check($db->query('SELECT COUNT(*) FROM ::spawns_override_DEPRECATED')->fetchSingle()===5,'All negative virtual overrides are archived');
check($db->query('SELECT areaId FROM ::spawns_override WHERE type=7 AND typeGuid=100')->fetchSingle()===100,'Zone override converts to positive GUID');
check($db->query('SELECT areaId FROM ::spawns_override WHERE type=1 AND typeGuid=123')->fetchSingle()===100,'Normal creature override survives');
foreach(['quests','spawns','objects','areatrigger','items'] as $task)check(in_array($task,explode(' ',$version['sql']),true),'SQL queue preserves existing and new work');
check(!in_array('soundemitters',explode(' ',$version['sql']),true),'Obsolete soundemitter queue work is covered by spawns');
foreach(['tooltips','globaljs'] as $task)check(in_array($task,explode(' ',$version['build']),true),'Build queue preserves existing and new work');
foreach([[-1,10],[-2,20],[-3,20],[-4,40]] as [$guid,$id])seed('aowow_areatrigger_spawns',['guid'=>$guid,'typeId'=>$id,'flags'=>SPAWNTYPE_TELEPORTER_DEST]);
seed('aowow_spawns_override',['type'=>503,'typeGuid'=>-4,'areaId'=>999,'floor'=>0]);
$recovery=SqlUpdate::statements(file_get_contents($root.'/setup/sql/spawn-override-recovery.sql'));
$db->nativeQuery($recovery[0]);
$report=$db->nativeQuery($recovery[1])->fetchAssoc('oldGuid');
check($db->query('SELECT areaId FROM ::spawns_override WHERE type=503 AND typeGuid=-1')->fetchSingle()===200,'Unique teleporter ID is mapped to its new virtual GUID');
check($report[-10]->status==='restored' && $report[-20]->status==='ambiguous' && $report[-30]->status==='unmatched' && $report[-40]->status==='active override conflict' && $report[-50]->status==='manual mapping required','Recovery reports unique, ambiguous, missing, conflicting and other virtual records');
check($db->query('SELECT areaId FROM ::spawns_override WHERE type=503 AND typeGuid=-4')->fetchSingle()===999,'Recovery never overwrites an active override');
$before=$db->query('SELECT * FROM ::spawns_override ORDER BY type,typeGuid')->fetchAll();
$db->nativeQuery($recovery[0]);
check($before==$db->query('SELECT * FROM ::spawns_override ORDER BY type,typeGuid')->fetchAll(),'Recovery can be rerun safely');
check($db->query('SELECT COUNT(*) FROM ::spawns_override_DEPRECATED')->fetchSingle()===5,'Recovery retains the archive');
SqlUpdate::apply($db,$root.'/setup/sql/updates');
check(count($db->query('SELECT * FROM ::sql_update_journal')->fetchAll())===11,'Already-current updater does not replay destructive DDL');
// Actual WorldPosition conversion and handler queries use new per-type storage.
$db->query('CREATE TABLE ::dungeonmap (id int,mapId int,worldMapAreaId int,floor int,minX float,maxX float,minY float,maxY float)');
$db->query('CREATE TABLE ::worldmaparea (id int,areaId int,mapId int,top float,bottom float,`left` float,`right` float,defaultDungeonMapId int)');
seed('aowow_worldmaparea',['id'=>1,'areaId'=>200,'mapId'=>1,'top'=>100,'bottom'=>-100,'left'=>100,'right'=>-100]);
class TextResponse {
    protected array $_get=[];
    public mixed $result=null;
    protected function assertGET(string ...$names):bool {return true;}
}
require $root.'/endpoints/admin/spawn-override.php';
foreach([10.0,10.05,10.15,10.95] as $x) {
    $db->query('TRUNCATE ::creature_spawns');$db->query('TRUNCATE ::creature_waypoints');
    foreach([[1,0,100,0,$x],[-2,SPAWNTYPE_VEHICLE_ACCESSORY,100,0,$x],[-3,SPAWNTYPE_VEHICLE_ACCESSORY,101,0,$x],[-4,SPAWNTYPE_VEHICLE_ACCESSORY,100,1,$x],[-5,SPAWNTYPE_VEHICLE_ACCESSORY,100,0,$x+1],[6,0,100,0,$x]] as [$guid,$flags,$area,$floor,$coord])
        seed('aowow_creature_spawns',['guid'=>$guid,'typeId'=>123,'flags'=>$flags,'areaId'=>$area,'areaX'=>$coord,'areaY'=>20.05,'floor'=>$floor,'mapId'=>1,'mapX'=>5,'mapY'=>6,'pathId'=>$guid===1?10:0]);
    seed('aowow_creature_waypoints',['pathId'=>10,'point'=>1,'mapId'=>1,'mapX'=>10,'mapY'=>12]);
    $handler=(new \ReflectionClass(AdminSpawnoverrideResponse::class))->newInstanceWithoutConstructor();
    (new \ReflectionProperty($handler,'_get'))->setValue($handler,['type'=>Type::NPC,'guid'=>1,'area'=>200,'floor'=>0]);
    (new \ReflectionMethod($handler,'generate'))->invoke($handler);
    check($handler->result===0,'Move handler succeeds at fractional coordinate '.$x);
    check($db->query('SELECT COUNT(*) FROM ::creature_spawns WHERE guid IN (1,-2) AND areaId=200 AND floor=0')->fetchSingle()===2,'Matching accessory moves with its parent at '.$x);
    check($db->query('SELECT COUNT(*) FROM ::creature_spawns WHERE guid IN (-3,-4,-5,6) AND areaId<>200')->fetchSingle()===4,'Other areas, floors, coordinates and normal creatures stay in place');
    check($db->query('SELECT areaId FROM ::creature_waypoints WHERE pathId=10 AND point=1')->fetchSingle()===200,'Waypoints follow their parent');
}
foreach ([2147483648,4294967295] as $mask) {
    $db->query('UPDATE ::creature_spawns SET phaseMask=%i',$mask);
    check((int)$db->query('SELECT phaseMask FROM ::creature_spawns LIMIT 1')->fetchSingle()===$mask,'32-bit phase masks round-trip');
}
// Exercise the merged object-owner fix using TrinityCore-shaped fixture tables.
foreach(SqlUpdate::statements(file_get_contents($root.'/tests/fixtures/spawn-smartai.sql')) as $sql)$db->nativeQuery($sql);
seed('aowow_objects_spawns',['guid'=>1001,'typeId'=>123]);
$db->query('INSERT INTO spawn_group %v',['groupId'=>7,'spawnType'=>1,'spawnId'=>1001]);
foreach([[42,0,SmartAction::ACTION_SPAWN_SPAWNGROUP,7],[50,0,SmartAction::ACTION_SUMMON_GO,123],[51,1,SmartAction::ACTION_SUMMON_GO,123]] as [$entry,$type,$action,$param])
    seed('smart_scripts',['entryorguid'=>$entry,'source_type'=>$type,'action_type'=>$action,'action_param1'=>$param]);
$owners=SmartAI::getOwnerOfObjectSummon(123);foreach($owners as &$entries)sort($entries);unset($entries);
check($owners==[Type::NPC=>[42,50],Type::OBJECT=>[51]],'SmartAI direct and spawn-group owner queries execute against per-type storage');
check(SmartAI::getOwnerOfObjectSummon(987654)===[],'Unrelated objects have no owners');
check(!$sqlErrors,"Every handler/SmartAI query executes without swallowed SQL errors: ".json_encode($sqlErrors));
echo "PASS: $checks spawn migration, schema parity, recovery, fractional move and SmartAI SQL checks\n";
