<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;

final class AuthMiddleware
{
    public function handle(callable $next): void
    {
        if (!Auth::check()) {
            flash('error', 'Vui lòng đăng nhập để tiếp tục.');
            header('Location: ' . url('login'));
            exit;
        }
        $next();
    }
}
