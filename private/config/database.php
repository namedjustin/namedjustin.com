<?php

// Load the config (database credentials)
$config = require_once __DIR__ . '/databaseConfig.php';

return new PDO(
    "mysql:host={$config['dbHost']};dbname={$config['dbName']};charset=utf8mb4",
    $config['dbUser'],
    $config['dbPass']
);
