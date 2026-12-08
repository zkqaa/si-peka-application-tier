<?php
namespace App\Core;

class Router {
    private array $routes = [];

    public function add(string $method, string $path, callable $handler): void {
        $this->routes[] = [
            'method'  => strtoupper($method),
            'path'    => $path,
            'handler' => $handler
        ];
    }

    public function dispatch(string $method, string $uri): void {
        $rawPath = (string) parse_url($uri, PHP_URL_PATH);
        $path = rtrim($rawPath, '/') ?: '/';
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([a-zA-Z0-9_-]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if ($route['method'] === $method && preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                call_user_func_array($route['handler'], $matches);
                return;
            }
        }

        Response::json(false, "Endpoint {$method} {$path} tidak ditemukan", null, 404);
    }
}