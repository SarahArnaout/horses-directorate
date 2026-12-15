<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/parties') . '/../includes/auth_check.php';
requireRole(['ADMIN','IMPORT_EXPORT_DEPARTMENT']);
require (dirname(__DIR__,3) . '/parties') . '/../db.php';

$activePage = 'parties';

function e(?string $v): string {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = $_SESSION['ie_party_message'] ?? null;
$messageType = $_SESSION['ie_party_message_type'] ?? 'success';
unset($_SESSION['ie_party_message'], $_SESSION['ie_party_message_type']);

/* ================= ADD / UPDATE ================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (
            empty($_SESSION['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))
        ) {
            throw new RuntimeException('انتهت صلاحية الجلسة. أعد تحميل الصفحة.');
        }

        $action = (string)($_POST['action'] ?? '');
        if (!in_array($action, ['add_party','update_party'], true)) {
            throw new RuntimeException('الطلب غير صالح.');
        }

        $partyId = (int)($_POST['party_id'] ?? 0);
        $partyType = (string)($_POST['party_type'] ?? '');
        $arabicName = trim((string)($_POST['arabic_name'] ?? ''));
        $englishName = trim((string)($_POST['english_name'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $address = trim((string)($_POST['address'] ?? ''));

        if (!in_array($partyType, ['IMPORTER','EXPORTER'], true)) {
            throw new RuntimeException('يجب اختيار مستورد أو مصدر.');
        }

        if ($arabicName === '') {
            throw new RuntimeException('الاسم العربي مطلوب.');
        }

        if ($action === 'update_party' && $partyId <= 0) {
            throw new RuntimeException('بيانات السجل غير صحيحة.');
        }

        $pdo->beginTransaction();
        $currentImage = null;
        $old = null;

        if ($action === 'update_party') {
            $oldStmt = $pdo->prepare("
                SELECT *
                FROM import_export_parties
                WHERE id = ?
                LIMIT 1 FOR UPDATE
            ");
            $oldStmt->execute([$partyId]);
            $old = $oldStmt->fetch();

            if (!$old) {
                throw new RuntimeException('السجل غير موجود.');
            }

            if ($old['party_type'] !== $partyType) {
                $used=$pdo->prepare('SELECT id FROM import_export_operations WHERE party_id=? LIMIT 1');$used->execute([$partyId]);
                if($used->fetchColumn())throw new RuntimeException('لا يمكن تغيير نوع طرف مرتبط بعملية مسجلة.');
            }
            $currentImage = $old['identity_image'];
        }

        $newImagePath = null;
        $newImageAbsolute = null;

        if (
            isset($_FILES['identity_image'])
            && ($_FILES['identity_image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES['identity_image'];

            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                throw new RuntimeException('حدث خطأ أثناء رفع صورة الهوية.');
            }

            if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
                throw new RuntimeException('حجم صورة الهوية يجب ألا يتجاوز 5MB.');
            }

            $ext = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png','webp'], true) || !\Horses\Services\DocumentService::validImage($file,$ext)) {
                throw new RuntimeException('صيغة الصورة غير مسموحة.');
            }

            if ($ext === 'jpeg') {
                $ext = 'jpg';
            }

            $uploadDir = (dirname(__DIR__,3) . '/parties') . '/../uploads/import_export_parties/';

            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                throw new RuntimeException('تعذر إنشاء مجلد الصور.');
            }

            $fileName =
                'party_'
                . date('YmdHis')
                . '_'
                . bin2hex(random_bytes(5))
                . '.'
                . $ext;

            $newImageAbsolute = $uploadDir . $fileName;

            if (!move_uploaded_file($file['tmp_name'], $newImageAbsolute)) {
                throw new RuntimeException('تعذر حفظ صورة الهوية.');
            }

            $newImagePath = 'uploads/import_export_parties/' . $fileName;
            $currentImage = $newImagePath;
        }

        try {
            if ($action === 'add_party') {
                $stmt = $pdo->prepare("
                    INSERT INTO import_export_parties
                    (party_type, arabic_name, english_name, phone, address, identity_image)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $partyType,
                    $arabicName,
                    $englishName !== '' ? $englishName : null,
                    $phone !== '' ? $phone : null,
                    $address !== '' ? $address : null,
                    $currentImage
                ]);

                $partyId=(int)$pdo->lastInsertId();
                $_SESSION['ie_party_message'] = 'تمت إضافة السجل بنجاح.';
            } else {
                $stmt = $pdo->prepare("
                    UPDATE import_export_parties
                    SET
                        party_type = ?,
                        arabic_name = ?,
                        english_name = ?,
                        phone = ?,
                        address = ?,
                        identity_image = ?
                    WHERE id = ?
                    LIMIT 1
                ");

                $stmt->execute([
                    $partyType,
                    $arabicName,
                    $englishName !== '' ? $englishName : null,
                    $phone !== '' ? $phone : null,
                    $address !== '' ? $address : null,
                    $currentImage,
                    $partyId
                ]);

                $_SESSION['ie_party_message'] = 'تم تعديل البيانات بنجاح.';
            }

            $audit=$pdo->prepare("INSERT INTO audit_logs(user_id,action,entity_type,entity_id,old_values,new_values,ip_address,user_agent) VALUES(?,?,'IMPORT_EXPORT_PARTY',?,?,?,?,?)");
            $audit->execute([$currentUser['id'],$action==='add_party'?'CREATE_IMPORT_EXPORT_PARTY':'UPDATE_IMPORT_EXPORT_PARTY',$partyId,$old?json_encode(['party_type'=>$old['party_type'],'arabic_name'=>$old['arabic_name'],'identity_image'=>$old['identity_image']],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR):null,json_encode(['party_type'=>$partyType,'arabic_name'=>$arabicName,'identity_image'=>$currentImage],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),$_SERVER['REMOTE_ADDR']??null,substr((string)($_SERVER['HTTP_USER_AGENT']??''),0,500)]);
            $pdo->commit();
            $_SESSION['ie_party_message_type'] = 'success';

        } catch (Throwable $dbError) {
            if ($newImageAbsolute && is_file($newImageAbsolute)) {
                @unlink($newImageAbsolute);
            }
            throw $dbError;
        }

        header('Location: ' . BASE_URL . '/parties/parties.php');
        exit;

    } catch (Throwable $ex) {
        if($pdo->inTransaction())$pdo->rollBack();
        $_SESSION['ie_party_message'] = \Horses\Services\OperationalRules::publicError($ex);
        $_SESSION['ie_party_message_type'] = 'error';
        header('Location: ' . BASE_URL . '/parties/parties.php');
        exit;
    }
}

/* ================= FILTERS + PAGINATION ================= */

$type = trim((string)($_GET['type'] ?? ''));
$search = trim((string)($_GET['search'] ?? ''));

$where = [];
$params = [];

if (in_array($type, ['IMPORTER','EXPORTER'], true)) {
    $where[] = 'p.party_type = ?';
    $params[] = $type;
}

if ($search !== '') {
    $where[] = '(
        p.arabic_name LIKE ?
        OR p.english_name LIKE ?
        OR p.phone LIKE ?
        OR p.address LIKE ?
    )';

    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like, $like);
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));

$countStmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM import_export_parties p
    $whereSql
");
$countStmt->execute($params);

$totalFiltered = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalFiltered / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("
    SELECT p.*
    FROM import_export_parties p
    $whereSql
    ORDER BY p.id DESC
    LIMIT $perPage
    OFFSET $offset
");
$stmt->execute($params);
$rows = $stmt->fetchAll();

function pageUrl(int $page): string {
    $query = $_GET;
    $query['page'] = $page;
    return BASE_URL . '/parties/parties.php?' . http_build_query($query);
}

$fromRow = $totalFiltered > 0 ? $offset + 1 : 0;
$toRow = min($offset + $perPage, $totalFiltered);
require dirname(__DIR__,2) . '/Views/parties/parties.php';
