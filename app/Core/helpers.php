<?php

declare(strict_types=1);

use App\Core\Session;

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        $base = dirname(__DIR__, 2);

        return $path === '' ? $base : $base . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR . '/');
    }
}

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return $_ENV[$key] ?? $_SERVER[$key] ?? $default;
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        static $cache = [];

        [$file, $option] = array_pad(explode('.', $key, 2), 2, null);

        if ($file === null) {
            return $default;
        }

        if (!array_key_exists($file, $cache)) {
            $configPath = base_path('config/' . $file . '.php');
            $cache[$file] = is_file($configPath) ? require $configPath : [];
        }

        if ($option === null) {
            return $cache[$file];
        }

        return $cache[$file][$option] ?? $default;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return app_url($path);
    }
}

if (!function_exists('route_url')) {
    function route_url(string $path = ''): string
    {
        return app_url($path);
    }
}

if (!function_exists('app_url')) {
    function app_url(string $path = ''): string
    {
        $baseUrl = rtrim((string) config('app.url', ''), '/');
        $trimmedPath = ltrim($path, '/');

        if ($trimmedPath === '') {
            return $baseUrl;
        }

        return $baseUrl . '/' . $trimmedPath;
    }
}

if (!function_exists('app_base_path')) {
    function app_base_path(): string
    {
        $path = (string) parse_url((string) config('app.url', ''), PHP_URL_PATH);
        $path = trim($path);

        if ($path === '' || $path === '/') {
            return '';
        }

        return rtrim($path, '/');
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        return Session::getFlash('old')[$key] ?? $default;
    }
}

if (!function_exists('flash')) {
    function flash(string $key): mixed
    {
        return Session::getFlash($key);
    }
}
