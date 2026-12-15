<?php

declare(strict_types=1);

require (dirname(__DIR__,3) . '/registration') . '/../includes/auth_check.php';

requireRole([
    'ADMIN',
    'REGISTRATION_DEPARTMENT',
]);

require (dirname(__DIR__,3) . '/registration') . '/../db.php';
\Horses\Core\Session::token();
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && !\Horses\Core\Session::validToken($_POST['csrf_token'] ?? null)) {http_response_code(403); exit('انتهت صلاحية النموذج. أعد تحميل الصفحة.');}


/*
|--------------------------------------------------------------------------
| إعدادات الصفحة
|--------------------------------------------------------------------------
*/

$activePage = 'owners';


/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}


function slen(string $value): int
{
    return function_exists('mb_strlen')
        ? mb_strlen($value, 'UTF-8')
        : strlen($value);
}


/*
|--------------------------------------------------------------------------
| رفع صورة للمالك / الإسطبل
|--------------------------------------------------------------------------
*/

function uploadOwnerImage(
    array $file,
    string $prefix,
    array &$errors
): ?string {

    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($error !== UPLOAD_ERR_OK) {
        $errors[] = 'حدث خطأ أثناء رفع الصورة.';
        return null;
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        $errors[] = 'حجم كل صورة يجب ألا يتجاوز 5MB.';
        return null;
    }

    $extension = strtolower(
        pathinfo(
            (string) ($file['name'] ?? ''),
            PATHINFO_EXTENSION
        )
    );

    $allowedExtensions = [
        'jpg',
        'jpeg',
        'png',
        'webp',
    ];

    if (!in_array($extension, $allowedExtensions, true) || !\Horses\Services\DocumentService::validImage($file, $extension)) {

        $errors[] = 'صيغة الصورة غير مسموحة. استخدم JPG أو PNG أو WEBP.';

        return null;
    }

    if ($extension === 'jpeg') {
        $extension = 'jpg';
    }

    $directory = (dirname(__DIR__,3) . '/registration') . '/../uploads/owners/';

    if (
        !is_dir($directory)
        && !mkdir($directory, 0755, true)
        && !is_dir($directory)
    ) {
        $errors[] = 'تعذر إنشاء مجلد الصور.';
        return null;
    }

    $fileName =
        $prefix
        . '_'
        . date('YmdHis')
        . '_'
        . bin2hex(random_bytes(7))
        . '.'
        . $extension;

    if (
        !move_uploaded_file(
            (string) $file['tmp_name'],
            $directory . $fileName
        )
    ) {
        $errors[] = 'تعذر حفظ الصورة.';
        return null;
    }

    return 'uploads/owners/' . $fileName;
}


/*
|--------------------------------------------------------------------------
| استخراج ملف من input متعدد
|--------------------------------------------------------------------------
*/

function fileAt(string $field, int $index): array
{
    if (!isset($_FILES[$field]['name'][$index])) {

        return [
            'error' => UPLOAD_ERR_NO_FILE,
        ];
    }

    return [
        'name' => $_FILES[$field]['name'][$index],
        'type' => $_FILES[$field]['type'][$index] ?? '',
        'tmp_name' => $_FILES[$field]['tmp_name'][$index] ?? '',
        'error' => $_FILES[$field]['error'][$index] ?? UPLOAD_ERR_NO_FILE,
        'size' => $_FILES[$field]['size'][$index] ?? 0,
    ];
}


/*
|--------------------------------------------------------------------------
| التحقق من بيانات المالك
|--------------------------------------------------------------------------
*/

function validateOwner(
    string $arabicName,
    string $englishName,
    string $identityNumber,
    string $phone,
    string $address,
    bool $foreign
): array {

    $errors = [];

    if ($arabicName === '') {
        $errors[] = 'الاسم العربي مطلوب.';
    }

    if (slen($arabicName) > 150) {
        $errors[] = 'الاسم العربي طويل جداً.';
    }

    if (slen($englishName) > 150) {
        $errors[] = 'الاسم الإنكليزي طويل جداً.';
    }

    if (!$foreign && $identityNumber === '') {
        $errors[] = 'رقم الهوية مطلوب للمالك غير الأجنبي.';
    }

    if (slen($identityNumber) > 50) {
        $errors[] = 'رقم الهوية طويل جداً.';
    }

    if (slen($phone) > 40) {
        $errors[] = 'رقم الهاتف طويل جداً.';
    }

    if (slen($address) > 500) {
        $errors[] = 'العنوان طويل جداً.';
    }

    return $errors;
}


/*
|--------------------------------------------------------------------------
| حفظ الإسطبلات المرسلة من النموذج
|--------------------------------------------------------------------------
*/

function savePostedStables(
    PDO $pdo,
    int $ownerId,
    array &$errors
): void {

    $names = $_POST['stable_trade_name'] ?? [];
    $locations = $_POST['stable_location'] ?? [];

    if (!is_array($names)) {
        return;
    }

    foreach ($names as $index => $rawName) {

        $name = trim((string) $rawName);

        $location = trim(
            (string) ($locations[$index] ?? '')
        );

        $sealFile = fileAt(
            'stable_seal_image',
            (int) $index
        );

        $hasSeal =
            ($sealFile['error'] ?? UPLOAD_ERR_NO_FILE)
            !== UPLOAD_ERR_NO_FILE;

        /*
        |--------------------------------------------------------------------------
        | تجاهل الصف الفارغ
        |--------------------------------------------------------------------------
        */

        if (
            $name === ''
            && $location === ''
            && !$hasSeal
        ) {
            continue;
        }

        if ($name === '') {
            $errors[] = 'الاسم التجاري مطلوب لكل إسطبل تمت إضافته.';
            continue;
        }

        if (
            slen($name) > 200
            || slen($location) > 500
        ) {
            $errors[] = 'بيانات أحد الإسطبلات طويلة جداً.';
            continue;
        }

        $seal = uploadOwnerImage(
            $sealFile,
            'stable_' . $ownerId,
            $errors
        );

        if ($errors) {
            continue;
        }

        $stmt = $pdo->prepare(
            '
                INSERT INTO owner_stables
                (
                    owner_id,
                    trade_name,
                    location,
                    seal_image
                )
                VALUES (?, ?, ?, ?)
            '
        );

        $stmt->execute([
            $ownerId,
            $name,
            $location !== '' ? $location : null,
            $seal,
        ]);
    }
}


/*
|--------------------------------------------------------------------------
| رسائل الأخطاء
|--------------------------------------------------------------------------
*/

$errors = [];
$editErrors = [];


/*
|--------------------------------------------------------------------------
| إضافة مالك جديد
|--------------------------------------------------------------------------
*/

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'add_owner'
) {

    $arabicName = trim(
        (string) ($_POST['arabic_name'] ?? '')
    );

    $englishName = trim(
        (string) ($_POST['english_name'] ?? '')
    );

    $foreign = isset($_POST['is_foreign']);

    $identityNumber = $foreign
        ? ''
        : trim((string) ($_POST['identity_number'] ?? ''));

    $phone = trim(
        (string) ($_POST['phone'] ?? '')
    );

    $address = trim(
        (string) ($_POST['address'] ?? '')
    );


    /*
    |--------------------------------------------------------------------------
    | التحقق من المدخلات
    |--------------------------------------------------------------------------
    */

    $errors = validateOwner(
        $arabicName,
        $englishName,
        $identityNumber,
        $phone,
        $address,
        $foreign
    );


    /*
    |--------------------------------------------------------------------------
    | منع التكرار
    |--------------------------------------------------------------------------
    */

    if (!$errors) {

        $conditions = [
            'arabic_name = ?',
        ];

        $parameters = [
            $arabicName,
        ];

        if ($englishName !== '') {

            $conditions[] = 'english_name = ?';
            $parameters[] = $englishName;
        }

        if ($identityNumber !== '') {

            $conditions[] = 'identity_number = ?';
            $parameters[] = $identityNumber;
        }

        $stmt = $pdo->prepare(
            '
                SELECT id
                FROM owners
                WHERE (
                    ' . implode(' OR ', $conditions) . '
                )
                LIMIT 1
            '
        );

        $stmt->execute($parameters);

        if ($stmt->fetch()) {
            $errors[] = 'يوجد مالك بنفس الاسم أو رقم الهوية.';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | رفع صور الهوية
    |--------------------------------------------------------------------------
    */

    $frontImage = null;
    $backImage = null;

    if (!$errors) {

        $frontImage = uploadOwnerImage(
            $_FILES['identity_image_front']
                ?? ['error' => UPLOAD_ERR_NO_FILE],
            'owner_front',
            $errors
        );

        $backImage = uploadOwnerImage(
            $_FILES['identity_image_back']
                ?? ['error' => UPLOAD_ERR_NO_FILE],
            'owner_back',
            $errors
        );
    }


    /*
    |--------------------------------------------------------------------------
    | الصور مطلوبة للمالك المحلي
    |--------------------------------------------------------------------------
    */

    if (
        !$foreign
        && (!$frontImage || !$backImage)
        && !$errors
    ) {
        $errors[] =
            'صورة الهوية الأمامية والخلفية مطلوبتان للمالك غير الأجنبي.';
    }


    /*
    |--------------------------------------------------------------------------
    | الحفظ
    |--------------------------------------------------------------------------
    */

    if (!$errors) {

        try {

            $pdo->beginTransaction();


            /*
            |--------------------------------------------------------------------------
            | إضافة المالك
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare(
                '
                    INSERT INTO owners
                    (
                        arabic_name,
                        english_name,
                        identity_number,
                        phone,
                        address,
                        is_foreign,
                        identity_image_front,
                        identity_image_back,
                        identity_image
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                '
            );

            $stmt->execute([
                $arabicName,
                $englishName !== '' ? $englishName : null,
                $identityNumber !== '' ? $identityNumber : null,
                $phone !== '' ? $phone : null,
                $address !== '' ? $address : null,
                $foreign ? 1 : 0,
                $frontImage,
                $backImage,
                $frontImage,
            ]);

            $ownerId = (int) $pdo->lastInsertId();


            /*
            |--------------------------------------------------------------------------
            | إضافة الإسطبلات
            |--------------------------------------------------------------------------
            */

            savePostedStables(
                $pdo,
                $ownerId,
                $errors
            );

            if ($errors) {
                throw new RuntimeException(
                    implode(' ', $errors)
                );
            }


            /*
            |--------------------------------------------------------------------------
            | إضافة المالك كمربٍ إذا لم يكن موجوداً
            |--------------------------------------------------------------------------
            */

            $conditions = [
                'arabic_name = ?',
            ];

            $parameters = [
                $arabicName,
            ];

            if ($englishName !== '') {

                $conditions[] = 'english_name = ?';
                $parameters[] = $englishName;
            }

            if ($identityNumber !== '') {

                $conditions[] = 'identity_number = ?';
                $parameters[] = $identityNumber;
            }

            $stmt = $pdo->prepare(
                '
                    SELECT id
                    FROM breeders
                    WHERE (
                        ' . implode(' OR ', $conditions) . '
                    )
                    LIMIT 1
                '
            );

            $stmt->execute($parameters);

            if (!$stmt->fetch()) {

                $breederStmt = $pdo->prepare(
                    '
                        INSERT INTO breeders
                        (
                            arabic_name,
                            english_name,
                            identity_number,
                            phone,
                            address,
                            identity_image
                        )
                        VALUES (?, ?, ?, ?, ?, NULL)
                    '
                );

                $breederStmt->execute([
                    $arabicName,
                    $englishName !== '' ? $englishName : null,
                    $identityNumber !== '' ? $identityNumber : null,
                    $phone !== '' ? $phone : null,
                    $address !== '' ? $address : null,
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | تأكيد العملية
            |--------------------------------------------------------------------------
            */

            $audit=$pdo->prepare("INSERT INTO audit_logs(user_id,action,entity_type,entity_id,new_values,ip_address,user_agent) VALUES(?,'CREATE_OWNER','OWNER',?,?,?,?)");
            $audit->execute([$currentUser['id'],$ownerId,json_encode(['arabic_name'=>$arabicName,'english_name'=>$englishName,'identity_number'=>$identityNumber],JSON_UNESCAPED_UNICODE),$_SERVER['REMOTE_ADDR']??null,substr((string)($_SERVER['HTTP_USER_AGENT']??''),0,500)]);

            $pdo->commit();

            $_SESSION['owner_success'] =
                'تمت إضافة المالك والإسطبلات بنجاح.';

            header(
                'Location: '
                . BASE_URL
                . '/registration/owners.php'
            );

            exit;

        } catch (Throwable $exception) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors[] =
                'حدث خطأ أثناء الإضافة: '
                . ($exception instanceof PDOException ? 'تعذر إتمام العملية.' : $exception->getMessage());
        }
    }
}


/*
|--------------------------------------------------------------------------
| تعديل مالك
|--------------------------------------------------------------------------
*/

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'update_owner'
) {

    $ownerId = (int) ($_POST['owner_id'] ?? 0);

    $arabicName = trim(
        (string) ($_POST['arabic_name'] ?? '')
    );

    $englishName = trim(
        (string) ($_POST['english_name'] ?? '')
    );

    $foreign = isset($_POST['is_foreign']);

    $identityNumber = $foreign
        ? ''
        : trim((string) ($_POST['identity_number'] ?? ''));

    $phone = trim(
        (string) ($_POST['phone'] ?? '')
    );

    $address = trim(
        (string) ($_POST['address'] ?? '')
    );


    /*
    |--------------------------------------------------------------------------
    | التحقق من البيانات
    |--------------------------------------------------------------------------
    */

    $editErrors = validateOwner(
        $arabicName,
        $englishName,
        $identityNumber,
        $phone,
        $address,
        $foreign
    );

    if ($ownerId <= 0) {
        $editErrors[] = 'المالك غير صحيح.';
    }


    /*
    |--------------------------------------------------------------------------
    | جلب بيانات المالك القديمة
    |--------------------------------------------------------------------------
    */

    $oldOwner = null;

    if (!$editErrors) {

        $stmt = $pdo->prepare(
            '
                SELECT *
                FROM owners
                WHERE id = ?
                LIMIT 1
            '
        );

        $stmt->execute([
            $ownerId,
        ]);

        $oldOwner = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        if (!$oldOwner) {
            $editErrors[] = 'المالك غير موجود.';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | التحقق من التكرار
    |--------------------------------------------------------------------------
    */

    if (!$editErrors) {

        $conditions = [
            'arabic_name = ?',
        ];

        $parameters = [
            $ownerId,
            $arabicName,
        ];

        if ($englishName !== '') {

            $conditions[] = 'english_name = ?';
            $parameters[] = $englishName;
        }

        if ($identityNumber !== '') {

            $conditions[] = 'identity_number = ?';
            $parameters[] = $identityNumber;
        }

        $stmt = $pdo->prepare(
            '
                SELECT id
                FROM owners
                WHERE
                    id <> ?
                    AND (
                        ' . implode(' OR ', $conditions) . '
                    )
                LIMIT 1
            '
        );

        $stmt->execute(
            $parameters
        );

        if ($stmt->fetch()) {
            $editErrors[] =
                'يوجد مالك آخر بنفس الاسم أو رقم الهوية.';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | تحديث صور الهوية
    |--------------------------------------------------------------------------
    */

    if (!$editErrors) {

        $frontImage =
            $oldOwner['identity_image_front']
            ?: $oldOwner['identity_image'];

        $backImage =
            $oldOwner['identity_image_back'];


        $newFrontImage = uploadOwnerImage(
            $_FILES['identity_image_front']
                ?? ['error' => UPLOAD_ERR_NO_FILE],
            'owner_' . $ownerId . '_front',
            $editErrors
        );

        $newBackImage = uploadOwnerImage(
            $_FILES['identity_image_back']
                ?? ['error' => UPLOAD_ERR_NO_FILE],
            'owner_' . $ownerId . '_back',
            $editErrors
        );


        if ($newFrontImage) {
            $frontImage = $newFrontImage;
        }

        if ($newBackImage) {
            $backImage = $newBackImage;
        }


        if (
            !$foreign
            && (!$frontImage || !$backImage)
            && !$editErrors
        ) {
            $editErrors[] =
                'يجب توفر صورة أمامية وخلفية للهوية.';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | حفظ التعديل
    |--------------------------------------------------------------------------
    */

    if (!$editErrors) {

        try {

            $pdo->beginTransaction();


            /*
            |--------------------------------------------------------------------------
            | تحديث بيانات المالك
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare(
                '
                    UPDATE owners

                    SET
                        arabic_name = ?,
                        english_name = ?,
                        identity_number = ?,
                        phone = ?,
                        address = ?,
                        is_foreign = ?,
                        identity_image_front = ?,
                        identity_image_back = ?,
                        identity_image = ?

                    WHERE id = ?
                '
            );

            $stmt->execute([
                $arabicName,
                $englishName !== '' ? $englishName : null,
                $identityNumber !== '' ? $identityNumber : null,
                $phone !== '' ? $phone : null,
                $address !== '' ? $address : null,
                $foreign ? 1 : 0,
                $frontImage,
                $backImage,
                $frontImage,
                $ownerId,
            ]);


            /*
            |--------------------------------------------------------------------------
            | إضافة إسطبلات جديدة
            |--------------------------------------------------------------------------
            */

            savePostedStables(
                $pdo,
                $ownerId,
                $editErrors
            );

            if ($editErrors) {
                throw new RuntimeException(
                    implode(' ', $editErrors)
                );
            }


            $pdo->commit();

            $_SESSION['owner_success'] =
                'تم تعديل المالك وإضافة الإسطبلات الجديدة بنجاح.';

            header(
                'Location: '
                . BASE_URL
                . '/registration/owners.php'
            );

            exit;

        } catch (Throwable $exception) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $editErrors[] =
                'تعذر حفظ التعديلات: '
                . ($exception instanceof PDOException ? 'تعذر إتمام العملية.' : $exception->getMessage());
        }
    }
}


/*
|--------------------------------------------------------------------------
| رسالة نجاح
|--------------------------------------------------------------------------
*/

$success =
    $_SESSION['owner_success']
    ?? '';

unset(
    $_SESSION['owner_success']
);


/*
|--------------------------------------------------------------------------
| البحث والترقيم
|--------------------------------------------------------------------------
*/

$search = trim(
    (string) ($_GET['search'] ?? '')
);

$page = max(
    1,
    (int) ($_GET['page'] ?? 1)
);

$perPage = 10;

$where = '';
$params = [];


if ($search !== '') {

    $where = '
        WHERE
            o.arabic_name LIKE ?
            OR o.english_name LIKE ?
            OR o.identity_number LIKE ?
            OR o.phone LIKE ?
            OR o.address LIKE ?
            OR EXISTS (
                SELECT 1

                FROM owner_stables os

                WHERE
                    os.owner_id = o.id

                    AND (
                        os.trade_name LIKE ?
                        OR os.location LIKE ?
                    )
            )
    ';

    $like = '%' . $search . '%';

    $params = array_fill(
        0,
        7,
        $like
    );
}


/*
|--------------------------------------------------------------------------
| عدد المالكين
|--------------------------------------------------------------------------
*/

$countStmt = $pdo->prepare(
    "
        SELECT COUNT(*)
        FROM owners o
        $where
    "
);

$countStmt->execute(
    $params
);

$total = (int) $countStmt->fetchColumn();


$totalPages = max(
    1,
    (int) ceil($total / $perPage)
);

$page = min(
    $page,
    $totalPages
);

$offset =
    ($page - 1)
    * $perPage;


/*
|--------------------------------------------------------------------------
| جلب المالكين
|--------------------------------------------------------------------------
*/

$ownersStmt = $pdo->prepare(
    "
        SELECT
            o.*,

            (
                SELECT COUNT(*)

                FROM horses h

                WHERE h.current_owner_id = o.id
            ) AS horses_count

        FROM owners o

        $where

        ORDER BY o.id DESC

        LIMIT $perPage
        OFFSET $offset
    "
);

$ownersStmt->execute(
    $params
);

$owners = $ownersStmt->fetchAll(
    PDO::FETCH_ASSOC
);


/*
|--------------------------------------------------------------------------
| جلب إسطبلات المالكين
|--------------------------------------------------------------------------
*/

$stablesByOwner = [];

if ($owners) {

    $ownerIds = array_map(
        fn(array $owner): int => (int) $owner['id'],
        $owners
    );

    $placeholders = implode(
        ',',
        array_fill(
            0,
            count($ownerIds),
            '?'
        )
    );

    $stablesStmt = $pdo->prepare(
        "
            SELECT *

            FROM owner_stables

            WHERE owner_id IN ($placeholders)

            ORDER BY id
        "
    );

    $stablesStmt->execute(
        $ownerIds
    );

    foreach (
        $stablesStmt->fetchAll(PDO::FETCH_ASSOC)
        as $stable
    ) {

        $ownerId =
            (int) $stable['owner_id'];

        $stablesByOwner[$ownerId][] =
            $stable;
    }
}


/*
|--------------------------------------------------------------------------
| رابط صفحات الترقيم
|--------------------------------------------------------------------------
*/

function pageUrl(int $page): string
{
    $query = $_GET;

    $query['page'] = $page;

    return
        BASE_URL
        . '/registration/owners.php?'
        . http_build_query($query);
}

require dirname(__DIR__,2) . '/Views/registration/owners.php';
