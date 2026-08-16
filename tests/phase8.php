<?php
declare(strict_types=1);
define('BASE_PATH',dirname(__DIR__));
require BASE_PATH.'/app/helpers/functions.php';
$payload='<script>alert(1)</script>';
$encoded=e($payload);
if($encoded!=='&lt;script&gt;alert(1)&lt;/script&gt;'||str_contains($encoded,'<script>')){fwrite(STDERR,"Comment XSS encoding test failed.\n");exit(1);}
$model=file_get_contents(BASE_PATH.'/app/Models/Comment.php');
foreach(["'PENDING'","c.status='VISIBLE'",'UPDATE comments SET status=:status'] as $guard){if(!str_contains($model,$guard)){fwrite(STDERR,"Comment policy missing: $guard\n");exit(1);}}
echo "Phase 8 comment policy and XSS tests passed.\n";
