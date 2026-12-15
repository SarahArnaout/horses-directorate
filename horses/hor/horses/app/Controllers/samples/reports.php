<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/samples') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'SAMPLES_DEPARTMENT']);
require (dirname(__DIR__,3) . '/samples') . '/../db.php';

$activePage = 'reports';

/* =========================================================
   HELPERS
========================================================= */

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function resultText(?string $result): string
{
    return match ($result) {
        'BOTH_PARENTS_MATCH' => 'مطابق للطرفين',
        'MOTHER_EXCLUDED' => 'مستبعد الأم',
        'FATHER_EXCLUDED' => 'مستبعد الأب',
        'BOTH_PARENTS_EXCLUDED' => 'مستبعد الطرفين',
        default => 'قيد الاختبار'
    };
}

function tattooText(?string $status): string
{
    return match ($status) {
        'PENDING_TATTOO' => 'قيد الوشم',
        'TATTOOED' => 'تم الوشم',
        default => 'لم يتم الوشم'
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

/* =========================================================
   FILTERS
========================================================= */

$reportType = trim((string)($_GET['report_type'] ?? 'horses'));


/* =========================================================
   PAGINATION
========================================================= */

$perPage = 10;

$page = max(
    1,
    (int)($_GET['page'] ?? 1)
);

$allowedReportTypes = [
    'horses',
    'samples',
    'lab_results',
    'tattoo'
];

if (!in_array($reportType, $allowedReportTypes, true)) {
    $reportType = 'horses';
}

$where = [];
$params = [];

require_once (dirname(__DIR__,3) . '/samples') . '/../includes/components/horse-search/search.php';
$horseSearchMode = 'reports';
horseSearchApply($horseSearchMode, $where, $params);

/* تخصيص التقرير */
if ($reportType === 'lab_results') {
    $where[] = "s.id IS NOT NULL";
}

if ($reportType === 'tattoo') {
    $where[] = "h.tattoo_status IN ('NOT_TATTOOED','PENDING_TATTOO','TATTOOED')";
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

/* =========================================================
   DATA QUERY + PAGINATION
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


/* عدد النتائج المطابقة للفلاتر */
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


/* الإحصائيات لكل النتائج وليس الصفحة الحالية فقط */
$summaryStmt = $pdo->prepare("
    SELECT
        SUM(h.gender = 'M') AS males,
        SUM(h.gender = 'F') AS females,
        SUM(s.laboratory_result = 'BOTH_PARENTS_MATCH') AS matched,
        SUM(h.tattoo_status = 'PENDING_TATTOO') AS pending_tattoo
    FROM horses h
    $joins
    $whereSql
");

$summaryStmt->execute($params);

$summary =
    $summaryStmt->fetch() ?: [];

$males =
    (int)($summary['males'] ?? 0);

$females =
    (int)($summary['females'] ?? 0);

$matched =
    (int)($summary['matched'] ?? 0);

$pendingTattoo =
    (int)($summary['pending_tattoo'] ?? 0);


/* الحقول المطلوبة للجدول + باقي البيانات للـ Model */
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
    h.ueln,
    h.notes AS horse_notes,
    h.created_at,
    h.updated_at,

    s.id AS sample_id,
    s.sample_number,
    s.lab_number,
    s.laboratory_result,
    s.notes AS sample_notes,

    g.name_ar AS governorate_name,

    o.arabic_name AS owner_name,
    o.english_name AS owner_name_en,
    o.phone AS owner_phone,
    o.address AS owner_address,

    b.arabic_name AS breeder_name,
    b.english_name AS breeder_name_en,
    b.phone AS breeder_phone,
    b.address AS breeder_address,

    ha.arabic_name AS halter_name,
    ha.english_name AS halter_name_en,

    father.arabic_name AS father_name,
    father.english_name AS father_name_en,
    father.tattoo_number AS father_tattoo_number,
    h.father_sample_number,

    mother.arabic_name AS mother_name,
    mother.english_name AS mother_name_en,
    mother.tattoo_number AS mother_tattoo_number,
    h.mother_sample_number

FROM horses h

$joins

$whereSql
";


/* نتائج الصفحة الحالية */
$sql = "
    $selectSql
    ORDER BY h.id DESC
    LIMIT $perPage
    OFFSET $offset
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$rows =
    $stmt->fetchAll();


/* نتائج كاملة للتصدير فقط عند الطلب */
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


/* =========================================================
   REPORT TITLE
========================================================= */

$reportTitles = [
    'horses' => 'تقرير الخيول',
    'samples' => 'تقرير العينات',
    'lab_results' => 'تقرير نتائج المختبر',
    'tattoo' => 'تقرير حالات الوشم'
];

$reportTitle = $reportTitles[$reportType];

/* =========================================================
   EXCEL EXPORT
========================================================= */

if (($_GET['export'] ?? '') === 'excel') {

    $filename =
        'report_'
        . $reportType
        . '_'
        . date('Y-m-d_H-i')
        . '.csv';

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $out = fopen('php://output', 'w');

    fwrite($out, "\xEF\xBB\xBF");

    if ($reportType === 'horses') {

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
            'الأب',
            'عينة الأب',
            'الأم',
            'عينة الأم'
        ]);

        foreach ($exportRows as $row) {
            fputcsv($out, [
                $row['id'],
                $row['arabic_name'],
                $row['english_name'],
                $row['sample_number'],
                $row['parcel_number'],
                $row['gender'] === 'M' ? 'ذكر' : 'أنثى',
                $row['birth_date'],
                $row['color'],
                $row['horse_type'],
                originTypeText($row['origin_type']),
                $row['governorate_name'],
                $row['owner_name'],
                $row['breeder_name'],
                $row['halter_name'],
                $row['father_name'],
                $row['father_sample_number'],
                $row['mother_name'],
                $row['mother_sample_number']
            ]);
        }

    } elseif ($reportType === 'samples') {

        fputcsv($out, [
            '#',
            'اسم الخيل',
            'رقم العينة',
            'رقم الطرد',
            'الجنس',
            'التصنيف',
            'الأب',
            'عينة الأب',
            'الأم',
            'عينة الأم',
            'الملاحظات'
        ]);

        foreach ($exportRows as $row) {
            fputcsv($out, [
                $row['id'],
                $row['arabic_name'],
                $row['sample_number'],
                $row['parcel_number'],
                $row['gender'] === 'M' ? 'ذكر' : 'أنثى',
                originTypeText($row['origin_type']),
                $row['father_name'],
                $row['father_sample_number'],
                $row['mother_name'],
                $row['mother_sample_number'],
                $row['sample_notes']
            ]);
        }

    } elseif ($reportType === 'lab_results') {

        fputcsv($out, [
            '#',
            'اسم الخيل',
            'رقم العينة',
            'رقم المختبر',
            'نتيجة المختبر',
            'الجنس',
            'التصنيف',
            'رقم الطرد',
            'المحافظة',
            'الأب',
            'عينة الأب',
            'الأم',
            'عينة الأم'
        ]);

        foreach ($exportRows as $row) {
            fputcsv($out, [
                $row['id'],
                $row['arabic_name'],
                $row['sample_number'],
                $row['lab_number'],
                resultText($row['laboratory_result']),
                $row['gender'] === 'M' ? 'ذكر' : 'أنثى',
                originTypeText($row['origin_type']),
                $row['parcel_number'],
                $row['governorate_name'],
                $row['father_name'],
                $row['father_sample_number'],
                $row['mother_name'],
                $row['mother_sample_number']
            ]);
        }

    } else {

        fputcsv($out, [
            '#',
            'اسم الخيل',
            'رقم العينة',
            'الجنس',
            'التصنيف',
            'رقم الوشم',
            'UELN',
            'حالة الوشم',
            'المحافظة',
            'المالك'
        ]);

        foreach ($exportRows as $row) {
            fputcsv($out, [
                $row['id'],
                $row['arabic_name'],
                $row['sample_number'],
                $row['gender'] === 'M' ? 'ذكر' : 'أنثى',
                originTypeText($row['origin_type']),
                $row['tattoo_number'],
                $row['ueln'],
                tattooText($row['tattoo_status']),
                $row['governorate_name'],
                $row['owner_name']
            ]);
        }
    }

    fclose($out);
    exit;
}

/* =========================================================
   LISTS
========================================================= */

$governorates = $pdo
    ->query("SELECT id, name_ar FROM governorates ORDER BY name_ar")
    ->fetchAll();

$owners = $pdo
    ->query("SELECT id, arabic_name FROM owners ORDER BY arabic_name")
    ->fetchAll();

/* =========================================================
   EXPORT URL
========================================================= */

$exportParams = $_GET;
unset($exportParams['export']);
$exportParams['export'] = 'excel';

$exportUrl =
    BASE_URL
    . '/samples/reports.php?'
    . http_build_query($exportParams);


function pageUrl(int $targetPage): string
{
    $query = $_GET;

    unset($query['export']);

    $query['page'] =
        $targetPage;

    return
        BASE_URL
        . '/samples/reports.php?'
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

require dirname(__DIR__,2) . '/Views/samples/reports.php';
