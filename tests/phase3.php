<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
$_SESSION = [];

require BASE_PATH . '/app/helpers/functions.php';
spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'App\\')) { return; }
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) { require $file; }
});

App\Core\Config::load(BASE_PATH . '/config');

$token = App\Core\Csrf::token();
if (strlen($token) !== 64 || !App\Core\Csrf::verify($token) || App\Core\Csrf::verify('invalid')) {
    fwrite(STDERR, "CSRF test failed.\n"); exit(1);
}

$validator = (new App\Core\Validator())
    ->required('email', '', 'required')
    ->email('email', 'not-an-email', 'invalid');
if (!$validator->fails() || !isset($validator->errors()['email'])) {
    fwrite(STDERR, "Validator test failed.\n"); exit(1);
}

$hash = '$2y$10$77RM3DoCVL10ozTevESBYOy6.8ss3fldpqaTZyuHsH.FyK7eXOqt2';
if (!password_verify('123456', $hash) || password_verify('wrong-password', $hash)) {
    fwrite(STDERR, "Password hash test failed.\n"); exit(1);
}

$called = false;
$middleware = new class($called) {
    public function __construct(private bool &$called) {}
    public function handle(callable $next): void { $this->called = true; $next(); }
};
$router = new App\Core\Router();
$router->get('/secure-test', static function (): void { echo 'OK'; }, [$middleware]);
ob_start(); $router->dispatch('GET', '/secure-test'); $output = ob_get_clean();
if (!$called || $output !== 'OK') { fwrite(STDERR, "Middleware pipeline test failed.\n"); exit(1); }

echo "Phase 3 security tests passed.\n";
