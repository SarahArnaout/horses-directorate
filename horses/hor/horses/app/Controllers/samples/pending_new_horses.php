<?php

declare(strict_types=1);

require (dirname(__DIR__,3) . '/samples') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'SAMPLES_DEPARTMENT']);
require (dirname(__DIR__,3) . '/samples') . '/../db.php';

$activePage = 'pending-samples';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = $_SESSION['pending_sample_message'] ?? null;
$messageType = $_SESSION['pending_sample_message_type'] ?? 'success';

unset(
    $_SESSION['pending_sample_message'],
    $_SESSION['pending_sample_message_type']
);

$horseId = (int) ($_GET['horse_id'] ?? 0);

$pending = $pdo->query("
    SELECT
        h.id,
        h.arabic_name,
        h.english_name,
        h.gender,
        h.birth_date,
        h.color,
        h.registration_status,
        g.name_ar AS governorate_name
    FROM horses h
    LEFT JOIN governorates g
        ON g.id = h.governorate_id
    WHERE h.registration_status = 'WAITING_SAMPLE'
      AND h.current_sample_id IS NULL
      AND COALESCE((SELECT ar.status FROM approval_requests ar WHERE ar.action_code='CREATE_WAITING_SAMPLE' AND ar.entity_type='HORSE' AND ar.entity_id=h.id ORDER BY ar.id DESC LIMIT 1),'APPROVED')='APPROVED'
    ORDER BY
        h.created_at ASC,
        h.id ASC
")->fetchAll(PDO::FETCH_ASSOC);

$horse = null;

if ($horseId) {
    $statement = $pdo->prepare("
        SELECT
            h.*,
            g.name_ar AS governorate_name,
            b.arabic_name AS breeder_name,
            f.arabic_name AS father_name,
            f.english_name AS father_name_en,
            f.tattoo_number AS father_tattoo,
            fs.sample_number AS father_current_sample_number,
            fs.lab_number AS father_lab_number,
            m.arabic_name AS mother_name,
            m.english_name AS mother_name_en,
            m.tattoo_number AS mother_tattoo,
            ms.sample_number AS mother_current_sample_number,
            ms.lab_number AS mother_lab_number,
            mb.arabic_name AS mother_breeder_name,
            mh.arabic_name AS mother_halter_name
        FROM horses h
        LEFT JOIN governorates g
            ON g.id = h.governorate_id
        LEFT JOIN breeders b
            ON b.id = h.breeder_id
        LEFT JOIN horses f
            ON f.id = h.father_horse_id
        LEFT JOIN samples fs
            ON fs.id = f.current_sample_id
        LEFT JOIN horses m
            ON m.id = h.mother_horse_id
        LEFT JOIN samples ms
            ON ms.id = m.current_sample_id
        LEFT JOIN breeders mb
            ON mb.id = m.breeder_id
        LEFT JOIN halters mh
            ON mh.id = m.halter_id
        WHERE h.id = ?
          AND h.registration_status = 'WAITING_SAMPLE'
          AND h.current_sample_id IS NULL
          AND COALESCE((SELECT ar.status FROM approval_requests ar WHERE ar.action_code='CREATE_WAITING_SAMPLE' AND ar.entity_type='HORSE' AND ar.entity_id=h.id ORDER BY ar.id DESC LIMIT 1),'APPROVED')='APPROVED'
    ");

    $statement->execute([$horseId]);
    $horse = $statement->fetch(PDO::FETCH_ASSOC) ?: null;
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

require dirname(__DIR__,2) . '/Views/samples/pending_new_horses.php';
