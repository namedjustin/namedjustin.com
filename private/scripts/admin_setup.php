<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Core\Paths;
use App\DTO\DatabaseConfig;

/** @var DatabaseConfig $config */
$config = require Paths::DB_CONFIG;
$db = new Database($config);
$connection = $db->getConnection();

// Check if the 'admin_credentials' table exists.
$stmt = $connection->query("
    SHOW TABLES
    LIKE 'admin_credentials'
");

if ($stmt === false || $stmt->fetchColumn() === false) {
    fwrite(STDERR, "The 'admin_credentials' table does not exist. You must run the initialize.php script first.\n");
    exit(1);
}

fwrite(STDOUT, "Input password to generate hash: ");

// Ideally we would hide input here but I don't feel like making it cross-platform at the moment.
$password = readline();

if ($password === false) {
    fwrite(STDERR, "Error when entering password. Re-run the script.");
    exit(1);
}

fwrite(STDOUT, "\n");

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $connection->prepare("
    INSERT IGNORE INTO admin_credentials (id, password_hash)
    VALUES (1, :hash)
");

if ($stmt === false) {
    fwrite(STDERR, "Error when inserting password_hash into admin_credentials table.");
    exit(1);
}

$stmt->bindValue(':hash', $hash);
$stmt->execute();

fwrite(STDOUT, "Hash stored in admin_credentials.\n");
