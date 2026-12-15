<?php

declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

\Horses\Core\Session::start();

$pdo = \Horses\Core\Database::connection();

$users = new \Horses\Models\User($pdo);

(new \Horses\Controllers\AuthController(
    $users,
    new \Horses\Models\RateLimit($pdo),
    new \Horses\Services\AuthService($users)
))->submit();
