<?php
declare(strict_types=1);
define('BASE_PATH',dirname(__DIR__));
spl_autoload_register(static function(string $class):void{if(!str_starts_with($class,'App\\'))return;$file=BASE_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php';if(is_file($file))require$file;});
$p=new App\Core\Paginator([],21,2,8);
if($p->lastPage()!==3||!$p->hasPrevious()||!$p->hasNext()){fwrite(STDERR,"Paginator middle-page test failed.\n");exit(1);}
$last=new App\Core\Paginator([],21,3,8);
if($last->hasNext()||!$last->hasPrevious()){fwrite(STDERR,"Paginator last-page test failed.\n");exit(1);}
$source=file_get_contents(BASE_PATH.'/app/Models/Post.php');
foreach(["p.status='PUBLISHED'",'p.published_at IS NOT NULL','p.published_at<=NOW()'] as $guard){if(!str_contains($source,$guard)){fwrite(STDERR,"Public query guard missing: $guard\n");exit(1);}}
foreach([':query_title',':query_summary',':query_content'] as $placeholder){if(substr_count($source,$placeholder)!==1){fwrite(STDERR,"Search placeholder must be unique: $placeholder\n");exit(1);}}
if(str_contains($source,'LIKE :query OR')){fwrite(STDERR,"Repeated native PDO search placeholder detected.\n");exit(1);}
echo "Phase 7 paginator and public-query policy tests passed.\n";
