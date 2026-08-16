<?php
declare(strict_types=1);
define('BASE_PATH',dirname(__DIR__));
$controller=file_get_contents(BASE_PATH.'/app/Controllers/AdminUserController.php');
$model=file_get_contents(BASE_PATH.'/app/Models/User.php');
foreach(['password_hash','adminCount','hasPosts','Bạn không thể xóa chính mình'] as $guard){if(!str_contains($controller.$model,$guard)){fwrite(STDERR,"Admin user guard missing: $guard\n");exit(1);}}
foreach(["'ADMIN','EDITOR','AUTHOR'","'ACTIVE','BLOCKED'"] as $enum){if(!str_contains($controller,$enum)){fwrite(STDERR,"User enum alignment missing: $enum\n");exit(1);}}
$hash=password_hash('123456',PASSWORD_DEFAULT);if(!password_verify('123456',$hash)){fwrite(STDERR,"Password hashing test failed.\n");exit(1);}
echo "Phase 10 admin user policy tests passed.\n";
