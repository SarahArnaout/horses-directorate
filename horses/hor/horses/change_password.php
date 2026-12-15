<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth_check.php';
require __DIR__ . '/db.php';

(new \Horses\Controllers\PasswordController(
    new \Horses\Models\User($pdo),
    new \Horses\Models\RateLimit($pdo)
))->handle(
    $currentUser,
    $sidebarFile
);
