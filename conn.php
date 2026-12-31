<?php
declare(strict_types=1);
function database(): PDO {
    $dsn = getenv('DB_DSN');
    $user = getenv('DB_USER');
    if (!$dsn || !$user) {
        http_response_code(503);
        exit('Database configuration missing.');
    }
    try {
        return new PDO($dsn, $user, getenv('DB_PASSWORD'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        http_response_code(503);
        exit('Database unavailable.');
    }
}
