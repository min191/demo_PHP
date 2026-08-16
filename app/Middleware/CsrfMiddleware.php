<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Csrf;
use App\Core\View;

final class CsrfMiddleware
{
    public function handle(callable $next): void
    {
        $token = $_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if (!Csrf::verify(is_string($token) ? $token : null)) {
            render_error(419,'Phiên làm việc hết hạn');
            return;
        }
        $next();
    }
}
