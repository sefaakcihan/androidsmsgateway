<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, callable|array $handler): void
    {
        $this->map('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->map('POST', $path, $handler);
    }

    private function map(string $method, string $path, callable|array $handler): void
    {
        $this->routes[$method][] = [
            'path' => rtrim($path, '/') ?: '/',
            'handler' => $handler,
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();

        foreach ($this->routes[$method] ?? [] as $route) {
            $matches = $this->match($route['path'], $path);

            if ($matches === null) {
                continue;
            }

            $handler = $route['handler'];

            if (is_array($handler)) {
                [$class, $action] = $handler;
                $instance = new $class();
                $instance->{$action}($request, ...array_values($matches));
                return;
            }

            $handler($request, ...array_values($matches));
            return;
        }

        http_response_code(404);
        echo 'Page not found';
    }

    private function match(string $routePath, string $currentPath): ?array
    {
        $routeSegments = $routePath === '/' ? [] : explode('/', trim($routePath, '/'));
        $currentSegments = $currentPath === '/' ? [] : explode('/', trim($currentPath, '/'));

        if (count($routeSegments) !== count($currentSegments)) {
            return null;
        }

        $parameters = [];

        foreach ($routeSegments as $index => $routeSegment) {
            $currentSegment = $currentSegments[$index];

            if (preg_match('/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/', $routeSegment, $match)) {
                $parameters[$match[1]] = urldecode($currentSegment);
                continue;
            }

            if ($routeSegment !== $currentSegment) {
                return null;
            }
        }

        return $parameters;
    }
}
