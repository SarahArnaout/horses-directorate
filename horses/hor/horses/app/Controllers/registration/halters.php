<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/registration') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'REGISTRATION_DEPARTMENT']);
require (dirname(__DIR__,3) . '/registration') . '/../db.php';

$activePage = 'halters';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/* =========================================================
   ADD HALTER
========================================================= */

$message = null;
$messageType = 'success';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'add_halter'
) {
    try {

        if (
            empty($_SESSION['csrf_token'])
            || !hash_equals(
                $_SESSION['csrf_token'],
                (string)($_POST['csrf_token'] ?? '')
            )
        ) {
            throw new RuntimeException(
                'انتهت صلاحية الجلسة. أعد تحميل الصفحة.'
            );
        }

        $arabicName =
            trim((string)($_POST['arabic_name'] ?? ''));

        $englishName =
            trim((string)($_POST['english_name'] ?? ''));

        if ($arabicName === '') {
            throw new RuntimeException(
                'اسم الرسن بالعربي مطلوب.'
            );
        }

        if (mb_strlen($arabicName) > 150) {
            throw new RuntimeException(
                'اسم الرسن بالعربي طويل جداً.'
            );
        }

        if (
            $englishName !== ''
            && mb_strlen($englishName) > 150
        ) {
            throw new RuntimeException(
                'اسم الرسن بالإنكليزي طويل جداً.'
            );
        }

        /*
         * منع تكرار الاسم العربي
         */
        $check = $pdo->prepare("
            SELECT id
            FROM halters
            WHERE arabic_name = ?
            LIMIT 1
        ");

        $check->execute([
            $arabicName
        ]);

        if ($check->fetch()) {
            throw new RuntimeException(
                'يوجد رسن بنفس الاسم العربي مسبقاً.'
            );
        }

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO halters
            (
                arabic_name,
                english_name
            )
            VALUES
            (
                ?,
                ?
            )
        ");

        $stmt->execute([
            $arabicName,
            $englishName !== ''
                ? $englishName
                : null
        ]);

        $halterId =
            (int)$pdo->lastInsertId();

        /*
         * Audit log إن كان الجدول موجوداً
         */
        $auditTableExists =
            (int)$pdo
                ->query("
                    SELECT COUNT(*)
                    FROM information_schema.tables
                    WHERE table_schema = DATABASE()
                      AND table_name = 'audit_logs'
                ")
                ->fetchColumn();

        if ($auditTableExists > 0) {

            $audit = $pdo->prepare("
                INSERT INTO audit_logs
                (
                    user_id,
                    action,
                    entity_type,
                    entity_id,
                    horse_id,
                    new_values,
                    ip_address,
                    user_agent
                )
                VALUES
                (
                    ?,
                    'CREATE_HALTER',
                    'HALTER',
                    ?,
                    NULL,
                    ?,
                    ?,
                    ?
                )
            ");

            $audit->execute([
                $currentUser['id'],
                $halterId,
                json_encode([
                    'arabic_name' => $arabicName,
                    'english_name' => $englishName
                ], JSON_UNESCAPED_UNICODE),
                $_SERVER['REMOTE_ADDR'] ?? null,
                substr(
                    (string)($_SERVER['HTTP_USER_AGENT'] ?? ''),
                    0,
                    500
                )
            ]);
        }

        $pdo->commit();

        $_SESSION['halter_message'] =
            'تمت إضافة الرسن بنجاح.';

        header(
            'Location: '
            . BASE_URL
            . '/registration/halters.php'
        );

        exit;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['halter_message'] =
            ($e instanceof PDOException ? 'تعذر إتمام العملية.' : $e->getMessage());

        $_SESSION['halter_message_type'] =
            'error';

        $_SESSION['halter_open_modal'] =
            true;

        $_SESSION['halter_old'] = [
            'arabic_name' =>
                trim((string)($_POST['arabic_name'] ?? '')),

            'english_name' =>
                trim((string)($_POST['english_name'] ?? ''))
        ];

        header(
            'Location: '
            . BASE_URL
            . '/registration/halters.php'
        );

        exit;
    }
}

/* =========================================================
   FLASH MESSAGE
========================================================= */

$message =
    $_SESSION['halter_message']
    ?? null;

$messageType =
    $_SESSION['halter_message_type']
    ?? 'success';

$openModal =
    !empty(
        $_SESSION['halter_open_modal']
    );

$old =
    $_SESSION['halter_old']
    ?? [
        'arabic_name' => '',
        'english_name' => ''
    ];

unset(
    $_SESSION['halter_message'],
    $_SESSION['halter_message_type'],
    $_SESSION['halter_open_modal'],
    $_SESSION['halter_old']
);

/* =========================================================
   SEARCH
========================================================= */

$search =
    trim(
        (string)($_GET['search'] ?? '')
    );

/* =========================================================
   PAGINATION
========================================================= */

$perPage = 10;

$page = max(
    1,
    (int)($_GET['page'] ?? 1)
);

$where = '';
$params = [];

if ($search !== '') {

    $where = "
        WHERE
            h.arabic_name LIKE ?
            OR h.english_name LIKE ?
    ";

    $like =
        '%' . $search . '%';

    $params = [
        $like,
        $like
    ];
}

/* =========================================================
   HALTERS + PAGINATION
========================================================= */

$countStmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM halters h
    $where
");

$countStmt->execute($params);

$totalFiltered =
    (int)$countStmt->fetchColumn();

$totalPages = max(
    1,
    (int)ceil($totalFiltered / $perPage)
);

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset =
    ($page - 1) * $perPage;

$stmt = $pdo->prepare("
    SELECT
        h.id,
        h.arabic_name,
        h.english_name,
        h.created_at,

        (
            SELECT COUNT(*)
            FROM horses ho
            WHERE ho.halter_id = h.id
        ) AS horses_count

    FROM halters h

    $where

    ORDER BY h.id DESC

    LIMIT $perPage
    OFFSET $offset
");

$stmt->execute($params);

$halters =
    $stmt->fetchAll();


function halterPageUrl(int $targetPage): string
{
    $query = $_GET;
    $query['page'] = $targetPage;

    return
        BASE_URL
        . '/registration/halters.php?'
        . http_build_query($query);
}


$fromRow =
    $totalFiltered > 0
        ? $offset + 1
        : 0;

$toRow =
    min(
        $offset + $perPage,
        $totalFiltered
    );


/* =========================================================
   STATS
========================================================= */

$totalHalters =
    (int)$pdo
        ->query("
            SELECT COUNT(*)
            FROM halters
        ")
        ->fetchColumn();

$totalUsedHalters =
    (int)$pdo
        ->query("
            SELECT COUNT(
                DISTINCT halter_id
            )
            FROM horses
            WHERE halter_id IS NOT NULL
        ")
        ->fetchColumn();

$totalHorsesWithHalter =
    (int)$pdo
        ->query("
            SELECT COUNT(*)
            FROM horses
            WHERE halter_id IS NOT NULL
        ")
        ->fetchColumn();

require dirname(__DIR__,2) . '/Views/registration/halters.php';
