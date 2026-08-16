<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $uri, array|callable $action, array $middleware = []): void
    {
        $this->add('GET', $uri, $action, $middleware);
    }

    public function post(string $uri, array|callable $action, array $middleware = []): void
    {
        $this->add('POST', $uri, $action, $middleware);
    }

    public function add(string $method, string $uri, array|callable $action, array $middleware = []): void
    {
        $uri = '/' . trim($uri, '/');
        $this->routes[strtoupper($method)][] = [
            'uri' => $uri === '//' ? '/' : $uri,
            'action' => $action,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(?string $method = null, ?string $requestUri = null): void
    {
        $method ??= $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path = $this->normalizePath($requestUri ?? ($_SERVER['REQUEST_URI'] ?? '/'));

        foreach ($this->routes[strtoupper($method)] ?? [] as $route) {
            $pattern = preg_replace('#\{[a-zA-Z_][a-zA-Z0-9_]*\}#', '([^/]+)', $route['uri']);
            if (!preg_match('#^' . $pattern . '$#', $path, $matches)) {
                continue;
            }

            array_shift($matches);
            $parameters = array_map('urldecode', $matches);
            $destination = fn () => $this->invoke($route['action'], $parameters);
            foreach (array_reverse($route['middleware']) as $middleware) {
                $next = $destination;
                $destination = fn () => $middleware->handle($next);
            }
            $destination();
            return;
        }

        foreach($this->routes as $registeredMethod=>$routes){if(strtoupper($method)===$registeredMethod)continue;foreach($routes as $route){$pattern=preg_replace('#\{[a-zA-Z_][a-zA-Z0-9_]*\}#','([^/]+)',$route['uri']);if(preg_match('#^'.$pattern.'$#',$path)){header('Allow: '.$registeredMethod);render_error(405,'Phương thức không được phép');return;}}}
        render_error(404,'Không tìm thấy trang');
    }

    private function invoke(array|callable $action, array $parameters): void
    {
        if (is_callable($action)) {
            $action(...$parameters);
            return;
        }

        [$controller, $method] = $action;
        (new $controller())->{$method}(...$parameters);
    }

    private function normalizePath(string $requestUri): string
    {
        $path = '/' . trim((string) parse_url($requestUri, PHP_URL_PATH), '/');
        $scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($scriptDirectory !== '/' && $scriptDirectory !== '.' && str_starts_with($path, $scriptDirectory)) {
            $path = substr($path, strlen($scriptDirectory)) ?: '/';
        }

        return $path === '//' ? '/' : $path;
    }
}
