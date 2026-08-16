<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;

final class GuestMiddleware
{
    public function handle(callable $next): void
    {
        if (Auth::check()) {
            header('Location: ' . url(dashboard_path()));
            exit;
        }
        $next();
    }
}
