<?php

declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/includes/auth_check.php';
require_once dirname(__DIR__, 3) . '/db.php';
require_once dirname(__DIR__, 3) . '/includes/approval.php';
require_once dirname(__DIR__, 3) . '/includes/approval_correction.php';

$activePage = 'my-approvals';

$status = (string) ($_GET['status'] ?? 'REJECTED');

if (!in_array($status, ['REJECTED', 'PENDING', 'APPROVED', 'ALL'], true))
    $status = 'REJECTED';

$params = [$currentUser['role_code']];

$where = 'ar.department_code=?';

if ($status !== 'ALL') {
    $where .= ' AND ar.status=?';
    $params[] = $status;
}

$superseded = "EXISTS (SELECT 1 FROM approval_requests newer WHERE newer.id > ar.id AND newer.department_code=ar.department_code AND newer.action_code=ar.action_code AND newer.entity_type=ar.entity_type AND newer.entity_id=ar.entity_id AND JSON_UNQUOTE(JSON_EXTRACT(CASE WHEN JSON_VALID(newer.new_values) THEN newer.new_values ELSE '{}' END, '\$._corrects_approval_id'))=CAST(ar.id AS CHAR))";

if ($status === 'REJECTED')
    $where .= " AND NOT ($superseded)";

$stmt = $pdo->prepare(
    "SELECT ar.*, ($superseded) AS corrected, u.full_name AS requester, h.arabic_name AS horse_name FROM approval_requests ar LEFT JOIN users u ON u.id=ar.requested_by LEFT JOIN horses h ON h.id=ar.horse_id WHERE $where ORDER BY ar.id DESC LIMIT 300"
);

$stmt->execute($params);

$rows = $stmt->fetchAll();

function e($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

require dirname(__DIR__, 2) . '/Views/admin/my_approvals.php';
