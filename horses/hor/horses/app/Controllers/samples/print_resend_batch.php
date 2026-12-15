<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/samples') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'SAMPLES_DEPARTMENT']);
require (dirname(__DIR__,3) . '/samples') . '/../db.php';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$batchId = (int)($_GET['batch_id'] ?? 0);

if ($batchId <= 0) {
    http_response_code(400);
    exit('Invalid batch.');
}

/* =========================================================
   BATCH
========================================================= */

$batchStmt = $pdo->prepare("
    SELECT
        b.id,
        b.batch_code,
        b.lab_name,
        b.notes,
        b.created_at,
        u.full_name AS created_by_name
    FROM lab_resend_batches b
    LEFT JOIN users u
        ON u.id = b.created_by
    WHERE b.id = ?
    LIMIT 1
");

$batchStmt->execute([$batchId]);
$batch = $batchStmt->fetch();

if (!$batch) {
    http_response_code(404);
    exit('Batch not found.');
}

/* =========================================================
   PRINT DATA
   نجمع الأب والأم الجديدين في سطر واحد لكل خيل
========================================================= */

$itemsStmt = $pdo->prepare("
    SELECT
        h.id AS horse_id,
        h.english_name AS sample_name,

        current_sample.sample_number AS horse_sample_number,
        current_sample.lab_number AS horse_lab_number,

        MAX(
            CASE
                WHEN sr.parent_type = 'FATHER'
                THEN new_parent.english_name
            END
        ) AS new_sire_name,

        MAX(
            CASE
                WHEN sr.parent_type = 'FATHER'
                THEN sr.new_sample_number
            END
        ) AS new_sire_sample_number,

        MAX(
            CASE
                WHEN sr.parent_type = 'FATHER'
                THEN new_parent_sample.lab_number
            END
        ) AS new_sire_lab_number,

        MAX(
            CASE
                WHEN sr.parent_type = 'MOTHER'
                THEN new_parent.english_name
            END
        ) AS new_dam_name,

        MAX(
            CASE
                WHEN sr.parent_type = 'MOTHER'
                THEN sr.new_sample_number
            END
        ) AS new_dam_sample_number,

        MAX(
            CASE
                WHEN sr.parent_type = 'MOTHER'
                THEN new_parent_sample.lab_number
            END
        ) AS new_dam_lab_number

    FROM lab_resend_items i

    INNER JOIN sample_replacements sr
        ON sr.id = i.replacement_id

    INNER JOIN horses h
        ON h.id = i.horse_id

    LEFT JOIN samples current_sample
        ON current_sample.id = h.current_sample_id

    LEFT JOIN horses new_parent
        ON new_parent.id = sr.new_parent_horse_id

    LEFT JOIN samples new_parent_sample
        ON new_parent_sample.id = new_parent.current_sample_id

    WHERE i.batch_id = ?

    GROUP BY
        h.id,
        h.english_name,
        current_sample.sample_number,
        current_sample.lab_number

    ORDER BY h.english_name ASC
");

$itemsStmt->execute([$batchId]);
$items = $itemsStmt->fetchAll();

require dirname(__DIR__,2) . '/Views/samples/print_resend_batch.php';
