<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
$_SERVER['SCRIPT_NAME'] = '/Project/Final/index.php';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/Project/Final/health';

require BASE_PATH . '/app/helpers/functions.php';

spl_autoload_register(static function (string $class): void {
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (str_starts_with($class, 'App\\') && is_file($file)) {
        require $file;
    }
});

App\Core\Config::load(BASE_PATH . '/config');
$router = new App\Core\Router();
$router->get('/health', static function (): void { echo 'ROUTER_OK'; });

ob_start();
$router->dispatch('GET', '/Project/Final/health');
$result = ob_get_clean();

if ($result !== 'ROUTER_OK') {
    fwrite(STDERR, "Phase 2 router test failed.\n");
    exit(1);
}

echo "Phase 2 router test passed.\n";
