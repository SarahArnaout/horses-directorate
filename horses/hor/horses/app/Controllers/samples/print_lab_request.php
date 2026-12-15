<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/samples') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'SAMPLES_DEPARTMENT']);
require (dirname(__DIR__,3) . '/samples') . '/../db.php';

/*
|--------------------------------------------------------------------------
| صفحة طباعة بسيطة - A4 Landscape
|--------------------------------------------------------------------------
| تستقبل نفس الفلاتر المستخدمة في all_hores.php عبر GET
|--------------------------------------------------------------------------
*/

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/* =========================================================
   FILTERS
========================================================= */

$search = trim((string)($_GET['search'] ?? ''));
$sampleFrom = trim((string)($_GET['sample_from'] ?? ''));
$sampleTo = trim((string)($_GET['sample_to'] ?? ''));
$parcelNumber = trim((string)($_GET['parcel_number'] ?? ''));
$gender = trim((string)($_GET['gender'] ?? ''));
$birthFrom = trim((string)($_GET['birth_from'] ?? ''));
$birthTo = trim((string)($_GET['birth_to'] ?? ''));
$governorateId = (int)($_GET['governorate_id'] ?? 0);
$ownerId = (int)($_GET['owner_id'] ?? 0);
$halterId = (int)($_GET['halter_id'] ?? 0);

$where = [];
$params = [];

if ($search !== '') {
    $where[] = "(
        h.arabic_name LIKE ?
        OR h.english_name LIKE ?
        OR hs.sample_number LIKE ?
        OR h.parcel_number LIKE ?
        OR h.color LIKE ?
        OR o.arabic_name LIKE ?
        OR o.english_name LIKE ?
        OR father.arabic_name LIKE ?
        OR father.english_name LIKE ?
        OR mother.arabic_name LIKE ?
        OR mother.english_name LIKE ?
    )";

    $like = '%' . $search . '%';

    array_push(
        $params,
        $like, $like, $like, $like, $like,
        $like, $like, $like, $like, $like, $like
    );
}

if ($sampleFrom !== '') {
    $where[] = "hs.sample_number >= ?";
    $params[] = $sampleFrom;
}

if ($sampleTo !== '') {
    $where[] = "hs.sample_number <= ?";
    $params[] = $sampleTo;
}

if ($parcelNumber !== '') {
    $where[] = "h.parcel_number LIKE ?";
    $params[] = '%' . $parcelNumber . '%';
}

if (in_array($gender, ['M', 'F'], true)) {
    $where[] = "h.gender = ?";
    $params[] = $gender;
}

if ($birthFrom !== '') {
    $where[] = "h.birth_date >= ?";
    $params[] = $birthFrom;
}

if ($birthTo !== '') {
    $where[] = "h.birth_date <= ?";
    $params[] = $birthTo;
}

if ($governorateId > 0) {
    $where[] = "h.governorate_id = ?";
    $params[] = $governorateId;
}

if ($ownerId > 0) {
    $where[] = "h.current_owner_id = ?";
    $params[] = $ownerId;
}

if ($halterId > 0) {
    $where[] = "h.halter_id = ?";
    $params[] = $halterId;
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

/* =========================================================
   PRINT DATA

   ملاحظة:
   رقم مخبر الأب والأم يتم أخذه من العينة الحالية لكل منهما.
========================================================= */

$sql = "
    SELECT
        h.id,
        h.english_name,
        h.gender,
        h.birth_date,
        h.horse_type,

        hs.sample_number,

        mother.english_name AS mother_name_en,
        h.mother_sample_number,
        mother_sample.lab_number AS mother_lab_number,

        father.english_name AS father_name_en,
        h.father_sample_number,
        father_sample.lab_number AS father_lab_number

    FROM horses h

    LEFT JOIN samples hs
        ON hs.id = h.current_sample_id

    LEFT JOIN owners o
        ON o.id = h.current_owner_id

    LEFT JOIN horses mother
        ON mother.id = h.mother_horse_id

    LEFT JOIN samples mother_sample
        ON mother_sample.id = mother.current_sample_id

    LEFT JOIN horses father
        ON father.id = h.father_horse_id

    LEFT JOIN samples father_sample
        ON father_sample.id = father.current_sample_id

    $whereSql

    ORDER BY h.id ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$horses = $stmt->fetchAll();

/* =========================================================
   REQUEST MATERIAL

   حسب طلبك:
   A => Hair
   B => Blood

   النوع C تركته فارغاً لأنك لم تحدد المادة المطلوبة له.
========================================================= */

function requestMaterial(?string $type): string
{
    return match ($type) {
        'A' => 'Hair',
        'B' => 'Blood',
        default => ''
    };
}

require dirname(__DIR__,2) . '/Views/samples/print_lab_request.php';
