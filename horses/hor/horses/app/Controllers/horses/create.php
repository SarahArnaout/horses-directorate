<?php

declare(strict_types=1);

require (dirname(__DIR__, 3) . '/horses') . '/../includes/auth_check.php';

requireRole(['ADMIN', 'REGISTRATION_DEPARTMENT']);

require (dirname(__DIR__, 3) . '/horses') . '/../db.php';

$activePage = 'horse-create';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$governorates = $pdo->query(
    "SELECT id,name_ar FROM governorates ORDER BY id"
)->fetchAll(PDO::FETCH_ASSOC);

$owners = $pdo->query(
    "SELECT id, arabic_name, english_name FROM owners ORDER BY arabic_name ASC, id ASC"
)->fetchAll(PDO::FETCH_ASSOC);

$existingHorseNames = $pdo->query(
    "SELECT arabic_name FROM horses WHERE arabic_name IS NOT NULL AND arabic_name <> ''"
)->fetchAll(PDO::FETCH_COLUMN);

$message = $_SESSION['horse_form_message'] ?? null;

$messageType = $_SESSION['horse_form_message_type'] ?? 'error';

$old = $_SESSION['horse_form_old'] ?? [];

unset(
    $_SESSION['horse_form_message'],
    $_SESSION['horse_form_message_type'],
    $_SESSION['horse_form_old']
);

function oldValue(array $old, string $key): string
{
    return htmlspecialchars(
        (string) ($old[$key] ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

require dirname(__DIR__, 2) . '/Views/horses/create.php';
