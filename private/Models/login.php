<?php

// Before we connect to the database, make sure we're doing a POST request.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../../bootstrap.php';

$input_password = $_POST['password'] ?? '';

$stmt = $app['db']->query("
    SELECT password_hash
    FROM admin_credentials
    LIMIT 1
");

$password_hash = $stmt->fetchColumn();

if ($password_hash === false || !password_verify($input_password, $password_hash))
{
    // Incorrect password...
    // Update the values in the login_attempts table.
    $stmt = $app['db']->query('
        UPDATE login_attempts
        SET
            failed_attempts = failed_attempts + 1,
            locked_at = CASE
                WHEN failed_attempts + 1 = 5 THEN UNIX_TIMESTAMP()
                ELSE NULL
            END
        WHERE id = 1
    ');

    echo json_encode(['error' => 'Incorrect password.']);
    exit;
}

session_regenerate_id(true);
$_SESSION['logged_in'] = true;
