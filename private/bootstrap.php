<?php

require_once __DIR__ . '/vendor/autoload.php';

session_start();

// Establish the database connection.
$getDb = function (): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = require __DIR__ . '/config/database.php';
    }
    return $pdo;
};

// Grab manifest, so controllers can attach generated js and stylesheets to their views.
$manifestPath = dirname(__DIR__) . '/public_html/dist/.vite/manifest.json';
$manifest = json_decode(
    file_get_contents($manifestPath),
    true
);

$routes = require __DIR__ . '/config/routes.php';

return [
    'db' => $getDb,
    'manifest' => $manifest,
    'routes' => $routes
];
