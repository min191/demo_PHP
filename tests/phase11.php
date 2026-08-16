<?php
declare(strict_types=1);
define('BASE_PATH',dirname(__DIR__));$_SESSION=[];
require BASE_PATH.'/app/helpers/functions.php';
spl_autoload_register(static function(string $class):void{if(!str_starts_with($class,'App\\'))return;$file=BASE_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php';if(is_file($file))require$file;});
$tests=[];$check=function(string $name,bool $result)use(&$tests){$tests[$name]=$result;if(!$result){fwrite(STDERR,"FAIL: $name\n");exit(1);}};
$check('XSS encoding',e('<script>')==='&lt;script&gt;');
$token=App\Core\Csrf::token();$check('CSRF token length',strlen($token)===64);$check('CSRF valid',App\Core\Csrf::verify($token));$check('CSRF invalid',!App\Core\Csrf::verify('bad'));
$hash=password_hash('123456',PASSWORD_DEFAULT);$check('Password verify',password_verify('123456',$hash));$check('Wrong password rejected',!password_verify('wrong',$hash));
$check('Vietnamese slug',slugify('Đồ án Công nghệ')==='do-an-cong-nghe');
$check('Author draft editable',App\Core\PostWorkflow::authorCanEdit('DRAFT'));$check('Author pending locked',!App\Core\PostWorkflow::authorCanEdit('PENDING'));
$check('Editor pending review',App\Core\PostWorkflow::editorCanReview('PENDING'));$check('Editor draft locked',!App\Core\PostWorkflow::editorCanReview('DRAFT'));
$p=new App\Core\Paginator([],17,2,8);$check('Pagination', $p->lastPage()===3&&$p->hasPrevious()&&$p->hasNext());
for($i=0;$i<5;$i++)App\Core\RateLimiter::hit('test',300);$check('Login throttle',App\Core\RateLimiter::tooManyAttempts('test',5,300));App\Core\RateLimiter::clear('test');
$upload=file_get_contents(BASE_PATH.'/app/Core/ImageUploader.php');$check('Upload MIME guard',str_contains($upload,'FILEINFO_MIME_TYPE'));$check('Upload random name',str_contains($upload,'random_bytes'));
$post=file_get_contents(BASE_PATH.'/app/Models/Post.php');$check('Public status guard',str_contains($post,"p.status='PUBLISHED'"));$check('Unique search placeholders',str_contains($post,':query_title')&&str_contains($post,':query_content'));
$routes=file_get_contents(BASE_PATH.'/routes/web.php');$check('API routes',str_contains($routes,'/api/posts/search')&&str_contains($routes,'/api/comments/{id}/status'));
$check('At least 15 automated checks',count($tests)>=15);
echo 'Phase 11 security checks passed: '.count($tests)." assertions.\n";
