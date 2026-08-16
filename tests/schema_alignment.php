<?php
declare(strict_types=1);
$root=dirname(__DIR__);
$env=file_get_contents($root.'/.env.example');
$schema=file_get_contents($root.'/database/schema.sql');
$seed=file_get_contents($root.'/database/seed.sql');
if(!str_contains($env,'DB_DATABASE=news_blog')||!str_contains($schema,'CREATE DATABASE news_blog')){fwrite(STDERR,"Database name alignment failed.\n");exit(1);}
if(str_contains($schema,'INSERT INTO')){fwrite(STDERR,"schema.sql must not contain seed INSERT statements.\n");exit(1);}
if(!str_contains($seed,'USE news_blog;')||!str_contains($seed,'INSERT INTO users')||!str_contains($seed,'INSERT INTO comments')){fwrite(STDERR,"seed.sql is incomplete.\n");exit(1);}
if(preg_match("/'[^']+\\.(?:jpg|jpeg|png|webp)'/i",$seed)){fwrite(STDERR,"Seed references thumbnail files that are not bundled.\n");exit(1);}
$section=function(string $start,string $end)use($seed):string{$a=strpos($seed,$start);$b=strpos($seed,$end,$a);return $a!==false&&$b!==false?substr($seed,$a,$b-$a):'';};
$posts=$section('INSERT INTO posts','-- 13. GÁN TAG');$comments=$section('INSERT INTO comments','-- 15. ACTIVITY');
if(preg_match_all('/^\($/m',$posts)<15||preg_match_all('/^\($/m',$comments)<15){fwrite(STDERR,"Seed requires at least 15 posts and 15 comments.\n");exit(1);}
echo "Schema and application configuration alignment passed.\n";
