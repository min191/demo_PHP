<?php
declare(strict_types=1);
namespace App\Core;
final class RateLimiter
{
    public static function tooManyAttempts(string $key,int $max,int $decay):bool{self::cleanup($key,$decay);return count($_SESSION['_rate_limits'][$key]??[])>=$max;}
    public static function hit(string $key,int $decay):void{self::cleanup($key,$decay);$_SESSION['_rate_limits'][$key][]=time();}
    public static function clear(string $key):void{unset($_SESSION['_rate_limits'][$key]);}
    public static function availableIn(string $key,int $decay):int{self::cleanup($key,$decay);$first=$_SESSION['_rate_limits'][$key][0]??time();return max(0,$decay-(time()-$first));}
    private static function cleanup(string $key,int $decay):void{$cutoff=time()-$decay;$_SESSION['_rate_limits'][$key]=array_values(array_filter($_SESSION['_rate_limits'][$key]??[],fn($time)=>$time>$cutoff));}
}
