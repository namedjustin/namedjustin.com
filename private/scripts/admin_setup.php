<?php

$db = require dirname(__DIR__) . '/config/database.php';

// Check if the 'admin_credentials' table exists.
$stmt = $db->query("
    SHOW TABLES
    LIKE 'admin_credentials'
");

if ($stmt->fetchColumn() === false)
{
    fwrite(STDERR, "The 'admin_credentials' table does not exist. You must run the initialize.php script first.\n");
    exit(1);
}

fwrite(STDOUT, "Input password to generate hash: ");

// Ideally we would hide input here but I don't feel like making it cross-platform at the moment.
$password = readline();

fwrite(STDOUT, "\n");

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $db->prepare("
    INSERT IGNORE INTO admin_credentials (id, password_hash)
    VALUES (1, :hash)
");
$stmt->bindValue(':hash', $hash);
$stmt->execute();

fwrite(STDOUT, "Hash stored in admin_credentials.\n");
