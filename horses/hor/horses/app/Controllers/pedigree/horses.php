<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/pedigree') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'PEDIGREE_DEPARTMENT']);
require (dirname(__DIR__,3) . '/pedigree') . '/../db.php';

$activePage = 'pedigree-horses';

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function saveHorseImageUpload(array $file, int $horseId): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('فشل رفع إحدى صور الخيل.');
    }
    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new RuntimeException('حجم كل صورة يجب ألا يتجاوز 5MB.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $exts = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($exts[$mime]) || !\Horses\Services\DocumentService::validImage($file, $exts[$mime])) {
        throw new RuntimeException('الصور المسموحة: JPG أو PNG أو WEBP فقط.');
    }
    $dir = (dirname(__DIR__,3) . '/pedigree') . '/../uploads/horses';
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException('تعذر إنشاء مجلد صور الخيل.');
    }
    $name = 'horse_' . $horseId . '_' . bin2hex(random_bytes(8)) . '.' . $exts[$mime];
    $full = $dir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $full)) {
        throw new RuntimeException('تعذر حفظ صورة الخيل على السيرفر.');
    }
    return 'uploads/horses/' . $name;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$message = $_SESSION['pedigree_message'] ?? null;
$messageType = $_SESSION['pedigree_message_type'] ?? 'success';
unset($_SESSION['pedigree_message'], $_SESSION['pedigree_message_type']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_horse') {
    try {
        if (!hash_equals($_SESSION['csrf_token'] ?? '', (string)($_POST['csrf_token'] ?? ''))) {
            throw new RuntimeException('انتهت صلاحية الجلسة. أعد تحميل الصفحة.');
        }

        $horseId = (int)($_POST['horse_id'] ?? 0);
        $arabicName = trim((string)($_POST['arabic_name'] ?? ''));
        $englishName = trim((string)($_POST['english_name'] ?? ''));
        $breederId = (int)($_POST['breeder_id'] ?? 0);
        $halterId = (int)($_POST['halter_id'] ?? 0);
        $gender = trim((string)($_POST['gender'] ?? ''));
        $color = trim((string)($_POST['color'] ?? ''));
        $birthDate = trim((string)($_POST['birth_date'] ?? ''));

        if ($horseId < 1 || $arabicName === '' || $englishName === '' || $color === '' || $birthDate === '') {
            throw new RuntimeException('يرجى تعبئة جميع الحقول المطلوبة.');
        }

        if (!in_array($gender, ['M', 'F'], true)) {
            throw new RuntimeException('الجنس غير صحيح.');
        }

        $oldStmt = $pdo->prepare("
            SELECT id, arabic_name, english_name, breeder_id, halter_id, gender, color, birth_date
            FROM horses
            WHERE id = ?
            LIMIT 1
        ");
        $oldStmt->execute([$horseId]);
        $old = $oldStmt->fetch();

        if (!$old) {
            throw new RuntimeException('الخيل غير موجود.');
        }

        $pdo->beginTransaction();
        \Horses\Services\PedigreeIntegrity::guardProfile($pdo,$horseId,['gender'=>$gender,'birth_date'=>$birthDate]);

        $stmt = $pdo->prepare("
            UPDATE horses
            SET arabic_name = ?,
                english_name = ?,
                breeder_id = ?,
                halter_id = ?,
                gender = ?,
                color = ?,
                birth_date = ?,
                updated_by = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $arabicName,
            $englishName,
            $breederId > 0 ? $breederId : null,
            $halterId > 0 ? $halterId : null,
            $gender,
            $color,
            $birthDate,
            $currentUser['id'] ?? null,
            $horseId
        ]);

        // رفع صورتين للخيل (اختياري). إذا لم يرفع المستخدم صورة تبقى الصور القديمة كما هي.
        foreach (['horse_image_1', 'horse_image_2'] as $imageField) {
            if (!empty($_FILES[$imageField]) && ($_FILES[$imageField]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $imageUrl = saveHorseImageUpload($_FILES[$imageField], $horseId);
                if ($imageUrl !== null) {
                    $imgStmt = $pdo->prepare("
                        INSERT INTO horse_images (horse_id, image_url, status, created_by)
                        VALUES (?, ?, 1, ?)
                    ");
                    $imgStmt->execute([$horseId, $imageUrl, $currentUser['id'] ?? null]);
                }
            }
        }

        $newValues = [
            'arabic_name' => $arabicName,
            'english_name' => $englishName,
            'breeder_id' => $breederId > 0 ? $breederId : null,
            'halter_id' => $halterId > 0 ? $halterId : null,
            'gender' => $gender,
            'color' => $color,
            'birth_date' => $birthDate
        ];

        $audit = $pdo->prepare("
            INSERT INTO audit_logs
            (user_id, action, entity_type, entity_id, horse_id, old_values, new_values, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $audit->execute([
            $currentUser['id'] ?? null,
            'UPDATE_PEDIGREE_HORSE',
            'HORSE',
            $horseId,
            $horseId,
            json_encode($old, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            json_encode($newValues, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500)
        ]);

        $pdo->commit();

        $_SESSION['pedigree_message'] = 'تم تعديل معلومات الخيل بنجاح.';
        $_SESSION['pedigree_message_type'] = 'success';

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;

    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['pedigree_message'] = ($ex instanceof PDOException ? 'تعذر إتمام العملية.' : $ex->getMessage());
        $_SESSION['pedigree_message_type'] = 'error';

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}


$where = [];
$params = [];

require_once (dirname(__DIR__,3) . '/pedigree') . '/../includes/components/horse-search/search.php';
$horseSearchMode = 'pedigree';
horseSearchApply($horseSearchMode, $where, $params);

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));

$count = $pdo->prepare("
    SELECT COUNT(*)
    FROM horses h
    LEFT JOIN breeders b ON b.id = h.breeder_id
    LEFT JOIN halters ha ON ha.id = h.halter_id
    $whereSql
");
$count->execute($params);
$total = (int)$count->fetchColumn();

$totalPages = max(1, (int)ceil($total / $perPage));
if ($page > $totalPages) $page = $totalPages;
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("
    SELECT
        h.id,
        h.arabic_name,
        h.english_name,
        h.breeder_id,
        h.halter_id,
        h.gender,
        h.color,
        h.birth_date,
        h.tattoo_number,
        b.arabic_name AS breeder_name,
        ha.arabic_name AS halter_name
    FROM horses h
    LEFT JOIN breeders b ON b.id = h.breeder_id
    LEFT JOIN halters ha ON ha.id = h.halter_id
    $whereSql
    ORDER BY h.id DESC
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$horses = $stmt->fetchAll();

$breeders = $pdo->query("SELECT id, arabic_name FROM breeders ORDER BY arabic_name")->fetchAll();
$halters = $pdo->query("SELECT id, arabic_name FROM halters ORDER BY arabic_name")->fetchAll();

function pageUrl(int $targetPage): string {
    $q = $_GET;
    $q['page'] = $targetPage;
    return BASE_URL . '/pedigree/horses.php?' . http_build_query($q);
}

require dirname(__DIR__,2) . '/Views/pedigree/horses.php';
