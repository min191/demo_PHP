<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'layouts.main'): void
    {
        $viewFile = self::path($view);
        if (!is_file($viewFile)) {
            throw new RuntimeException("View [{$view}] không tồn tại.");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutFile = self::path($layout);
        if (!is_file($layoutFile)) {
            throw new RuntimeException("Layout [{$layout}] không tồn tại.");
        }

        require $layoutFile;
    }

    private static function path(string $view): string
    {
        return BASE_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php';
    }
}
