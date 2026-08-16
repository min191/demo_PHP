<?php

declare(strict_types=1);

use App\Core\Config;
use App\Core\Router;

require_once BASE_PATH . '/app/helpers/functions.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

load_env(BASE_PATH . '/.env');
Config::load(BASE_PATH . '/config');
App\Core\SecurityHeaders::send();

if (session_status() === PHP_SESSION_NONE) {
    $sessionPath = (string) config('app.session_path');
    if (!is_dir($sessionPath) && !mkdir($sessionPath, 0775, true) && !is_dir($sessionPath)) {
        throw new RuntimeException('Không thể tạo thư mục lưu session.');
    }
    session_save_path($sessionPath);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name((string) config('app.session_name', 'hct_news_session'));
    session_start();
}

$router = new Router();
require BASE_PATH . '/routes/web.php';

set_exception_handler(static function (Throwable $exception): void {
    $debug = (bool) config('app.debug', false);
    error_log($exception->__toString());

    $status=$exception instanceof App\Core\DatabaseException?503:500;
    http_response_code($status);
    if ($debug) {
        echo '<pre>' . e($exception->__toString()) . '</pre>';
        return;
    }
    $path=(string)parse_url($_SERVER['REQUEST_URI']??'',PHP_URL_PATH);$accept=$_SERVER['HTTP_ACCEPT']??'';
    if(str_contains($path,'/api/')||str_contains($accept,'application/json')){header('Content-Type: application/json; charset=utf-8');echo json_encode(['success'=>false,'message'=>$status===503?'Dịch vụ cơ sở dữ liệu tạm thời không khả dụng.':'Lỗi hệ thống.'],JSON_UNESCAPED_UNICODE);return;}
    render_error($status,$status===503?'Dịch vụ tạm thời gián đoạn':'Lỗi hệ thống');
});
