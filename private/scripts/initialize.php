<?php

$db = require dirname(__DIR__) . '/config/database.php';

$db->exec("
    CREATE TABLE IF NOT EXISTS blog_posts (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        posted_at DATE NOT NULL UNIQUE
    ) ENGINE=InnoDB;
");

$db->exec("
    CREATE TABLE IF NOT EXISTS login_attempts (
        id TINYINT UNSIGNED PRIMARY KEY CHECK (id = 1),
        failed_attempts INT UNSIGNED NOT NULL,
        last_login_attempt INT UNSIGNED NOT NULL
    ) ENGINE=InnoDB;
");

$db->exec("
    INSERT IGNORE INTO login_attempts (id, failed_attempts, locked_at)
    VALUES (1, 0, NULL)
");

$db->exec("
    CREATE TABLE IF NOT EXISTS admin_credentials (
        id TINYINT UNSIGNED PRIMARY KEY CHECK (id = 1),
        password_hash VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB;
");
