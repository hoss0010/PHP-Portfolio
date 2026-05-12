<?php

require __DIR__ . '/../vendor/autoload.php';

use App\ServiceProvider;
use App\RouteProvider;
use Framework\Kernel;
use Framework\Request;

// Extract the path from the URL
$urlPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (!is_string($urlPath)) {
    $urlPath = '/';
}
$config = array(
    'APP_ENV' => 'development',
    'VIEWS_PATH' => '../app/views',
    'APP_DB' => 'database.sqlite',
);

$kernel = new Kernel($config);
$serviceProvider = new ServiceProvider();
$kernel->registerServices($serviceProvider);
$routeProvider = new RouteProvider();
$kernel->registerRoutes($routeProvider);
$request = new Request($_SERVER['REQUEST_METHOD'] ?? 'GET', $urlPath, $_GET, $_POST);
$response = $kernel->handle($request);
$response->echo();
