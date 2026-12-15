<?php

declare(strict_types=1);

require (dirname(__DIR__, 2) . '/admin') . '/../includes/auth_check.php';

requireRole(['ADMIN']);

require (dirname(__DIR__, 2) . '/admin') . '/../db.php';

$activePage = 'create-website-admin';

if (empty($_SESSION['csrf_token']))
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!hash_equals(
            (string) $_SESSION['csrf_token'],
            (string) ($_POST['csrf_token'] ?? '')
        ))
            throw new RuntimeException('انتهت صلاحية الجلسة.');

        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if (
            $fullName === '' ||
            $username === '' ||
            $email === '' ||
            $password === ''
        )
            throw new RuntimeException('جميع الحقول مطلوبة.');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            throw new RuntimeException('البريد الإلكتروني غير صالح.');

        if (
            strlen($password) < 12 ||
            strlen($password) > 72 ||
            strpos($password, "\0") !== false
        )
            throw new RuntimeException('كلمة المرور يجب أن تكون من 12 إلى 72 بايت.');

        $roleStmt = $pdo->query(
            "SELECT id FROM roles WHERE code='WEBSITE_ADMIN' LIMIT 1"
        );

        $roleId = (int) $roleStmt->fetchColumn();

        if ($roleId <= 0)
            throw new RuntimeException('رول WEBSITE_ADMIN غير موجود. شغّل ملف database_website_content.sql أولاً.');

        $check = $pdo->prepare(
            'SELECT id FROM users WHERE username=? OR email=? LIMIT 1'
        );

        $check->execute([
            $username,
            $email
        ]);

        if ($check->fetch())
            throw new RuntimeException('اسم المستخدم أو البريد مستخدم مسبقاً.');

        $stmt = $pdo->prepare(
            'INSERT INTO users (full_name,username,email,password_hash,role_id,is_active) VALUES (?,?,?,?,?,1)'
        );

        $stmt->execute([
            $fullName,
            $username,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $roleId
        ]);

        $message = 'تم إنشاء مدير الموقع وتفعيل الحساب مباشرة.';

    } catch (Throwable $e) {
        $error = $e instanceof RuntimeException && !$e instanceof PDOException
            ? $e->getMessage()
            : 'تعذر إنشاء الحساب.';
    }
}

require dirname(__DIR__) . '/Views/admin/create_website_admin.php';
