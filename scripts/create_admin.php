<?php

// Account creation is available only from a terminal, never from the website.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../core/Database.php';

try {
    $db = Database::connect();
    if ((int) $db->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0) {
        fwrite(STDERR, "An administrator already exists. No changes were made.\n");
        exit(1);
    }

    echo "Username (3-50 letters, digits or underscores): ";
    $username = trim(fgets(STDIN) ?: '');
    echo "Password (12-72 bytes; input is visible in this terminal): ";
    $password = rtrim(fgets(STDIN) ?: '', "\r\n");
    echo "Confirm password: ";
    $confirmation = rtrim(fgets(STDIN) ?: '', "\r\n");

    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/D', $username)) {
        throw new RuntimeException('Invalid username.');
    }
    if (strlen($password) < 12 || strlen($password) > 72
        || preg_match('/[\x00-\x1F\x7F]/', $password) || trim($password) === '') {
        throw new RuntimeException('Use a password of 12-72 bytes without control characters.');
    }
    if ($password !== $confirmation) {
        throw new RuntimeException('The passwords do not match.');
    }

    $statement = $db->prepare('INSERT INTO admins (id, username, password_hash)
        VALUES (1, :username, :password_hash)');
    $statement->execute([
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
    echo "Administrator created. Only a password hash was stored.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, 'Setup failed: ' . $exception->getMessage() . "\n");
    exit(1);
}
