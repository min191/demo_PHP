<?php

declare(strict_types=1);

return [
    'driver' => 'mysql',
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'news_blog'),
    'username' => env('DB_USERNAME', 'root'),
    'password' => env('DB_PASSWORD', '123123'),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
];
