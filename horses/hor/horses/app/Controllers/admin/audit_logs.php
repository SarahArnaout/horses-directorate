<?php

declare(strict_types=1);

require (dirname(__DIR__,3) . '/admin') . '/../includes/auth_check.php';
requireRole(['ADMIN']);

require (dirname(__DIR__,3) . '/admin') . '/../db.php';

$activePage = 'audit';


/* =========================================================
 | Helpers
 ========================================================= */

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function pretty(?string $json): string
{
    if (!$json) {
        return '—';
    }

    $decoded = json_decode($json, true);

    if ($decoded === null) {
        return $json;
    }

    return json_encode(
        $decoded,
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    ) ?: $json;
}

function pageUrl(int $page): string
{
    $query = $_GET;
    $query['page'] = $page;

    return BASE_URL . '/admin/audit_logs.php?' . http_build_query($query);
}


/* =========================================================
 | Filters
 ========================================================= */

$search   = trim((string) ($_GET['q'] ?? ''));
$userId   = (int) ($_GET['user_id'] ?? 0);
$dateFrom = trim((string) ($_GET['date_from'] ?? ''));
$dateTo   = trim((string) ($_GET['date_to'] ?? ''));

$where  = [];
$params = [];


/* البحث النصي */
if ($search !== '') {
    $where[] = "
        (
            u.full_name LIKE ?
            OR u.username LIKE ?
            OR a.action LIKE ?
            OR a.entity_type LIKE ?
            OR CAST(a.entity_id AS CHAR) LIKE ?
            OR CAST(a.horse_id AS CHAR) LIKE ?
            OR a.ip_address LIKE ?
        )
    ";

    $like = '%' . $search . '%';

    for ($i = 0; $i < 7; $i++) {
        $params[] = $like;
    }
}


/* فلترة المستخدم */
if ($userId > 0) {
    $where[] = 'a.user_id = ?';
    $params[] = $userId;
}


/* فلترة التاريخ */
if ($dateFrom !== '') {
    $where[] = 'DATE(a.created_at) >= ?';
    $params[] = $dateFrom;
}

if ($dateTo !== '') {
    $where[] = 'DATE(a.created_at) <= ?';
    $params[] = $dateTo;
}


$whereSql = $where
    ? 'WHERE ' . implode(' AND ', $where)
    : '';


/* =========================================================
 | Pagination
 ========================================================= */

$perPage = 30;
$page    = max(1, (int) ($_GET['page'] ?? 1));


$countSql = "
    SELECT COUNT(*)
    FROM audit_logs AS a
    LEFT JOIN users AS u
        ON u.id = a.user_id
    {$whereSql}
";

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$total = (int) $countStmt->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));

$page   = min($page, $pages);
$offset = ($page - 1) * $perPage;


/* =========================================================
 | Audit Logs
 ========================================================= */

$logsSql = "
    SELECT
        a.*,
        u.full_name AS user_name,
        u.username
    FROM audit_logs AS a
    LEFT JOIN users AS u
        ON u.id = a.user_id
    {$whereSql}
    ORDER BY a.id DESC
    LIMIT {$perPage}
    OFFSET {$offset}
";

$stmt = $pdo->prepare($logsSql);
$stmt->execute($params);

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================================================
 | Users
 ========================================================= */

$users = $pdo
    ->query("
        SELECT
            id,
            full_name,
            username
        FROM users
        ORDER BY full_name
    ")
    ->fetchAll(PDO::FETCH_ASSOC);
require dirname(__DIR__,2) . '/Views/admin/audit_logs.php';
