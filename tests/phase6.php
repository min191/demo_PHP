<?php
declare(strict_types=1);
define('BASE_PATH',dirname(__DIR__));
spl_autoload_register(static function(string $class):void{if(!str_starts_with($class,'App\\'))return;$file=BASE_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php';if(is_file($file))require$file;});
use App\Core\PostWorkflow;
foreach(['DRAFT'=>false,'REJECTED'=>false,'PENDING'=>true,'PUBLISHED'=>false] as $status=>$expected){if(PostWorkflow::editorCanReview($status)!==$expected){fwrite(STDERR,"Editor workflow failed for $status.\n");exit(1);}}
echo "Phase 6 editor workflow policy tests passed.\n";
