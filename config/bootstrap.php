<?php

declare(strict_types=1);

use App\Core\Env;
use App\Core\Session;

require_once __DIR__ . '/../app/Core/Env.php';
require_once __DIR__ . '/../app/Core/helpers.php';

Env::load(base_path('.env'));

date_default_timezone_set((string) env('APP_TIMEZONE', 'Europe/Istanbul'));

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = base_path('app/' . str_replace('\\', '/', $relativeClass) . '.php');

    if (is_file($file)) {
        require_once $file;
    }
});

Session::start();

error_reporting(env('APP_DEBUG', false) ? E_ALL : 0);
ini_set('display_errors', env('APP_DEBUG', false) ? '1' : '0');
