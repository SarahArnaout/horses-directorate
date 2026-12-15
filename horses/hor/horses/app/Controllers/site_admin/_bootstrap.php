<?php
declare(strict_types=1);

require_once dirname(__DIR__,3) . '/includes/auth_check.php';
requireRole(['WEBSITE_ADMIN']);
require_once dirname(__DIR__,3) . '/db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function we(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function websiteAdminCsrf(): string
{
    return (string)($_SESSION['csrf_token'] ?? '');
}

function verifyWebsiteAdminCsrf(): void
{
    $token = (string)($_POST['csrf_token'] ?? '');
    if (!hash_equals(websiteAdminCsrf(), $token)) {
        throw new RuntimeException('انتهت صلاحية الجلسة، أعد المحاولة.');
    }
}

function validateSlug(string $slug): string
{
    $slug = strtolower(trim($slug));
    $slug = preg_replace('/\s+/', '-', $slug) ?? $slug;
    $slug = trim($slug, '-');
    if ($slug === '' || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
        throw new RuntimeException('الرابط المختصر يجب أن يكون بأحرف إنجليزية صغيرة وأرقام وشرطات فقط، مثال: horse-registration');
    }
    return $slug;
}

function autoSeoSlug(PDO $pdo, string $table, string $title, string $prefix, int $excludeId = 0): string
{
    if (!in_array($table, ['articles', 'services'], true)) {
        throw new RuntimeException('جدول المحتوى غير صالح.');
    }

    // تحويل تقريبي ثابت للعربية إلى أحرف لاتينية مناسبة للرابط.
    $map = [
        'ا'=>'a','أ'=>'a','إ'=>'a','آ'=>'a','ء'=>'','ؤ'=>'w','ئ'=>'y','ى'=>'a','ة'=>'h',
        'ب'=>'b','ت'=>'t','ث'=>'th','ج'=>'j','ح'=>'h','خ'=>'kh','د'=>'d','ذ'=>'th','ر'=>'r','ز'=>'z',
        'س'=>'s','ش'=>'sh','ص'=>'s','ض'=>'d','ط'=>'t','ظ'=>'z','ع'=>'a','غ'=>'gh','ف'=>'f','ق'=>'q',
        'ك'=>'k','ل'=>'l','م'=>'m','ن'=>'n','ه'=>'h','و'=>'w','ي'=>'y','پ'=>'p','چ'=>'ch','گ'=>'g',
    ];

    $slug = mb_strtolower(trim($title), 'UTF-8');
    $slug = strtr($slug, $map);
    $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug) ?? '';
    $slug = trim(strtolower($slug), '-');
    $slug = preg_replace('/-+/', '-', $slug) ?? $slug;

    // إذا كان العنوان لا ينتج رابطاً واضحاً، نستخدم رابطاً ثابتاً وقصيراً تلقائياً.
    if ($slug === '' || strlen($slug) < 3) {
        $slug = $prefix;
    }

    $slug = substr($slug, 0, 150);
    $slug = rtrim($slug, '-');
    $base = $slug;
    $candidate = $base;
    $counter = 2;

    while (true) {
        $sql = "SELECT id FROM {$table} WHERE slug = ?" . ($excludeId > 0 ? ' AND id <> ?' : '') . ' LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($excludeId > 0 ? [$candidate, $excludeId] : [$candidate]);
        if (!$stmt->fetchColumn()) {
            return $candidate;
        }
        $candidate = $base . '-' . $counter++;
    }
}

function automaticSeoDescription(?string $preferred, string $content, int $limit = 155): string
{
    $text = trim((string)$preferred);
    if ($text === '') {
        $text = trim(preg_replace('/\\s+/u', ' ', strip_tags($content)) ?? '');
    }
    if (mb_strlen($text, 'UTF-8') > $limit) {
        $text = rtrim(mb_substr($text, 0, $limit - 1, 'UTF-8')) . '…';
    }
    return $text;
}

function uploadWebsiteImage(string $field, string $folder): ?string
{
    if (empty($_FILES[$field]) || (int)$_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$field];
    if ((int)$file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('تعذر رفع الصورة.');
    }
    if ((int)$file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('حجم الصورة يجب ألا يتجاوز 5MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string)$finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime]) || !\Horses\Services\DocumentService::validImage($file,$allowed[$mime])) {
        throw new RuntimeException('صيغة الصورة غير مدعومة. استخدم JPG أو PNG أو WEBP.');
    }

    // Public-site uploads are a sibling of /horses in the original deployment.
    $root = dirname(__DIR__,4);
    $relativeDir = 'uploads/' . trim($folder, '/');
    $targetDir = $root . '/' . $relativeDir;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
        throw new RuntimeException('تعذر إنشاء مجلد الصور.');
    }

    $filename = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $targetDir . '/' . $filename)) {
        throw new RuntimeException('تعذر حفظ الصورة المرفوعة.');
    }

    return $relativeDir . '/' . $filename;
}

function renderWebsiteAdminHead(string $title): void
{
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="/photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="/photo/logo.jpeg">
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= we($title) ?> | إدارة الموقع</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/site_admin/css/site_admin.css">
    <script src="<?= BASE_URL ?>/site_admin/js/site_admin.js" defer></script>
</head>
<body>
<?php
}

function renderWebsiteAdminFooter(): void
{
    echo '</body></html>';
}
