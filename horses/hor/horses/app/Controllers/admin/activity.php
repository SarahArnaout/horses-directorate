<?php

declare(strict_types=1);

require (dirname(__DIR__,3) . '/admin') . '/../includes/auth_check.php';
requireRole(['ADMIN']);

require (dirname(__DIR__,3) . '/admin') . '/../db.php';

$activePage = 'activity';


/* =========================================================
 | Helpers
 ========================================================= */

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}


/* =========================================================
 | Search
 ========================================================= */

$search = trim((string) ($_GET['q'] ?? ''));

$params   = [];
$whereSql = '';

if ($search !== '') {
    $whereSql = "
        WHERE (
            u.full_name LIKE ?
            OR u.username LIKE ?
            OR r.name_ar LIKE ?
        )
    ";

    $like = '%' . $search . '%';

    $params = [
        $like,
        $like,
        $like,
    ];
}


/* =========================================================
 | Users Activity
 ========================================================= */

$activitySql = "
    SELECT
        u.id,
        u.full_name,
        u.username,
        u.is_active,
        u.last_login_at,
        r.name_ar AS role_name,
        COUNT(a.id) AS operations_count,
        MAX(a.created_at) AS last_activity
    FROM users AS u
    INNER JOIN roles AS r
        ON r.id = u.role_id
    LEFT JOIN audit_logs AS a
        ON a.user_id = u.id
    {$whereSql}
    GROUP BY
        u.id,
        u.full_name,
        u.username,
        u.is_active,
        u.last_login_at,
        r.name_ar
    ORDER BY
        COALESCE(MAX(a.created_at), u.last_login_at) DESC,
        u.id DESC
";

$stmt = $pdo->prepare($activitySql);
$stmt->execute($params);

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================================================
 | Statistics
 ========================================================= */

$todayOperations = (int) $pdo
    ->query("
        SELECT COUNT(*)
        FROM audit_logs
        WHERE created_at >= CURDATE()
          AND created_at < CURDATE() + INTERVAL 1 DAY
    ")
    ->fetchColumn();

$totalOperations = (int) $pdo
    ->query("
        SELECT COUNT(*)
        FROM audit_logs
    ")
    ->fetchColumn();

$loggedUsers = (int) $pdo
    ->query("
        SELECT COUNT(*)
        FROM users
        WHERE last_login_at IS NOT NULL
    ")
    ->fetchColumn();
require dirname(__DIR__,2) . '/Views/admin/activity.php';
