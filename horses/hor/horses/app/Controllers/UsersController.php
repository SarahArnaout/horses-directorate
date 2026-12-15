<?php

declare(strict_types=1);

require (dirname(__DIR__, 2) . '/admin') . '/../includes/auth_check.php';
requireRole(['ADMIN']);

require (dirname(__DIR__, 2) . '/admin') . '/../db.php';

$activePage = 'users';


/* =========================================================
 | Helpers
 ========================================================= */

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}


/* =========================================================
 | CSRF Token
 ========================================================= */

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


/* =========================================================
 | Handle User Actions
 ========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        /* -----------------------------------------
         | Validate CSRF
         ----------------------------------------- */

        $csrfToken = (string) ($_POST['csrf_token'] ?? '');

        if (
            !hash_equals(
                (string) $_SESSION['csrf_token'],
                $csrfToken
            )
        ) {
            throw new RuntimeException('انتهت صلاحية الجلسة.');
        }


        /* -----------------------------------------
         | Request Data
         ----------------------------------------- */

        $targetUserId = (int) ($_POST['user_id'] ?? 0);
        $action       = (string) ($_POST['action'] ?? '');

        if ($targetUserId <= 0) {
            throw new RuntimeException('المستخدم غير صحيح.');
        }


        /* -----------------------------------------
         | Get Target User
         ----------------------------------------- */

        $userStmt = $pdo->prepare("
            SELECT
                u.id,
                u.full_name,
                u.username,
                u.email,
                u.role_id,
                u.is_active,
                r.code AS role_code
            FROM users AS u
            INNER JOIN roles AS r
                ON r.id = u.role_id
            WHERE u.id = ?
            LIMIT 1
        ");

        $userStmt->execute([$targetUserId]);

        $targetUser = $userStmt->fetch(PDO::FETCH_ASSOC);

        if (!$targetUser) {
            throw new RuntimeException('المستخدم غير موجود.');
        }


        /* -----------------------------------------
         | Determine Action
         ----------------------------------------- */

        $newStatus   = null;
        $auditAction = '';
        $auditOld    = [];
        $auditNew    = [];

        switch ($action) {

            case 'approve':

                $newStatus = 1;

                $auditAction = 'APPROVE_USER';

                $auditOld = [
                    'is_active' => (int) $targetUser['is_active'],
                ];

                $auditNew = [
                    'is_active' => 1,
                ];

                break;


            case 'disable':

                if ($targetUserId === (int) $currentUser['id']) {
                    throw new RuntimeException(
                        'لا يمكنك إيقاف حسابك الحالي.'
                    );
                }

                $newStatus = 0;

                $auditAction = 'DISABLE_USER';

                $auditOld = [
                    'is_active' => (int) $targetUser['is_active'],
                ];

                $auditNew = [
                    'is_active' => 0,
                ];

                break;


            case 'reset_password':
                if ($targetUserId === (int)$currentUser['id']) throw new RuntimeException('استخدم صفحة تغيير كلمة المرور لحسابك.');

                $auditAction = 'RESET_USER_PASSWORD';

                $auditOld = [
                    'password' => '********',
                ];

                $auditNew = [
                    'password_reset' => true,
                ];

                break;


            default:

                throw new RuntimeException('العملية غير صحيحة.');
        }


        /* -----------------------------------------
         | Start Transaction
         ----------------------------------------- */

        $pdo->beginTransaction();
        // Lock target row and refresh the current state before mutation.
        $lock=$pdo->prepare('SELECT is_active FROM users WHERE id=? FOR UPDATE'); $lock->execute([$targetUserId]); $locked=$lock->fetch();
        if(!$locked) throw new RuntimeException('المستخدم غير موجود.');
        if($action!=='reset_password') $auditOld=['is_active'=>(int)$locked['is_active']];


        /* -----------------------------------------
         | Execute Action
         ----------------------------------------- */

        if ($action === 'reset_password') {

            $temporaryPassword = bin2hex(random_bytes(16));

            $passwordHash = password_hash(
                $temporaryPassword,
                PASSWORD_DEFAULT
            );

            $updateStmt = $pdo->prepare("
                UPDATE users
                SET password_hash = ?, auth_version=auth_version+1, must_change_password=1
                WHERE id = ?
            ");

            $updateStmt->execute([
                $passwordHash,
                $targetUserId,
            ]);

        } else {

            $updateStmt = $pdo->prepare("
                UPDATE users
                SET is_active = ?, auth_version=auth_version+1
                WHERE id = ?
            ");

            $updateStmt->execute([
                $newStatus,
                $targetUserId,
            ]);
        }


        /* -----------------------------------------
         | Audit Log
         ----------------------------------------- */

        $auditStmt = $pdo->prepare("
            INSERT INTO audit_logs (
                user_id,
                action,
                entity_type,
                entity_id,
                old_values,
                new_values,
                ip_address,
                user_agent
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $auditStmt->execute([
            (int) $currentUser['id'],
            $auditAction,
            'USER',
            $targetUserId,
            json_encode(
                $auditOld,
                JSON_UNESCAPED_UNICODE
            ),
            json_encode(
                $auditNew,
                JSON_UNESCAPED_UNICODE
            ),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr(
                (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''),
                0,
                500
            ),
        ]);


        /* -----------------------------------------
         | Commit
         ----------------------------------------- */

        $pdo->commit();


        /* -----------------------------------------
         | Success Message
         ----------------------------------------- */

        if ($action === 'reset_password') {

            $_SESSION['admin_users_msg'] =
                'كلمة المرور المؤقتة الجديدة (تظهر مرة واحدة): ' . $temporaryPassword;

        } elseif ($newStatus === 1) {

            $_SESSION['admin_users_msg'] =
                'تم قبول الحساب وأصبح بإمكان المستخدم تسجيل الدخول.';

        } else {

            $_SESSION['admin_users_msg'] =
                'تم إيقاف الحساب.';
        }


        header(
            'Location: '
            . BASE_URL
            . '/admin/users.php'
        );

        exit;

    } catch (Throwable $exception) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['admin_users_error'] =
            $exception instanceof RuntimeException && !$exception instanceof PDOException ? $exception->getMessage() : 'تعذر تنفيذ العملية.';

        header(
            'Location: '
            . BASE_URL
            . '/admin/users.php'
        );

        exit;
    }
}


/* =========================================================
 | Filters
 ========================================================= */

$search = trim(
    (string) ($_GET['q'] ?? '')
);

$status = (string) ($_GET['status'] ?? '');

$where  = [];
$params = [];


/* Search */
if ($search !== '') {

    $where[] = "
        (
            u.full_name LIKE ?
            OR u.username LIKE ?
            OR u.email LIKE ?
            OR r.name_ar LIKE ?
        )
    ";

    $like = '%' . $search . '%';

    $params = [
        $like,
        $like,
        $like,
        $like,
    ];
}


/* Status */
if ($status === 'pending') {
    $where[] = 'u.is_active = 0';
}

if ($status === 'active') {
    $where[] = 'u.is_active = 1';
}


$whereSql = $where
    ? 'WHERE ' . implode(' AND ', $where)
    : '';


/* =========================================================
 | Users
 ========================================================= */

$usersSql = "
    SELECT
        u.id,
        u.full_name,
        u.username,
        u.email,
        u.is_active,
        u.last_login_at,
        u.role_id,
        r.name_ar AS role_name,
        r.code AS role_code
    FROM users AS u
    INNER JOIN roles AS r
        ON r.id = u.role_id
    {$whereSql}
    ORDER BY
        u.is_active ASC,
        u.id DESC
";

$usersStmt = $pdo->prepare($usersSql);
$usersStmt->execute($params);

$users = $usersStmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================================================
 | Statistics
 ========================================================= */

$totalUsers = (int) $pdo
    ->query("
        SELECT COUNT(*)
        FROM users
    ")
    ->fetchColumn();

$pendingUsers = (int) $pdo
    ->query("
        SELECT COUNT(*)
        FROM users
        WHERE is_active = 0
    ")
    ->fetchColumn();

$activeUsers = (int) $pdo
    ->query("
        SELECT COUNT(*)
        FROM users
        WHERE is_active = 1
    ")
    ->fetchColumn();


/* =========================================================
 | Flash Messages
 ========================================================= */

$successMessage = $_SESSION['admin_users_msg'] ?? null;
$errorMessage   = $_SESSION['admin_users_error'] ?? null;

unset(
    $_SESSION['admin_users_msg'],
    $_SESSION['admin_users_error']
);


require dirname(__DIR__) . '/Views/admin/users.php';
