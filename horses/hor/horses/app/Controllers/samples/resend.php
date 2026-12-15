<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/samples') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'SAMPLES_DEPARTMENT']);
require (dirname(__DIR__,3) . '/samples') . '/../db.php';

$activePage = 'resend';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function parentText(string $type): string
{
    return $type === 'FATHER' ? 'الأب' : 'الأم';
}

/* =========================================================
   AJAX: CREATE RESEND BATCH
========================================================= */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'create_resend_batch'
) {
    header('Content-Type: application/json; charset=utf-8');

    try {
        if (
            empty($_SESSION['csrf_token'])
            || !hash_equals(
                $_SESSION['csrf_token'],
                (string)($_POST['csrf_token'] ?? '')
            )
        ) {
            throw new RuntimeException('انتهت صلاحية الجلسة. أعد تحميل الصفحة.');
        }

        $ids = $_POST['replacement_ids'] ?? [];

        if (!is_array($ids)) {
            throw new RuntimeException('قائمة العينات غير صحيحة.');
        }

        $ids = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            fn ($id) => $id > 0
        )));

        if (!$ids) {
            throw new RuntimeException('اختر عينة واحدة على الأقل لإعادة الإرسال.');
        }

        if (count($ids) > 250) {
            throw new RuntimeException('الحد الأقصى للإرسالية الواحدة هو 250 عينة.');
        }

        $labName = trim((string)($_POST['lab_name'] ?? ''));
        $notes = trim((string)($_POST['batch_notes'] ?? ''));

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $pdo->beginTransaction();
        (new \Horses\Models\HorseRepository($pdo))->graph(true);
        $stmt = $pdo->prepare("
            SELECT
                sr.id AS replacement_id,
                sr.horse_id,
                sr.parent_type,
                sr.old_sample_number,
                sr.new_sample_number,
                sr.status,

                h.arabic_name,
                h.english_name,
                h.parcel_number,
                h.gender,
                h.birth_date,
                h.tattoo_number,

                s.sample_number AS horse_sample_number,
                s.lab_number,
                s.laboratory_result

            FROM sample_replacements sr

            INNER JOIN horses h
                ON h.id = sr.horse_id

            LEFT JOIN samples s
                ON s.id = h.current_sample_id

            WHERE sr.id IN ($placeholders)
              AND sr.status = 'PENDING_LAB'

            ORDER BY sr.id FOR UPDATE
        ");

        $stmt->execute($ids);
        $selected = $stmt->fetchAll();

        if (count($selected) !== count($ids)) {
            throw new RuntimeException(
                'بعض السجلات المحددة لم تعد قيد الإرسال. أعد تحميل الصفحة وحاول مرة أخرى.'
            );
        }

        /*
         * رقم الإرسالية:
         * LAB-YYYYMMDD-000123
         */
        $batchStmt = $pdo->prepare("
            INSERT INTO lab_resend_batches (
                batch_code,
                lab_name,
                notes,
                created_by
            )
            VALUES ('TEMP', ?, ?, ?)
        ");

        $batchStmt->execute([
            $labName !== '' ? $labName : null,
            $notes !== '' ? $notes : null,
            $currentUser['id']
        ]);

        $batchId = (int)$pdo->lastInsertId();

        $batchCode =
            'LAB-'
            . date('Ymd')
            . '-'
            . str_pad((string)$batchId, 6, '0', STR_PAD_LEFT);

        $pdo->prepare("
            UPDATE lab_resend_batches
            SET batch_code = ?
            WHERE id = ?
        ")->execute([
            $batchCode,
            $batchId
        ]);

        $itemStmt = $pdo->prepare("
            INSERT INTO lab_resend_items (
                batch_id,
                replacement_id,
                horse_id,
                parent_type,
                old_sample_number,
                new_sample_number
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        foreach ($selected as $row) {
            $itemStmt->execute([
                $batchId,
                (int)$row['replacement_id'],
                (int)$row['horse_id'],
                $row['parent_type'],
                $row['old_sample_number'],
                $row['new_sample_number']
            ]);
        }

        $auditStmt = $pdo->prepare("
            INSERT INTO audit_logs (
                user_id,
                action,
                entity_type,
                entity_id,
                horse_id,
                new_values,
                ip_address,
                user_agent
            )
            VALUES (?, 'CREATE_LAB_RESEND_BATCH', 'LAB_RESEND_BATCH', ?, NULL, ?, ?, ?)
        ");

        $auditStmt->execute([
            $currentUser['id'],
            $batchId,
            json_encode([
                'batch_code' => $batchCode,
                'lab_name' => $labName,
                'replacement_ids' => $ids,
                'count' => count($ids)
            ], JSON_UNESCAPED_UNICODE),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500)
        ]);

        $pdo->commit();

        echo json_encode([
            'ok' => true,
            'message' => 'تم إنشاء إرسالية المختبر بنجاح.',
            'batch_id' => $batchId,
            'batch_code' => $batchCode,
           'print_url' =>
    BASE_URL
    . '/samples/print_resend_batch.php?batch_id='
    . $batchId
        ], JSON_UNESCAPED_UNICODE);

        exit;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        http_response_code(422);

        echo json_encode([
            'ok' => false,
            'message' => ($e instanceof PDOException ? 'تعذر إتمام العملية.' : $e->getMessage())
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}

/* =========================================================
   PRINT ONE BATCH
========================================================= */
$printBatchId = (int)($_GET['print_batch'] ?? 0);

if ($printBatchId > 0) {

    $batchStmt = $pdo->prepare("
        SELECT
            b.*,
            u.full_name AS created_by_name
        FROM lab_resend_batches b
        LEFT JOIN users u ON u.id = b.created_by
        WHERE b.id = ?
        LIMIT 1
    ");

    $batchStmt->execute([$printBatchId]);
    $batch = $batchStmt->fetch();

    if (!$batch) {
        http_response_code(404);
        exit('الإرسالية غير موجودة.');
    }

    $itemsStmt = $pdo->prepare("
        SELECT
            i.*,
            h.arabic_name,
            h.english_name,
            h.gender,
            h.birth_date,
            h.parcel_number,
            h.tattoo_number,
            s.sample_number AS horse_sample_number
        FROM lab_resend_items i
        INNER JOIN horses h ON h.id = i.horse_id
        LEFT JOIN samples s ON s.id = h.current_sample_id
        WHERE i.batch_id = ?
        ORDER BY i.id
    ");

    $itemsStmt->execute([$printBatchId]);
    $printItems = $itemsStmt->fetchAll();

    require dirname(__DIR__,2).'/Views/samples/resend_print.php';
    exit;
}

/* =========================================================
   FILTERS
========================================================= */
$parentFilter = trim((string)($_GET['parent_type'] ?? ''));
$onlyNotSent = (string)($_GET['not_sent'] ?? '') === '1';

$where = ["sr.status = 'PENDING_LAB'"];
$params = [];

require_once (dirname(__DIR__,3) . '/samples') . '/../includes/components/horse-search/search.php';
$horseSearchMode = 'resend';
horseSearchApply($horseSearchMode, $where, $params);

if (in_array($parentFilter, ['FATHER', 'MOTHER'], true)) {
    $where[] = "sr.parent_type = ?";
    $params[] = $parentFilter;
}

if ($onlyNotSent) {
    $where[] = "NOT EXISTS (
        SELECT 1
        FROM lab_resend_items li
        WHERE li.replacement_id = sr.id
    )";
}

$whereSql = ' WHERE ' . implode(' AND ', $where);

/* =========================================================
   PENDING RESENDS
========================================================= */
$sql = "
    SELECT
        sr.id AS replacement_id,
        sr.horse_id,
        sr.parent_type,
        sr.old_sample_number,
        sr.new_sample_number,
        sr.reason,
        sr.created_at,

        h.arabic_name,
        h.english_name,
        h.gender,
        h.parcel_number,
        h.birth_date,
        h.tattoo_number,

        s.sample_number AS horse_sample_number,
        s.lab_number,
        s.laboratory_result,

        old_parent.arabic_name AS old_parent_name,
        new_parent.arabic_name AS new_parent_name,

        (
            SELECT COUNT(*)
            FROM lab_resend_items li
            WHERE li.replacement_id = sr.id
        ) AS resend_count,

        (
            SELECT MAX(lb.created_at)
            FROM lab_resend_items li
            INNER JOIN lab_resend_batches lb ON lb.id = li.batch_id
            WHERE li.replacement_id = sr.id
        ) AS last_resend_at

    FROM sample_replacements sr

    INNER JOIN horses h
        ON h.id = sr.horse_id

    LEFT JOIN samples s
        ON s.id = h.current_sample_id

    LEFT JOIN horses old_parent
        ON old_parent.id = sr.old_parent_horse_id

    LEFT JOIN horses new_parent
        ON new_parent.id = sr.new_parent_horse_id

    $whereSql

    ORDER BY sr.id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

/* =========================================================
   STATS
========================================================= */
$stats = $pdo->query("
    SELECT
        COUNT(*) AS pending_total,
        SUM(parent_type = 'FATHER') AS father_total,
        SUM(parent_type = 'MOTHER') AS mother_total,
        SUM(
            NOT EXISTS (
                SELECT 1
                FROM lab_resend_items li
                WHERE li.replacement_id = sample_replacements.id
            )
        ) AS never_sent
    FROM sample_replacements
    WHERE status = 'PENDING_LAB'
")->fetch();

/* =========================================================
   RECENT BATCHES
========================================================= */
$batches = $pdo->query("
    SELECT
        b.id,
        b.batch_code,
        b.lab_name,
        b.created_at,
        u.full_name AS created_by_name,
        COUNT(i.id) AS items_count,

        GROUP_CONCAT(
            DISTINCT h.arabic_name
            ORDER BY i.id
            SEPARATOR ' | '
        ) AS horse_names,

        GROUP_CONCAT(
            DISTINCT s.sample_number
            ORDER BY i.id
            SEPARATOR ' | '
        ) AS sample_numbers,

        GROUP_CONCAT(
            DISTINCT s.lab_number
            ORDER BY i.id
            SEPARATOR ' | '
        ) AS lab_numbers

    FROM lab_resend_batches b

    LEFT JOIN lab_resend_items i
        ON i.batch_id = b.id

    LEFT JOIN horses h
        ON h.id = i.horse_id

    LEFT JOIN samples s
        ON s.id = h.current_sample_id

    LEFT JOIN users u
        ON u.id = b.created_by

    GROUP BY
        b.id,
        b.batch_code,
        b.lab_name,
        b.created_at,
        u.full_name

    ORDER BY b.id DESC
    LIMIT 15
")->fetchAll();

require dirname(__DIR__,2) . '/Views/samples/resend.php';
