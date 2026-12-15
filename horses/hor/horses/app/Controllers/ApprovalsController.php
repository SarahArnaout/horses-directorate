<?php

declare(strict_types=1);

require_once (dirname(__DIR__, 2) . '/admin') . '/../includes/auth_check.php';
require_once (dirname(__DIR__, 2) . '/admin') . '/../db.php';
require_once (dirname(__DIR__, 2) . '/admin') . '/../includes/approval.php';

requireRole(['ADMIN']);

$activePage = 'approvals';

if (empty($_SESSION['csrf_token']))
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        if (
            !hash_equals(
                $_SESSION['csrf_token'],
                (string) ($_POST['csrf_token'] ?? '')
            )
        )
            throw new RuntimeException('انتهت صلاحية الجلسة.');

        $id = (int) ($_POST['id'] ?? 0);
        $decision = (string) ($_POST['decision'] ?? '');
        $note = trim((string) ($_POST['admin_note'] ?? ''));

        if (
            $id <= 0 ||
            !in_array($decision, ['APPROVED', 'REJECTED'], true)
        )
            throw new RuntimeException('طلب غير صالح.');

        (new \Horses\Services\ApprovalService($pdo))->decide(
            $id,
            $decision,
            $note,
            (int) $currentUser['id']
        );

        $msg = $decision === 'APPROVED'
            ? 'تمت الموافقة على الإجراء.'
            : 'تم رفض الإجراء.';

    } catch (Throwable $e) {

        $err = $e instanceof RuntimeException && !$e instanceof PDOException
            ? $e->getMessage()
            : 'تعذر مراجعة الطلب.';
    }
}

$status = (string) ($_GET['status'] ?? 'PENDING');

if (
    !in_array(
        $status,
        ['PENDING', 'APPROVED', 'REJECTED', 'ALL'],
        true
    )
)
    $status = 'PENDING';

$where = $status === 'ALL'
    ? ''
    : 'WHERE ar.status=?';

$params = $status === 'ALL'
    ? []
    : [$status];

$stmt = $pdo->prepare(
    "SELECT ar.*,u.full_name requester,rv.full_name reviewer,r.name_ar department_name FROM approval_requests ar LEFT JOIN users u ON u.id=ar.requested_by LEFT JOIN roles r ON r.code=ar.department_code LEFT JOIN users rv ON rv.id=ar.reviewed_by $where ORDER BY ar.id DESC LIMIT 300"
);

$stmt->execute($params);

$rows = $stmt->fetchAll();

$counts = [
    'PENDING' => 0,
    'APPROVED' => 0,
    'REJECTED' => 0
];

foreach (
    $pdo->query(
        "SELECT status,COUNT(*) c FROM approval_requests GROUP BY status"
    ) as $c
)
    $counts[$c['status']] = (int) $c['c'];

function e($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

require dirname(__DIR__) . '/Views/admin/approvals.php';
