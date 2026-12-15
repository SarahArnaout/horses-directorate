<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/db.php';

securityStartSession();

if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

function redirectWithMessage(string $message, string $type = 'error', string $tab = 'loginForm'): never
{
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    $_SESSION['open_tab'] = $tab;

    header('Location: ' . BASE_URL . '/index.php', true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method Not Allowed');
}

if (!csrfIsValid(isset($_POST['csrf_token']) ? (string)$_POST['csrf_token'] : null)) {
    redirectWithMessage('انتهت صلاحية الطلب. حدّث الصفحة وحاول مرة أخرى.');
}

$action = (string)($_POST['action'] ?? '');
$clientIp = securityClientIp();

if ($action === 'register') {
    if (!PUBLIC_REGISTRATION_ENABLED) {
        redirectWithMessage(
            'إنشاء الحسابات العامة غير متاح حالياً. راجع مدير النظام.',
            'error',
            'registerForm'
        );
    }

    $registrationLimit = securityRateLimitHit(
        'register:' . $clientIp,
        4,
        3600
    );

    if (!$registrationLimit['allowed']) {
        redirectWithMessage(
            'تم تجاوز عدد طلبات التسجيل المسموح بها. حاول لاحقاً.',
            'error',
            'registerForm'
        );
    }

    $fullName = trim((string)($_POST['full_name'] ?? ''));
    $username = securityNormalizeUsername((string)($_POST['username'] ?? ''));
    $email = mb_strtolower(trim((string)($_POST['email'] ?? '')), 'UTF-8');
    $password = (string)($_POST['password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');

    // IMPORTANT: never accept role_id from the browser during self-registration.
    $roleId = PUBLIC_REGISTRATION_ROLE_ID;

    if (
        mb_strlen($fullName, 'UTF-8') < 2
        || mb_strlen($fullName, 'UTF-8') > 150
        || $username === ''
        || $email === ''
        || $password === ''
    ) {
        redirectWithMessage('يرجى تعبئة الحقول المطلوبة بشكل صحيح.', 'error', 'registerForm');
    }

    if (!preg_match('/^[\p{L}\p{N}._-]{3,100}$/u', $username)) {
        redirectWithMessage(
            'اسم المستخدم يجب أن يكون بين 3 و100 محرف ويحتوي على أحرف أو أرقام أو . _ - فقط.',
            'error',
            'registerForm'
        );
    }

    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirectWithMessage('البريد الإلكتروني غير صالح.', 'error', 'registerForm');
    }

    if (strlen($password) < 12 || strlen($password) > 4096) {
        redirectWithMessage('كلمة المرور يجب أن تكون 12 محرفاً على الأقل.', 'error', 'registerForm');
    }

    if (!hash_equals($password, $confirmPassword)) {
        redirectWithMessage('كلمتا المرور غير متطابقتين.', 'error', 'registerForm');
    }

    if ($roleId < 1) {
        error_log('Public registration enabled without a safe PUBLIC_REGISTRATION_ROLE_ID.');
        redirectWithMessage('التسجيل غير مهيأ بشكل صحيح. راجع مدير النظام.', 'error', 'registerForm');
    }

    $roleStmt = $pdo->prepare('SELECT id FROM roles WHERE id = ? LIMIT 1');
    $roleStmt->execute([$roleId]);

    if (!$roleStmt->fetch()) {
        error_log('Configured PUBLIC_REGISTRATION_ROLE_ID does not exist: ' . $roleId);
        redirectWithMessage('التسجيل غير مهيأ بشكل صحيح. راجع مدير النظام.', 'error', 'registerForm');
    }

    $check = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
    $check->execute([$username, $email]);

    if ($check->fetch()) {
        // A generic response prevents easy username/email enumeration.
        redirectWithMessage(
            'تعذر إنشاء الحساب بهذه البيانات. تحقق من البيانات أو تواصل مع الإدارة.',
            'error',
            'registerForm'
        );
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    if ($hash === false) {
        throw new RuntimeException('Password hashing failed.');
    }

    $stmt = $pdo->prepare(
        'INSERT INTO users (full_name, username, email, password_hash, role_id, is_active)
         VALUES (?, ?, ?, ?, ?, 0)'
    );

    try {
        $stmt->execute([$fullName, $username, $email, $hash, $roleId]);
    } catch (PDOException $e) {
        // Duplicate keys can still happen because of concurrent requests.
        if ((string)$e->getCode() === '23000') {
            redirectWithMessage(
                'تعذر إنشاء الحساب بهذه البيانات. تحقق من البيانات أو تواصل مع الإدارة.',
                'error',
                'registerForm'
            );
        }

        throw $e;
    }

    redirectWithMessage(
        'تم إرسال طلب إنشاء الحساب بنجاح. الحساب بانتظار موافقة مدير النظام.',
        'success',
        'loginForm'
    );
}

if ($action === 'login') {
    $username = securityNormalizeUsername((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '' || strlen($password) > 4096) {
        redirectWithMessage('اسم المستخدم أو كلمة المرور غير صحيحة.', 'error', 'loginForm');
    }

    $ipLimit = securityRateLimitHit('login-ip:' . $clientIp, 100, LOGIN_WINDOW_SECONDS);
    $loginKey = 'login:' . $clientIp . ':' . mb_strtolower($username, 'UTF-8');
    $userLimit = securityRateLimitHit($loginKey, LOGIN_MAX_ATTEMPTS, LOGIN_WINDOW_SECONDS);

    if (!$ipLimit['allowed'] || !$userLimit['allowed']) {
        redirectWithMessage(
            'تم تجاوز عدد محاولات الدخول المسموح بها. حاول بعد عدة دقائق.',
            'error',
            'loginForm'
        );
    }

    $stmt = $pdo->prepare(
        'SELECT
            u.id,
            u.full_name,
            u.username,
            u.email,
            u.password_hash,
            u.is_active,
            u.role_id,
            r.code AS role_code,
            r.name_ar AS role_name
         FROM users u
         INNER JOIN roles r ON r.id = u.role_id
         WHERE u.username = ?
         LIMIT 1'
    );

    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // A fixed dummy hash reduces timing differences for unknown usernames.
    $dummyHash = '$2y$12$L1KZ2fn494P21CHF65q67uOh4.WlhvanTFKpWCfrkpgm3HVKCMUd6';
    $hashToCheck = is_array($user) && isset($user['password_hash'])
        ? (string)$user['password_hash']
        : $dummyHash;

    $passwordOk = password_verify($password, $hashToCheck);

    if (!$user || !$passwordOk || !(bool)$user['is_active']) {
        usleep(random_int(120000, 260000));
        redirectWithMessage(
            'اسم المستخدم أو كلمة المرور غير صحيحة، أو الحساب غير متاح.',
            'error',
            'loginForm'
        );
    }

    securityRateLimitReset($loginKey);
    session_regenerate_id(true);
    unset($_SESSION['_csrf_token']);

    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'full_name' => (string)$user['full_name'],
        'username' => (string)$user['username'],
        'role_id' => (int)$user['role_id'],
        'role_code' => (string)$user['role_code'],
        'role_name' => (string)$user['role_name'],
    ];

    if (password_needs_rehash((string)$user['password_hash'], PASSWORD_DEFAULT)) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        if (is_string($newHash)) {
            $rehashStmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $rehashStmt->execute([$newHash, (int)$user['id']]);
        }
    }

    $update = $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?');
    $update->execute([(int)$user['id']]);

    header('Location: ' . DASHBOARD_URL, true, 303);
    exit;
}

redirectWithMessage('الطلب غير صالح.');
