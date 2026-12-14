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

$connection->exec("
    CREATE TABLE IF NOT EXISTS blog_posts (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        posted_at DATE NOT NULL UNIQUE
    ) ENGINE=InnoDB;
");

$connection->exec("
    CREATE TABLE IF NOT EXISTS site_pages (
        page_key VARCHAR(16) PRIMARY KEY,
        content_json LONGTEXT NOT NULL
    ) ENGINE=InnoDB;
");

$connection->exec("
    CREATE TABLE IF NOT EXISTS login_attempts (
        id TINYINT UNSIGNED PRIMARY KEY CHECK (id = 1),
        failed_attempts INT UNSIGNED NOT NULL,
        last_login_attempt INT UNSIGNED NOT NULL
    ) ENGINE=InnoDB;
");

$connection->exec("
    INSERT IGNORE INTO login_attempts (id, failed_attempts, last_login_attempt)
    VALUES (1, 0, 0)
");

$connection->exec("
    CREATE TABLE IF NOT EXISTS admin_credentials (
        id TINYINT UNSIGNED PRIMARY KEY CHECK (id = 1),
        password_hash VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB;
");
