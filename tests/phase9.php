<?php
declare(strict_types=1);
define('BASE_PATH',dirname(__DIR__));
spl_autoload_register(static function(string $class):void{if(!str_starts_with($class,'App\\'))return;$file=BASE_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php';if(is_file($file))require$file;});
$uploader=new App\Core\ImageUploader();
if($uploader->store(null)!==null){fwrite(STDERR,"Empty upload test failed.\n");exit(1);}
$uploadSource=file_get_contents(BASE_PATH.'/app/Core/ImageUploader.php');
foreach(['is_uploaded_file','FILEINFO_MIME_TYPE','random_bytes','move_uploaded_file'] as $guard){if(!str_contains($uploadSource,$guard)){fwrite(STDERR,"Upload security guard missing: $guard\n");exit(1);}}
$postSource=file_get_contents(BASE_PATH.'/app/Models/Post.php');
foreach([':title',':summary',"p.status='PUBLISHED'"] as $guard){if(!str_contains($postSource,$guard)){fwrite(STDERR,"Quick search guard missing: $guard\n");exit(1);}}
echo "Phase 9 upload and API policy tests passed.\n";
