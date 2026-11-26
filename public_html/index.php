<?php

declare(strict_types=1);

use App\Core\ViewContext;

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD', 'POST'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD, POST');
    exit;
}

/** @var array{db: \Closure(): \PDO, routes: array<string, \App\DTO\Route>} $app */
$app = require dirname(__DIR__) . '/private/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

if ($path !== '/' && str_ends_with($path, '/')) {
    $cleanPath = '/' . trim($path, '/');
    $query = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';

    header('Location: ' . $cleanPath . $query, true, 301);
    exit;
}

$pathKey = '/' . trim($path, '/');

$route = $app['routes'][$pathKey] ?? null;

if ($route !== null) {
    $viewContext = new ViewContext(
        routes: $app['routes'],
        currentRoute: $route->label,
    );

    $factory = $app['routes'][$route]['factory'];
    $controller = $factory($app, $viewContext);
    $controller->handleRequest();
} else {
    http_response_code(404);
    require __DIR__ . '/404.html';
}
