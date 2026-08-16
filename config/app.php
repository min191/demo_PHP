<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'HNMU News'),
    'env' => env('APP_ENV', 'production'),
    'debug' => filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL),
    'url' => rtrim((string) env('APP_URL', ''), '/'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Ho_Chi_Minh'),
    'session_name' => env('SESSION_NAME', 'hct_news_session'),
    'session_path' => BASE_PATH . '/storage/sessions',
];
