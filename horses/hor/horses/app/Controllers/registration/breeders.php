<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/registration') . '/../includes/auth_check.php';

requireRole([
    'ADMIN',
    'REGISTRATION_DEPARTMENT'
]);

require (dirname(__DIR__,3) . '/registration') . '/../db.php';
\Horses\Core\Session::token();
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && !\Horses\Core\Session::validToken($_POST['csrf_token'] ?? null)) {http_response_code(403); exit('انتهت صلاحية النموذج. أعد تحميل الصفحة.');}

$activePage = 'breeders';

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

function safeLength(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    return strlen($value);
}

/* =========================================================
   FLASH
========================================================= */

$successMessage =
    $_SESSION['breeder_success']
    ?? '';

unset(
    $_SESSION['breeder_success']
);

/* =========================================================
   ADD / EDIT ERRORS
========================================================= */

$errors = [];
$editErrors = [];

/* =========================================================
   ADD BREEDER
========================================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'add_breeder'
) {

    $arabicName =
        trim((string)($_POST['arabic_name'] ?? ''));

    $englishName =
        trim((string)($_POST['english_name'] ?? ''));

    $identityNumber =
        trim((string)($_POST['identity_number'] ?? ''));

    $phone =
        trim((string)($_POST['phone'] ?? ''));

    $address =
        trim((string)($_POST['address'] ?? ''));

    if ($arabicName === '') {
        $errors[] =
            'الاسم العربي مطلوب.';
    }

    if (safeLength($arabicName) > 150) {
        $errors[] =
            'الاسم العربي طويل جداً.';
    }

    if (safeLength($englishName) > 150) {
        $errors[] =
            'الاسم الإنكليزي طويل جداً.';
    }

    if (safeLength($identityNumber) > 50) {
        $errors[] = 'رقم الهوية طويل جداً.';
    }

    if (safeLength($phone) > 40) {
        $errors[] =
            'رقم الهاتف طويل جداً.';
    }

    if (safeLength($address) > 500) {
        $errors[] =
            'العنوان طويل جداً.';
    }

    if (!$errors) {
        try {
            $conditions = ['arabic_name = ?'];
            $checkParams = [$arabicName];
            if ($englishName !== '') { $conditions[] = 'english_name = ?'; $checkParams[] = $englishName; }
            if ($identityNumber !== '') { $conditions[] = 'identity_number = ?'; $checkParams[] = $identityNumber; }
            $check = $pdo->prepare('SELECT id FROM breeders WHERE (' . implode(' OR ', $conditions) . ') LIMIT 1');
            $check->execute($checkParams);
            if ($check->fetch()) { $errors[] = 'يوجد مولد بنفس الاسم أو رقم الهوية.'; }
        } catch (Throwable $e) {
            $errors[] = 'حدث خطأ أثناء فحص بيانات المولد: ' . ($e instanceof PDOException ? 'تعذر إتمام العملية.' : $e->getMessage());
        }
    }

    $identityImage = null;
    $destination = null;

    if (
        !$errors
        && isset($_FILES['identity_image'])
        && ($_FILES['identity_image']['error'] ?? UPLOAD_ERR_NO_FILE)
            !== UPLOAD_ERR_NO_FILE
    ) {

        $file =
            $_FILES['identity_image'];

        if (
            ($file['error'] ?? UPLOAD_ERR_NO_FILE)
            !== UPLOAD_ERR_OK
        ) {

            $errors[] =
                'حدث خطأ أثناء رفع صورة الهوية.';

        } elseif (
            ($file['size'] ?? 0)
            > 5 * 1024 * 1024
        ) {

            $errors[] =
                'حجم صورة الهوية يجب ألا يتجاوز 5MB.';

        } else {

            $originalName =
                (string)($file['name'] ?? '');

            $extension =
                strtolower(
                    pathinfo(
                        $originalName,
                        PATHINFO_EXTENSION
                    )
                );

            $allowedExtensions = [
                'jpg',
                'jpeg',
                'png',
                'webp'
            ];

            if (
                !in_array(
                    $extension,
                    $allowedExtensions,
                    true
                ) || !\Horses\Services\DocumentService::validImage($file, $extension)
            ) {

                $errors[] =
                    'صيغة صورة الهوية غير مسموحة. استخدم JPG أو PNG أو WEBP.';

            } else {

                $uploadDir =
                    (dirname(__DIR__,3) . '/registration')
                    . '/../uploads/breeders/';

                if (!is_dir($uploadDir)) {

                    if (
                        !mkdir(
                            $uploadDir,
                            0755,
                            true
                        )
                        && !is_dir($uploadDir)
                    ) {
                        $errors[] =
                            'تعذر إنشاء مجلد صور المولدين.';
                    }
                }

                if (!$errors) {

                    $finalExtension =
                        $extension === 'jpeg'
                            ? 'jpg'
                            : $extension;

                    $fileName =
                        'breeder_'
                        . date('YmdHis')
                        . '_'
                        . bin2hex(random_bytes(8))
                        . '.'
                        . $finalExtension;

                    $destination =
                        $uploadDir
                        . $fileName;

                    if (
                        !move_uploaded_file(
                            $file['tmp_name'],
                            $destination
                        )
                    ) {

                        $errors[] =
                            'تعذر حفظ صورة الهوية.';

                    } else {

                        $identityImage =
                            'uploads/breeders/'
                            . $fileName;
                    }
                }
            }
        }
    }

    if (!$errors) {

        try {

            $pdo->beginTransaction();

            /* إضافة المولد */
            $stmt = $pdo->prepare("
                INSERT INTO breeders
                (
                    arabic_name,
                    english_name,
                    identity_number,
                    phone,
                    address,
                    identity_image
                )
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $arabicName,
                $englishName !== ''
                    ? $englishName
                    : null,
                $identityNumber !== ''
                    ? $identityNumber
                    : null,
                $phone !== ''
                    ? $phone
                    : null,
                $address !== ''
                    ? $address
                    : null,
                $identityImage
            ]);

            $breederId = (int)$pdo->lastInsertId();

            /*
             * عند إضافة مولد جديد نضيفه تلقائياً إلى المالكين
             * إذا لم يكن موجوداً مسبقاً.
             * لا ننسخ صورة الهوية لأن لكل قائمة مسار رفع مستقل.
             */
            $counterpartConditions = ['arabic_name = ?'];
            $counterpartParams = [$arabicName];
            if ($englishName !== '') { $counterpartConditions[] = 'english_name = ?'; $counterpartParams[] = $englishName; }
            if ($identityNumber !== '') { $counterpartConditions[] = 'identity_number = ?'; $counterpartParams[] = $identityNumber; }
            $counterpartCheck = $pdo->prepare('SELECT id FROM owners WHERE (' . implode(' OR ', $counterpartConditions) . ') LIMIT 1');
            $counterpartCheck->execute($counterpartParams);

            if (!$counterpartCheck->fetch()) {
                $addOwner = $pdo->prepare("
                    INSERT INTO owners
                    (
                        arabic_name,
                        english_name,
                        identity_number,
                        phone,
                        address,
                        identity_image
                    )
                    VALUES (?, ?, ?, ?, ?, NULL)
                ");

                $addOwner->execute([
                    $arabicName,
                    $englishName !== '' ? $englishName : null,
                    $identityNumber !== '' ? $identityNumber : null,
                    $phone !== '' ? $phone : null,
                    $address !== '' ? $address : null
                ]);
            }

            $audit=$pdo->prepare("INSERT INTO audit_logs(user_id,action,entity_type,entity_id,new_values,ip_address,user_agent) VALUES(?,'CREATE_BREEDER','BREEDER',?,?,?,?)");
            $audit->execute([$currentUser['id'],$breederId,json_encode(['arabic_name'=>$arabicName,'english_name'=>$englishName,'identity_number'=>$identityNumber],JSON_UNESCAPED_UNICODE),$_SERVER['REMOTE_ADDR']??null,substr((string)($_SERVER['HTTP_USER_AGENT']??''),0,500)]);

            $pdo->commit();

            $_SESSION['breeder_success'] =
                'تمت إضافة المولد الجديد بنجاح، وتمت إضافته تلقائياً ضمن المالكين.';

            header(
                'Location: '
                . BASE_URL
                . '/registration/breeders.php'
            );

            exit;

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if (
                $destination
                && is_file($destination)
            ) {
                @unlink($destination);
            }

            $errors[] =
                'تعذر إضافة المولد: '
                . ($e instanceof PDOException ? 'تعذر إتمام العملية.' : $e->getMessage());
        }
    }
}

/* =========================================================
   UPDATE BREEDER
========================================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'update_breeder'
) {

    $breederId =
        (int)($_POST['breeder_id'] ?? 0);

    $arabicName =
        trim((string)($_POST['arabic_name'] ?? ''));

    $englishName =
        trim((string)($_POST['english_name'] ?? ''));

    $identityNumber =
        trim((string)($_POST['identity_number'] ?? ''));

    $phone =
        trim((string)($_POST['phone'] ?? ''));

    $address =
        trim((string)($_POST['address'] ?? ''));

    if ($breederId <= 0) {
        $editErrors[] =
            'بيانات المولد غير صحيحة.';
    }

    if ($arabicName === '') {
        $editErrors[] =
            'الاسم العربي مطلوب.';
    }

    if (safeLength($arabicName) > 150) {
        $editErrors[] =
            'الاسم العربي طويل جداً.';
    }

    if (safeLength($englishName) > 150) {
        $editErrors[] =
            'الاسم الإنكليزي طويل جداً.';
    }

    if (safeLength($identityNumber) > 50) {
        $editErrors[] = 'رقم الهوية طويل جداً.';
    }

    if (safeLength($phone) > 40) {
        $editErrors[] =
            'رقم الهاتف طويل جداً.';
    }

    if (safeLength($address) > 500) {
        $editErrors[] =
            'العنوان طويل جداً.';
    }

    $oldBreeder = null;

    if (!$editErrors) {

        try {

            $oldStmt = $pdo->prepare("
                SELECT
                    id,
                    arabic_name,
                    english_name,
                    identity_number,
                    phone,
                    address,
                    identity_image
                FROM breeders
                WHERE id = ?
                LIMIT 1
            ");

            $oldStmt->execute([
                $breederId
            ]);

            $oldBreeder =
                $oldStmt->fetch();

            if (!$oldBreeder) {
                $editErrors[] =
                    'المولد غير موجود.';
            }

        } catch (Throwable $e) {

            $editErrors[] =
                'حدث خطأ أثناء جلب بيانات المولد: '
                . ($e instanceof PDOException ? 'تعذر إتمام العملية.' : $e->getMessage());
        }
    }

    if (!$editErrors) {
        try {
            $conditions = ['arabic_name = ?'];
            $checkParams = [$breederId, $arabicName];
            if ($englishName !== '') { $conditions[] = 'english_name = ?'; $checkParams[] = $englishName; }
            if ($identityNumber !== '') { $conditions[] = 'identity_number = ?'; $checkParams[] = $identityNumber; }
            $check = $pdo->prepare('SELECT id FROM breeders WHERE id <> ? AND (' . implode(' OR ', $conditions) . ') LIMIT 1');
            $check->execute($checkParams);
            if ($check->fetch()) { $editErrors[] = 'يوجد مولد آخر بنفس الاسم أو رقم الهوية.'; }
        } catch (Throwable $e) {
            $editErrors[] = 'حدث خطأ أثناء فحص بيانات المولد: ' . ($e instanceof PDOException ? 'تعذر إتمام العملية.' : $e->getMessage());
        }
    }

    $identityImage =
        $oldBreeder['identity_image']
        ?? null;

    $newDestination =
        null;

    $oldAbsolutePath =
        null;

    if (
        !$editErrors
        && isset($_FILES['identity_image'])
        && ($_FILES['identity_image']['error'] ?? UPLOAD_ERR_NO_FILE)
            !== UPLOAD_ERR_NO_FILE
    ) {

        $file =
            $_FILES['identity_image'];

        if (
            ($file['error'] ?? UPLOAD_ERR_NO_FILE)
            !== UPLOAD_ERR_OK
        ) {

            $editErrors[] =
                'حدث خطأ أثناء رفع صورة الهوية الجديدة.';

        } elseif (
            ($file['size'] ?? 0)
            > 5 * 1024 * 1024
        ) {

            $editErrors[] =
                'حجم صورة الهوية يجب ألا يتجاوز 5MB.';

        } else {

            $originalName =
                (string)($file['name'] ?? '');

            $extension =
                strtolower(
                    pathinfo(
                        $originalName,
                        PATHINFO_EXTENSION
                    )
                );

            $allowedExtensions = [
                'jpg',
                'jpeg',
                'png',
                'webp'
            ];

            if (
                !in_array(
                    $extension,
                    $allowedExtensions,
                    true
                ) || !\Horses\Services\DocumentService::validImage($file, $extension)
            ) {

                $editErrors[] =
                    'صيغة صورة الهوية غير مسموحة. استخدم JPG أو PNG أو WEBP.';

            } else {

                $uploadDir =
                    (dirname(__DIR__,3) . '/registration')
                    . '/../uploads/breeders/';

                if (!is_dir($uploadDir)) {

                    if (
                        !mkdir(
                            $uploadDir,
                            0755,
                            true
                        )
                        && !is_dir($uploadDir)
                    ) {
                        $editErrors[] =
                            'تعذر إنشاء مجلد صور المولدين.';
                    }
                }

                if (!$editErrors) {

                    $finalExtension =
                        $extension === 'jpeg'
                            ? 'jpg'
                            : $extension;

                    $fileName =
                        'breeder_'
                        . $breederId
                        . '_'
                        . date('YmdHis')
                        . '_'
                        . bin2hex(random_bytes(6))
                        . '.'
                        . $finalExtension;

                    $newDestination =
                        $uploadDir
                        . $fileName;

                    if (
                        !move_uploaded_file(
                            $file['tmp_name'],
                            $newDestination
                        )
                    ) {

                        $editErrors[] =
                            'تعذر حفظ صورة الهوية الجديدة.';

                    } else {

                        $identityImage =
                            'uploads/breeders/'
                            . $fileName;

                        if (
                            !empty(
                                $oldBreeder['identity_image']
                            )
                        ) {

                            $oldAbsolutePath =
                                (dirname(__DIR__,3) . '/registration')
                                . '/../'
                                . $oldBreeder['identity_image'];
                        }
                    }
                }
            }
        }
    }

    if (!$editErrors) {

        try {

            $update = $pdo->prepare("
                UPDATE breeders
                SET
                    arabic_name = ?,
                    english_name = ?,
                    identity_number = ?,
                    phone = ?,
                    address = ?,
                    identity_image = ?
                WHERE id = ?
                LIMIT 1
            ");

            $update->execute([
                $arabicName,
                $englishName !== ''
                    ? $englishName
                    : null,
                $identityNumber !== ''
                    ? $identityNumber
                    : null,
                $phone !== ''
                    ? $phone
                    : null,
                $address !== ''
                    ? $address
                    : null,
                $identityImage,
                $breederId
            ]);

            if (
                $newDestination
                && $oldAbsolutePath
                && is_file($oldAbsolutePath)
                && $oldAbsolutePath !== $newDestination
            ) {
                /* Retain prior identity document for historical traceability. */
            }

            $_SESSION['breeder_success'] =
                'تم تعديل بيانات المولد بنجاح.';

            header(
                'Location: '
                . BASE_URL
                . '/registration/breeders.php'
            );

            exit;

        } catch (Throwable $e) {

            if (
                $newDestination
                && is_file($newDestination)
            ) {
                @unlink($newDestination);
            }

            $editErrors[] =
                'تعذر حفظ التعديلات: '
                . ($e instanceof PDOException ? 'تعذر إتمام العملية.' : $e->getMessage());
        }
    }
}

/* =========================================================
   SEARCH
========================================================= */

$search =
    trim((string)($_GET['search'] ?? ''));

/* =========================================================
   PAGINATION
========================================================= */

$perPage = 10;

$page = max(
    1,
    (int)($_GET['page'] ?? 1)
);

$where = '';
$params = [];

if ($search !== '') {

    $where = "
        WHERE b.arabic_name LIKE ?
           OR b.english_name LIKE ?
           OR b.identity_number LIKE ?
           OR b.phone LIKE ?
           OR b.address LIKE ?
    ";

    $like =
        '%' . $search . '%';

    $params = [
        $like,
        $like,
        $like,
        $like,
        $like
    ];
}

/* =========================================================
   BREEDERS + PAGINATION
========================================================= */

$countStmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM breeders b
    $where
");

$countStmt->execute($params);

$totalFiltered =
    (int)$countStmt->fetchColumn();


$totalPages = max(
    1,
    (int)ceil(
        $totalFiltered / $perPage
    )
);


if ($page > $totalPages) {
    $page = $totalPages;
}


$offset =
    ($page - 1) * $perPage;


$stmt = $pdo->prepare("
    SELECT
        b.*,
        (
            SELECT COUNT(*)
            FROM horses h
            WHERE h.breeder_id = b.id
        ) AS horses_count
    FROM breeders b
    $where
    ORDER BY b.id DESC
    LIMIT $perPage
    OFFSET $offset
");

$stmt->execute($params);

$breeders =
    $stmt->fetchAll();


function breederPageUrl(int $targetPage): string
{
    $query = $_GET;

    $query['page'] =
        $targetPage;

    return
        BASE_URL
        . '/registration/breeders.php?'
        . http_build_query($query);
}


$fromRow =
    $totalFiltered > 0
        ? $offset + 1
        : 0;


$toRow =
    min(
        $offset + $perPage,
        $totalFiltered
    );


/* =========================================================
   STATS
========================================================= */

$totalBreeders =
    (int)$pdo
        ->query("
            SELECT COUNT(*)
            FROM breeders
        ")
        ->fetchColumn();

$totalBreedersWithHorses =
    (int)$pdo
        ->query("
            SELECT COUNT(
                DISTINCT breeder_id
            )
            FROM horses
            WHERE breeder_id IS NOT NULL
        ")
        ->fetchColumn();

$totalBredHorses =
    (int)$pdo
        ->query("
            SELECT COUNT(*)
            FROM horses
            WHERE breeder_id IS NOT NULL
        ")
        ->fetchColumn();

require dirname(__DIR__,2) . '/Views/registration/breeders.php';
