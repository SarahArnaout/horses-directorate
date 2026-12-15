<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/registration') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'REGISTRATION_DEPARTMENT']);
require (dirname(__DIR__,3) . '/registration') . '/../db.php';

$activePage = 'horses';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function tattooText(?string $status): string
{
    return match ($status) {
        'PENDING_TATTOO' => 'قيد الوشم',
        'TATTOOED' => 'تم الوشم',
        'NOT_TATTOOED' => 'لم يتم الوشم',
        default => '—'
    };
}

function resultText(?string $result): string
{
    return match ($result) {
        'BOTH_PARENTS_MATCH' => 'مطابق للطرفين',
        'MOTHER_EXCLUDED' => 'مستبعد الأم',
        'FATHER_EXCLUDED' => 'مستبعد الأب',
        'BOTH_PARENTS_EXCLUDED' => 'مستبعد الطرفين',
        'UNDER_TEST' => 'قيد الاختبار',
        default => '—'
    };
}


function originTypeText(?string $type): string
{
    return match ($type) {
        'ARABIC' => 'عربي',
        'ARABIC_NATIONAL' => 'عربي وطني',
        'ARABIC_WAHO' => 'عربي WAHO',
        'FOREIGN' => 'أجنبي',
        default => '—'
    };
}

function deceasedText(int|string|null $value): string
{
    return (int)$value === 1
        ? 'نافقة'
        : 'غير نافقة';
}

/* =========================================================
   AJAX SEARCH FOR FATHER / MOTHER
========================================================= */

if (($_GET['ajax_horse_search'] ?? '') === '1') {

    header('Content-Type: application/json; charset=UTF-8');

    $q = trim((string)($_GET['q'] ?? ''));
    $excludeId = (int)($_GET['exclude_id'] ?? 0);

    if (mb_strlen($q) < 2) {
        echo json_encode(
            ['ok' => true, 'horses' => []],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
        exit;
    }

    $like = '%' . $q . '%';

    $sql = "
        SELECT
            id,
            arabic_name,
            english_name,
            tattoo_number
        FROM horses
        WHERE
            (
                arabic_name LIKE ?
                OR english_name LIKE ?
                OR tattoo_number LIKE ?
            )
    ";

    $ajaxParams = [$like, $like, $like];

    if ($excludeId > 0) {
        $sql .= " AND id <> ? ";
        $ajaxParams[] = $excludeId;
    }

    $sql .= " ORDER BY id DESC LIMIT 20 ";

    $ajaxStmt = $pdo->prepare($sql);
    $ajaxStmt->execute($ajaxParams);

    echo json_encode(
        [
            'ok' => true,
            'horses' => $ajaxStmt->fetchAll(PDO::FETCH_ASSOC)
        ],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;
}

/* =========================================================
   CSRF + FLASH
========================================================= */

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$flashMessage =
    $_SESSION['all_horses_message']
    ?? null;

$flashType =
    $_SESSION['all_horses_message_type']
    ?? 'success';

unset(
    $_SESSION['all_horses_message'],
    $_SESSION['all_horses_message_type']
);

/* =========================================================
   UPDATE HORSE
========================================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'update_horse'
) {
    try {

        if (
            empty($_SESSION['csrf_token'])
            || !hash_equals(
                $_SESSION['csrf_token'],
                (string)($_POST['csrf_token'] ?? '')
            )
        ) {
            throw new RuntimeException(
                'انتهت صلاحية الجلسة. أعد تحميل الصفحة.'
            );
        }

        $horseId = (int)($_POST['horse_id'] ?? 0);

        if ($horseId < 1) {
            throw new RuntimeException('الخيل المحدد غير صالح.');
        }

        $parcelNumber =
            trim((string)($_POST['parcel_number'] ?? ''));

        $arabicName =
            trim((string)($_POST['arabic_name'] ?? ''));

        $englishName =
            trim((string)($_POST['english_name'] ?? ''));

        $gender =
            trim((string)($_POST['gender'] ?? ''));

        $birthDate =
            trim((string)($_POST['birth_date'] ?? ''));

        $color =
            trim((string)($_POST['color'] ?? ''));

        $governorateId =
            (int)($_POST['governorate_id'] ?? 0);

        $halterId =
            (int)($_POST['halter_id'] ?? 0);

        $ueln =
            trim((string)($_POST['ueln'] ?? ''));

        $ownerId =
            (int)($_POST['current_owner_id'] ?? 0);

        $breederId =
            (int)($_POST['breeder_id'] ?? 0);

        $tattooNumber =
            trim((string)($_POST['tattoo_number'] ?? ''));

        $fatherHorseId =
            (int)($_POST['father_horse_id'] ?? 0);

        $motherHorseId =
            (int)($_POST['mother_horse_id'] ?? 0);

        $fatherSampleNumber =
            trim((string)($_POST['father_sample_number'] ?? ''));

        $motherSampleNumber =
            trim((string)($_POST['mother_sample_number'] ?? ''));

        $horseType =
            trim((string)($_POST['horse_type'] ?? ''));

        $originType =
            trim((string)($_POST['origin_type'] ?? ''));

        $tattooStatus =
            trim((string)($_POST['tattoo_status'] ?? ''));

        $notes =
            trim((string)($_POST['notes'] ?? ''));

        $isDeceased =
            isset($_POST['is_deceased'])
                ? 1
                : 0;

        if (
            $parcelNumber === ''
            || $arabicName === ''
            || $englishName === ''
            || $gender === ''
            || $birthDate === ''
            || $color === ''
            || $governorateId < 1
            || $horseType === ''
            || $originType === ''
            || $tattooStatus === ''
        ) {
            throw new RuntimeException(
                'يرجى تعبئة جميع الحقول المطلوبة.'
            );
        }

        if (!in_array($gender, ['M', 'F'], true)) {
            throw new RuntimeException('الجنس غير صحيح.');
        }

        if (!in_array($horseType, ['A', 'B', 'C'], true)) {
            throw new RuntimeException('نوع الخيل غير صحيح.');
        }

        if (
            !in_array(
                $originType,
                ['ARABIC', 'ARABIC_NATIONAL', 'ARABIC_WAHO', 'FOREIGN'],
                true
            )
        ) {
            throw new RuntimeException('تصنيف الخيل غير صحيح.');
        }

        if (
            !in_array(
                $tattooStatus,
                [
                    'PENDING_TATTOO',
                    'NOT_TATTOOED',
                    'TATTOOED'
                ],
                true
            )
        ) {
            throw new RuntimeException('حالة الوشم غير صحيحة.');
        }

        if (
            $fatherHorseId === $horseId
            || $motherHorseId === $horseId
        ) {
            throw new RuntimeException(
                'لا يمكن اختيار الخيل نفسه كأب أو أم.'
            );
        }

        $oldStmt = $pdo->prepare("
            SELECT *
            FROM horses
            WHERE id = ?
            LIMIT 1
        ");

        $oldStmt->execute([$horseId]);
        $oldHorse = $oldStmt->fetch(PDO::FETCH_ASSOC);

        if (!$oldHorse) {
            throw new RuntimeException('الخيل غير موجود.');
        }

        $newValues = [
            'parcel_number' => $parcelNumber,
            'arabic_name' => $arabicName,
            'english_name' => $englishName,
            'gender' => $gender,
            'birth_date' => $birthDate,
            'color' => $color,
            'governorate_id' => $governorateId,
            'halter_id' => $halterId > 0 ? $halterId : null,
            'ueln' => $ueln !== '' ? $ueln : null,
            'current_owner_id' => $ownerId > 0 ? $ownerId : null,
            'breeder_id' => $breederId > 0 ? $breederId : null,
            'tattoo_number' => $tattooNumber !== '' ? $tattooNumber : null,
            'father_horse_id' => $fatherHorseId > 0 ? $fatherHorseId : null,
            'mother_horse_id' => $motherHorseId > 0 ? $motherHorseId : null,
            'father_sample_number' => $fatherSampleNumber !== ''
                ? $fatherSampleNumber
                : null,
            'mother_sample_number' => $motherSampleNumber !== ''
                ? $motherSampleNumber
                : null,
            'horse_type' => $horseType,
            'origin_type' => $originType,
            'tattoo_status' => $tattooStatus,
            'is_deceased' => $isDeceased,
            'notes' => $notes !== '' ? $notes : null,
        ];

        $pdo->beginTransaction();
        \Horses\Services\PedigreeIntegrity::guardProfile($pdo,$horseId,$newValues);

        $updateStmt = $pdo->prepare("
            UPDATE horses
            SET
                parcel_number = ?,
                arabic_name = ?,
                english_name = ?,
                gender = ?,
                birth_date = ?,
                color = ?,
                governorate_id = ?,
                halter_id = ?,
                ueln = ?,
                current_owner_id = ?,
                breeder_id = ?,
                tattoo_number = ?,
                father_horse_id = ?,
                mother_horse_id = ?,
                father_sample_number = ?,
                mother_sample_number = ?,
                horse_type = ?,
                origin_type = ?,
                tattoo_status = ?,
                is_deceased = ?,
                notes = ?,
                updated_by = ?
            WHERE id = ?
        ");

        $updateStmt->execute([
            $newValues['parcel_number'],
            $newValues['arabic_name'],
            $newValues['english_name'],
            $newValues['gender'],
            $newValues['birth_date'],
            $newValues['color'],
            $newValues['governorate_id'],
            $newValues['halter_id'],
            $newValues['ueln'],
            $newValues['current_owner_id'],
            $newValues['breeder_id'],
            $newValues['tattoo_number'],
            $newValues['father_horse_id'],
            $newValues['mother_horse_id'],
            $newValues['father_sample_number'],
            $newValues['mother_sample_number'],
            $newValues['horse_type'],
            $newValues['origin_type'],
            $newValues['tattoo_status'],
            $newValues['is_deceased'],
            $newValues['notes'],
            $currentUser['id'] ?? null,
            $horseId
        ]);

        $auditStmt = $pdo->prepare("
            INSERT INTO audit_logs
            (
                user_id,
                action,
                entity_type,
                entity_id,
                horse_id,
                old_values,
                new_values,
                ip_address,
                user_agent
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $auditStmt->execute([
            $currentUser['id'] ?? null,
            'UPDATE_HORSE',
            'HORSE',
            $horseId,
            $horseId,
            json_encode(
                $oldHorse,
                JSON_UNESCAPED_UNICODE
                | JSON_UNESCAPED_SLASHES
            ),
            json_encode(
                $newValues,
                JSON_UNESCAPED_UNICODE
                | JSON_UNESCAPED_SLASHES
            ),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr(
                (string)($_SERVER['HTTP_USER_AGENT'] ?? ''),
                0,
                500
            )
        ]);

        $pdo->commit();

        $_SESSION['all_horses_message'] =
            'تم تعديل بيانات الخيل بنجاح.';

        $_SESSION['all_horses_message_type'] =
            'success';

    } catch (Throwable $ex) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['all_horses_message'] =
            ($ex instanceof PDOException ? 'تعذر إتمام العملية.' : $ex->getMessage());

        $_SESSION['all_horses_message_type'] =
            'error';
    }

    $returnQuery = $_GET;

    header(
        'Location: '
        . BASE_URL
        . '/registration/all_horses.php'
        . ($returnQuery
            ? '?' . http_build_query($returnQuery)
            : '')
    );

    exit;
}

/* =========================================================
   FILTERS
========================================================= */

$parcelNumber = trim((string)($_GET['parcel_number'] ?? ''));
$gender = trim((string)($_GET['gender'] ?? ''));
$horseType = trim((string)($_GET['horse_type'] ?? ''));
$originType = trim((string)($_GET['origin_type'] ?? ''));
$tattooStatus = trim((string)($_GET['tattoo_status'] ?? ''));
$governorateId = (int)($_GET['governorate_id'] ?? 0);
$ownerId = (int)($_GET['owner_id'] ?? 0);
$breederId = (int)($_GET['breeder_id'] ?? 0);
$halterId = (int)($_GET['halter_id'] ?? 0);

/* =========================================================
   PAGINATION
========================================================= */

$perPage = 10;

$page = max(
    1,
    (int)($_GET['page'] ?? 1)
);

$where = [];
$params = [];

require_once (dirname(__DIR__,3) . '/registration') . '/../includes/components/horse-search/search.php';
$horseSearchMode = 'registration';
horseSearchApply($horseSearchMode, $where, $params);

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

/* =========================================================
   DATA + PAGINATION
========================================================= */

$joins = "
    LEFT JOIN samples s
        ON s.id = h.current_sample_id

    LEFT JOIN governorates g
        ON g.id = h.governorate_id

    LEFT JOIN owners o
        ON o.id = h.current_owner_id

    LEFT JOIN breeders b
        ON b.id = h.breeder_id

    LEFT JOIN halters ha
        ON ha.id = h.halter_id

    LEFT JOIN horses father
        ON father.id = h.father_horse_id

    LEFT JOIN horses mother
        ON mother.id = h.mother_horse_id
";

$countStmt = $pdo->prepare("
    SELECT COUNT(DISTINCT h.id)
    FROM horses h
    $joins
    $whereSql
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

$selectSql = "
    SELECT
        h.id,
        h.parcel_number,
        h.arabic_name,
        h.english_name,
        h.gender,
        h.birth_date,
        h.color,
        h.horse_type,
        h.origin_type,
        h.tattoo_number,
        h.tattoo_status,
        h.is_deceased,
        h.ueln,
        h.notes,
        h.current_sample_id,
        h.governorate_id,
        h.current_owner_id,
        h.breeder_id,
        h.halter_id,
        h.father_horse_id,
        h.mother_horse_id,

        s.sample_number,
        s.lab_number,
        s.laboratory_result,

        g.name_ar AS governorate_name,

        o.id AS owner_id,
        o.arabic_name AS owner_name,
        o.english_name AS owner_name_en,

        b.id AS breeder_id,
        b.arabic_name AS breeder_name,
        b.english_name AS breeder_name_en,

        ha.id AS halter_id,
        ha.arabic_name AS halter_name,
        ha.english_name AS halter_name_en,

        father.arabic_name AS father_name,
        father.english_name AS father_name_en,
        h.father_sample_number,

        mother.arabic_name AS mother_name,
        mother.english_name AS mother_name_en,
        h.mother_sample_number,

        (
            SELECT hi.image_url
            FROM horse_images hi
            WHERE hi.horse_id = h.id
            ORDER BY
                CASE
                    WHEN hi.status = 0 THEN 0
                    WHEN hi.status = 1 THEN 1
                    ELSE 2
                END,
                hi.id
            LIMIT 1
        ) AS main_image

    FROM horses h

    $joins

    $whereSql
";

$sql = "
    $selectSql
    ORDER BY h.id DESC
    LIMIT $perPage
    OFFSET $offset
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$horses = $stmt->fetchAll();

$filteredCount = $totalFiltered;


/* =========================================================
   EXPORT DATA
========================================================= */

$exportRows = [];

if (($_GET['export'] ?? '') === 'excel') {

    $exportStmt = $pdo->prepare("
        $selectSql
        ORDER BY h.id DESC
    ");

    $exportStmt->execute($params);

    $exportRows =
        $exportStmt->fetchAll();
}


function horsePageUrl(int $targetPage): string
{
    $query = $_GET;

    unset($query['export']);

    $query['page'] = $targetPage;

    return
        BASE_URL
        . '/registration/all_horses.php?'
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
   FILTER LISTS
========================================================= */

$governorates = $pdo
    ->query("SELECT id, name_ar FROM governorates ORDER BY name_ar")
    ->fetchAll();

$owners = $pdo
    ->query("SELECT id, arabic_name FROM owners ORDER BY arabic_name")
    ->fetchAll();

$breeders = $pdo
    ->query("SELECT id, arabic_name FROM breeders ORDER BY arabic_name")
    ->fetchAll();

$halters = $pdo
    ->query("SELECT id, arabic_name FROM halters ORDER BY arabic_name")
    ->fetchAll();

/* =========================================================
   STATS
========================================================= */

$totalHorses = (int)$pdo
    ->query("SELECT COUNT(*) FROM horses")
    ->fetchColumn();

$totalMales = (int)$pdo
    ->query("SELECT COUNT(*) FROM horses WHERE gender = 'M'")
    ->fetchColumn();

$totalFemales = (int)$pdo
    ->query("SELECT COUNT(*) FROM horses WHERE gender = 'F'")
    ->fetchColumn();

$totalDeceased = (int)$pdo
    ->query("SELECT COUNT(*) FROM horses WHERE is_deceased = 1")
    ->fetchColumn();

/* =========================================================
   EXCEL EXPORT
========================================================= */

if (($_GET['export'] ?? '') === 'excel') {

    $filename =
        'registration_horses_'
        . date('Y-m-d_H-i')
        . '.csv';

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $out = fopen('php://output', 'w');

    fwrite($out, "\xEF\xBB\xBF");

    fputcsv($out, [
        '#',
        'اسم الخيل بالعربي',
        'اسم الخيل بالإنكليزي',
        'رقم العينة',
        'رقم الطرد',
        'الجنس',
        'تاريخ الميلاد',
        'اللون',
        'النوع',
        'التصنيف',
        'المحافظة',
        'المالك',
        'المولد',
        'الرسن',
        'رقم الوشم',
        'UELN',
        'حالة الوشم',
        'نتيجة المختبر',
        'حالة الحياة',
        'الأب',
        'عينة الأب',
        'الأم',
        'عينة الأم',
        'الملاحظات'
    ]);

    foreach ($exportRows as $horse) {
        fputcsv($out, [
            $horse['id'],
            $horse['arabic_name'],
            $horse['english_name'],
            $horse['sample_number'],
            $horse['parcel_number'],
            $horse['gender'] === 'M' ? 'ذكر' : 'أنثى',
            $horse['birth_date'],
            $horse['color'],
            $horse['horse_type'],
            originTypeText($horse['origin_type']),
            $horse['governorate_name'],
            $horse['owner_name'],
            $horse['breeder_name'],
            $horse['halter_name'],
            $horse['tattoo_number'],
            $horse['ueln'],
            tattooText($horse['tattoo_status']),
            resultText($horse['laboratory_result']),
            deceasedText($horse['is_deceased']),
            $horse['father_name'],
            $horse['father_sample_number'],
            $horse['mother_name'],
            $horse['mother_sample_number'],
            $horse['notes']
        ]);
    }

    fclose($out);
    exit;
}

$exportParams = $_GET;
unset($exportParams['export']);
$exportParams['export'] = 'excel';

$exportUrl =
    BASE_URL
    . '/registration/all_horses.php?'
    . http_build_query($exportParams);

require dirname(__DIR__,2) . '/Views/registration/all_horses.php';
