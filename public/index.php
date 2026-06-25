<?php

declare(strict_types=1);

use App\Core\Request;
use App\Core\Router;

require_once __DIR__ . '/../config/bootstrap.php';
require_once base_path('config/routes.php');

$router = new Router();
$routes($router);
$router->dispatch(new Request());
