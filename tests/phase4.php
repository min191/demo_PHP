<?php
declare(strict_types=1);
define('BASE_PATH',dirname(__DIR__));
$_SESSION=[];
require BASE_PATH.'/app/helpers/functions.php';
spl_autoload_register(static function(string $class):void{if(!str_starts_with($class,'App\\'))return;$file=BASE_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php';if(is_file($file))require$file;});
App\Core\Config::load(BASE_PATH.'/config');

$cases=['Công nghệ AI'=>'cong-nghe-ai','Đồ án PHP 8'=>'do-an-php-8','  Tin   mới  '=>'tin-moi'];
foreach($cases as $input=>$expected){$actual=slugify($input);if($actual!==$expected){fwrite(STDERR,"Slug test failed: $input => $actual (expected $expected)\n");exit(1);}}
$v=(new App\Core\Validator())->max('title',str_repeat('a',256),255,'max')->in('status','BAD',['ACTIVE'],'invalid');
if(!isset($v->errors()['title'],$v->errors()['status'])){fwrite(STDERR,"Phase 4 validator test failed.\n");exit(1);}
echo "Phase 4 helper and validation tests passed.\n";
