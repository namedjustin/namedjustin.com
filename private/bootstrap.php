<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Database;
use App\Core\Paths;
use App\Core\Session;
use App\DTO\BootstrapData;
use App\DTO\DatabaseConfig;

$session = new Session();
$session->start();

/** @var DatabaseConfig $config */
$config = require Paths::DB_CONFIG;
$db = new Database($config);


/** @var array<string, \App\DTO\Route> $routes */
$routes = require Paths::ROUTES;

return new BootstrapData(
    db: fn(): PDO => $db->getConnection(),
    session: $session,
    routes: $routes,
);
