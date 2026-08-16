<?php
declare(strict_types=1);
define('BASE_PATH',dirname(__DIR__));
spl_autoload_register(static function(string $class):void{if(!str_starts_with($class,'App\\'))return;$file=BASE_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php';if(is_file($file))require$file;});
use App\Core\PostWorkflow;
$expected=['DRAFT'=>true,'REJECTED'=>true,'PENDING'=>false,'PUBLISHED'=>false];
foreach($expected as $status=>$allowed){if(PostWorkflow::authorCanEdit($status)!==$allowed||PostWorkflow::authorCanSubmit($status)!==$allowed){fwrite(STDERR,"Workflow test failed for $status.\n");exit(1);}}
echo "Phase 5 workflow policy tests passed.\n";
