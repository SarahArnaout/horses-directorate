<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/bootstrap.php';
\Horses\Core\Session::start();
$authService = new \Horses\Services\AuthService(new \Horses\Models\User(\Horses\Core\Database::connection()));
if ($authService->current() === null) {
    \Horses\Core\Session::destroy();
    if (strpos($_SERVER['SCRIPT_NAME'] ?? '', BASE_URL . '/api/') === 0) {
        http_response_code(401);header('Content-Type: application/json; charset=UTF-8');echo json_encode(['error'=>'UNAUTHENTICATED']);exit;
    }
    header('Location: ' . BASE_URL . '/index.php', true, 303);exit;
}
if (!empty($_SESSION['must_change_password']) && basename((string)($_SERVER['SCRIPT_FILENAME']??''))!=='change_password.php') {
    header('Location: '.BASE_URL.'/change_password.php',true,303);exit;
}
$currentUser = [
    'id' => (int)($_SESSION['user']['id'] ?? 0),
    'full_name' => (string)($_SESSION['user']['full_name'] ?? ''),
    'username' => (string)($_SESSION['user']['username'] ?? ''),
    'role_code' => (string)($_SESSION['user']['role_code'] ?? ''),
    'role_name_ar' => (string)($_SESSION['user']['role_name'] ?? ''),
];

$sidebarMap = [
    'ADMIN'                    => __DIR__ . '/sidebars/sidebar_admin.php',
    'SAMPLES_DEPARTMENT'       => __DIR__ . '/sidebars/sidebar_samples.php',
    'REGISTRATION_DEPARTMENT'  => __DIR__ . '/sidebars/sidebar_registration.php',
    'IMPORT_EXPORT_DEPARTMENT' => __DIR__ . '/sidebars/sidebar_import_export.php',
    'EVENTS_DEPARTMENT'        => __DIR__ . '/sidebars/sidebar_events.php',
    'PEDIGREE_DEPARTMENT'      => __DIR__ . '/sidebars/sidebar_pedigree.php',
    'WEBSITE_ADMIN'           => __DIR__ . '/sidebars/sidebar_website_admin.php',
    ];

if (!isset($sidebarMap[$currentUser['role_code']])) {
    \Horses\Core\Session::destroy();
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$sidebarFile = $sidebarMap[$currentUser['role_code']];

function requireRole(array $roles): void
{
    $roleCode = (string)($_SESSION['user']['role_code'] ?? '');

    if (!in_array($roleCode, $roles, true)) {
        http_response_code(403);
        echo '<!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>غير مصرح</title>
        </head>
        <body style="font-family:Tahoma;
                background:#dcdadd;display:grid;
                place-items:center;
                min-height:100vh;
                margin:0;
                color:#382e2f">
        <div style="background:white;padding:35px;border-radius:18px;text-align:center;max-width:480px">
        <h2>غير مصرح لك بالدخول</h2>
        <p>هذه الصفحة غير متاحة لصلاحيتك الحالية.</p>
        <a href="' . BASE_URL . '/dashboard.php" 
        style="display:inline-block;background:#382e2f;color:white;padding:10px 18px;border-radius:10px;text-decoration:none">العودة للوحة التحكم
        </a>
        </div>
        </body>
        </html>';
        exit;
    }
}
