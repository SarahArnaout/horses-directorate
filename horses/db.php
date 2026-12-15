<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
    DB_HOST,
    DB_PORT,
    DB_NAME,
    DB_CHARSET
);

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_STRINGIFY_FETCHES => false,
    PDO::ATTR_TIMEOUT => 5,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());

    if (!headers_sent()) {
        http_response_code(503);
        header('Cache-Control: no-store');
        header('Retry-After: 60');
    }

    if (APP_DEBUG && APP_ENV !== 'production') {
        exit('Database connection failed. Check local configuration.');
    }

    exit('الخدمة غير متاحة مؤقتاً. يرجى المحاولة لاحقاً.');
}
