<?php
declare(strict_types=1);

require dirname(__DIR__,2) . '/includes/auth_check.php';
requireRole(['ADMIN','SAMPLES_DEPARTMENT','REGISTRATION_DEPARTMENT','IMPORT_EXPORT_DEPARTMENT','EVENTS_DEPARTMENT']);
require dirname(__DIR__,2) . '/db.php';

$activePage = 'audit';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function actionText(?string $action): string
{
    return match ($action) {
        'CREATE_HORSE' => 'إضافة خيل',
        'UPDATE_HORSE' => 'تعديل خيل',
        'UPDATE_HORSE_PROFILE' => 'تعديل ذاتية الخيل',
        'UPDATE_HORSE_NOTES' => 'تعديل ملاحظات الخيل',
        'UPDATE_TATTOO' => 'تعديل الوشم',
        'CREATE_OWNER' => 'إضافة مالك',
        'UPDATE_OWNER' => 'تعديل مالك',
        'TRANSFER_OWNERSHIP' => 'نقل ملكية',
        'CREATE_BREEDER' => 'إضافة مولد',
        'UPDATE_BREEDER' => 'تعديل مولد',
        'CREATE_HALTER' => 'إضافة رسن',
        'UPDATE_HALTER' => 'تعديل رسن',
        'CREATE_SAMPLE' => 'إضافة عينة',
        'UPDATE_SAMPLE' => 'تعديل عينة',
        'UPDATE_LAB_RESULT' => 'تعديل نتيجة المختبر',
        'REPLACE_SAMPLE', 'SAMPLE_REPLACEMENT' => 'استبدال عينة',
        'CREATE_IMPORT_EXPORT_OPERATION' => 'إضافة عملية استيراد / تصدير',
        'UPDATE_IMPORT_EXPORT_OPERATION' => 'تعديل عملية استيراد / تصدير',
        'CREATE_EVENT' => 'إضافة فعالية',
        'UPDATE_EVENT' => 'تعديل فعالية',
        'LOGIN' => 'تسجيل دخول',
        'LOGOUT' => 'تسجيل خروج',
        null, '' => '—',
        default => (string)$action
    };
}

function entityText(?string $entity): string
{
    return match ($entity) {
        'HORSE' => 'خيل',
        'OWNER' => 'مالك',
        'BREEDER' => 'مولد',
        'HALTER' => 'رسن',
        'SAMPLE' => 'عينة',
        'OWNERSHIP' => 'ملكية',
        'USER' => 'مستخدم',
        'IMPORT_EXPORT_OPERATION' => 'استيراد / تصدير',
        'EVENT' => 'فعالية',
        null, '' => '—',
        default => (string)$entity
    };
}

/* =========================================================
   FILTERS
========================================================= */

$search = trim((string)($_GET['search'] ?? ''));
$userId = (int)($_GET['user_id'] ?? 0);
$action = trim((string)($_GET['action'] ?? ''));
$entityType = trim((string)($_GET['entity_type'] ?? ''));
$dateFrom = trim((string)($_GET['date_from'] ?? ''));
$dateTo = trim((string)($_GET['date_to'] ?? ''));

$where = [];
$params = [];
if($currentUser['role_code']!=='ADMIN'){ $where[]='a.user_id = ?'; $params[]=$currentUser['id']; }

if ($search !== '') {
    $where[] = "(
        u.full_name LIKE ?
        OR u.username LIKE ?
        OR a.action LIKE ?
        OR a.entity_type LIKE ?
        OR CAST(a.entity_id AS CHAR) LIKE ?
        OR CAST(a.horse_id AS CHAR) LIKE ?
        OR a.ip_address LIKE ?
    )";

    $like = '%' . $search . '%';

    for ($i = 0; $i < 7; $i++) {
        $params[] = $like;
    }
}

if ($userId > 0) {
    $where[] = 'a.user_id = ?';
    $params[] = $userId;
}

if ($action !== '') {
    $where[] = 'a.action = ?';
    $params[] = $action;
}

if ($entityType !== '') {
    $where[] = 'a.entity_type = ?';
    $params[] = $entityType;
}

if ($dateFrom !== '') {
    $where[] = 'DATE(a.created_at) >= ?';
    $params[] = $dateFrom;
}

if ($dateTo !== '') {
    $where[] = 'DATE(a.created_at) <= ?';
    $params[] = $dateTo;
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

/* =========================================================
   PAGINATION
========================================================= */

$perPage = 20;
$page = max(1, (int)($_GET['page'] ?? 1));

$countStmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM audit_logs a
    LEFT JOIN users u
        ON u.id = a.user_id
    $whereSql
");

$countStmt->execute($params);

$totalFiltered = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalFiltered / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

/* =========================================================
   DATA
========================================================= */

$stmt = $pdo->prepare("
    SELECT
        a.id,
        a.user_id,
        a.action,
        a.entity_type,
        a.entity_id,
        a.horse_id,
        a.old_values,
        a.new_values,
        a.ip_address,
        a.user_agent,
        a.created_at,
        u.full_name AS user_name,
        u.username
    FROM audit_logs a
    LEFT JOIN users u
        ON u.id = a.user_id
    $whereSql
    ORDER BY a.id DESC
    LIMIT $perPage
    OFFSET $offset
");

$stmt->execute($params);
$rows = $stmt->fetchAll();

/* =========================================================
   FILTER LISTS
========================================================= */

$users = $currentUser['role_code']==='ADMIN' ? $pdo->query('SELECT id,full_name,username FROM users ORDER BY full_name')->fetchAll() : [['id'=>$currentUser['id'],'full_name'=>$currentUser['full_name'],'username'=>$currentUser['username']]];

$auditScope=$currentUser['role_code']==='ADMIN'?'':' AND user_id = '.(int)$currentUser['id'];
$actions = $pdo->query("
    SELECT DISTINCT action
    FROM audit_logs
    WHERE action IS NOT NULL
      AND action <> '' $auditScope
    ORDER BY action
")->fetchAll(PDO::FETCH_COLUMN);

$entityTypes = $pdo->query("
    SELECT DISTINCT entity_type
    FROM audit_logs
    WHERE entity_type IS NOT NULL
      AND entity_type <> '' $auditScope
    ORDER BY entity_type
")->fetchAll(PDO::FETCH_COLUMN);

function pageUrl(int $targetPage): string
{
    $query = $_GET;
    $query['page'] = $targetPage;

    return BASE_URL
        . '/audit_logs.php?'
        . http_build_query($query);
}

$fromRow = $totalFiltered > 0 ? $offset + 1 : 0;
$toRow = min($offset + $perPage, $totalFiltered);
require dirname(__DIR__) . '/Views/audit_logs_all.php';
