<?php

declare(strict_types=1);

namespace App\Core;

final class Config
{
    private static array $items = [];

    public static function load(string $directory): void
    {
        foreach (glob(rtrim($directory, '/\\') . '/*.php') ?: [] as $file) {
            self::$items[pathinfo($file, PATHINFO_FILENAME)] = require $file;
        }

        date_default_timezone_set((string) self::get('app.timezone', 'Asia/Ho_Chi_Minh'));
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::$items;
        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }
}
