<?php
declare(strict_types=1);

session_start();

require dirname(__DIR__) . '/src/Support/autoload.php';

use App\Controllers\ProjectController;

/* Base path — this app runs at /Mini-spms-secured/public/ */
$BASE = '/Mini-spms-secured/public';

$uri  = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($uri, PHP_URL_PATH) ?: '/';

if ($BASE !== '' && str_starts_with($path, $BASE)) {
    $path = substr($path, strlen($BASE));
}

$path = rtrim($path, '/');
if ($path === '' || $path === '/index.php') $path = '/';

$routes = [
    '/'       => [ProjectController::class, 'index'],
    '/save'   => [ProjectController::class, 'save'],
    '/delete' => [ProjectController::class, 'delete'],
];

if (!isset($routes[$path])) {
    http_response_code(404);
    exit('Not found');
}

[$class, $action] = $routes[$path];
(new $class())->$action();