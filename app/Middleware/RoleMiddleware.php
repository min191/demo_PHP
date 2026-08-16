<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\View;

final class RoleMiddleware
{
    public function __construct(private readonly array $roles)
    {
    }

    public function handle(callable $next): void
    {
        if (!Auth::check()) {
            header('Location: ' . url('login'));
            exit;
        }
        if (!Auth::hasRole(...$this->roles)) {
            render_error(403,'Không có quyền truy cập');
            return;
        }
        $next();
    }
}
