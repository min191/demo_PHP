<?php
declare(strict_types=1);
define('BASE_PATH',dirname(__DIR__));$_SESSION=[];$_SERVER['SCRIPT_NAME']='/index.php';
require BASE_PATH.'/app/helpers/functions.php';
spl_autoload_register(static function(string $class):void{if(!str_starts_with($class,'App\\'))return;$file=BASE_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php';if(is_file($file))require$file;});
App\Core\Config::load(BASE_PATH.'/config');

$router=new App\Core\Router();$router->get('/known',static function():void{echo 'OK';});
ob_start();$router->dispatch('GET','/missing');$body=ob_get_clean();if(http_response_code()!==404||!str_contains($body,'404')){fwrite(STDERR,"404 flow failed.\n");exit(1);}
http_response_code(200);ob_start();$router->dispatch('POST','/known');$body=ob_get_clean();if(http_response_code()!==405||!str_contains($body,'405')){fwrite(STDERR,"405 flow failed.\n");exit(1);}

$required=[400,401,403,404,405,409,419,422,429,500,503];foreach($required as $code){if(!is_file(BASE_PATH."/app/Views/errors/$code.php")){fwrite(STDERR,"Missing error page $code.\n");exit(1);}}
$routes=file_get_contents(BASE_PATH.'/routes/web.php');foreach(['post(\'/login\'','post(\'/logout\'','/api/posts/search','/api/comments/{id}/status'] as $needle){if(!str_contains($routes,$needle)){fwrite(STDERR,"Required route missing: $needle\n");exit(1);}}
$bootstrap=file_get_contents(BASE_PATH.'/bootstrap/app.php');if(!str_contains($bootstrap,'SecurityHeaders::send')||!str_contains($bootstrap,'DatabaseException')||!str_contains($bootstrap,"'/api/'")){fwrite(STDERR,"Bootstrap error/security flow incomplete.\n");exit(1);}
echo "Project route and error-page audit passed.\n";
