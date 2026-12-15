<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/pedigree') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'PEDIGREE_DEPARTMENT']);
require (dirname(__DIR__,3) . '/pedigree') . '/../db.php';

/* =========================================================
   إعدادات الكتاب من قاعدة البيانات
========================================================= */

$defaultBookSettings = [
    'edition_title' => 'الإصدار الرابع والعشرون',
    'edition_year' => '٢٠٢٦',
    'introduction_title' => 'المقدمة',
    'introduction_text' => '',
    'publication_note' => "تحافظ وزارة الزراعة في الجمهورية العربية السورية\nعلى كتاب الأنساب هذا وعلى أصالة الخيول المدرجة\nفيه وفق نظام وقواعد المنظمة العالمية للجواد العربي",
    'edition_title_en' => 'Twenty-Fourth Edition',
    'edition_year_en' => '2026',
    'introduction_title_en' => 'Introduction',
    'introduction_text_en' => '',
    'publication_note_en' => "The Ministry of Agriculture in the Syrian Arab Republic preserves this Stud Book and the authenticity of the horses registered in it in accordance with the rules and regulations of the World Arabian Horse Organization.",
    'introduction_image' => null
];

$bookSettings = $defaultBookSettings;

$settingsStmt = $pdo->query("
    SELECT *
    FROM pedigree_book_settings
    WHERE id = 1
    LIMIT 1
");

$savedSettings = $settingsStmt->fetch(PDO::FETCH_ASSOC);

if ($savedSettings) {
    $bookSettings = array_merge(
        $defaultBookSettings,
        $savedSettings
    );
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function arabicDigits(string $value): string
{
    return strtr($value, [
        '0' => '٠',
        '1' => '١',
        '2' => '٢',
        '3' => '٣',
        '4' => '٤',
        '5' => '٥',
        '6' => '٦',
        '7' => '٧',
        '8' => '٨',
        '9' => '٩',
    ]);
}

function splitIntroductionIntoPages(
    string $text,
    int $maxCharsPerPage = 1350
): array {
    $text = trim($text);

    if ($text === '') {
        return [''];
    }

    $paragraphs = preg_split("/\R{2,}/u", $text) ?: [$text];

    $pages = [];
    $current = '';

    foreach ($paragraphs as $paragraph) {
        $paragraph = trim($paragraph);

        if ($paragraph === '') {
            continue;
        }

        $candidate = $current === ''
            ? $paragraph
            : $current . "\n\n" . $paragraph;

        if (mb_strlen($candidate) <= $maxCharsPerPage) {
            $current = $candidate;
            continue;
        }

        if ($current !== '') {
            $pages[] = $current;
            $current = '';
        }

        if (mb_strlen($paragraph) <= $maxCharsPerPage) {
            $current = $paragraph;
            continue;
        }

        $words = preg_split('/\s+/u', $paragraph) ?: [];
        $part = '';

        foreach ($words as $word) {
            $test = $part === '' ? $word : $part . ' ' . $word;

            if (mb_strlen($test) <= $maxCharsPerPage) {
                $part = $test;
            } else {
                if ($part !== '') {
                    $pages[] = $part;
                }
                $part = $word;
            }
        }

        $current = $part;
    }

    if ($current !== '') {
        $pages[] = $current;
    }

    return $pages ?: [''];
}


function westernDigits(string $value): string
{
    return $value;
}

function splitTextIntoExactPages(
    string $text,
    int $pageCount
): array {
    $pageCount = max(1, $pageCount);
    $text = trim($text);

    if ($text === '') {
        return array_fill(0, $pageCount, '');
    }

    $words = preg_split('/\s+/u', $text) ?: [];
    $pages = array_fill(0, $pageCount, '');

    if (!$words) {
        return $pages;
    }

    $perPage = max(
        1,
        (int)ceil(count($words) / $pageCount)
    );

    for ($i = 0; $i < $pageCount; $i++) {
        $pages[$i] = trim(
            implode(
                ' ',
                array_slice(
                    $words,
                    $i * $perPage,
                    $perPage
                )
            )
        );
    }

    return $pages;
}

function horseColorEn(?string $color): string
{
    $color = trim((string)$color);

    $map = [
        'أشقر' => 'Chestnut',
        'كميت' => 'Bay',
        'أدهم' => 'Black',
        'أشهب' => 'Grey',
        'أبيض' => 'White',
        'أحمر' => 'Chestnut',
        'رمادي' => 'Grey',
    ];

    return $map[$color] ?? $color;
}

$tattooFrom = trim((string)($_GET['tattoo_from'] ?? ''));
$tattooTo   = trim((string)($_GET['tattoo_to'] ?? ''));
$generation = max(1, min(5, (int)($_GET['generation'] ?? 2)));

$isPdfRender = (($_GET['render_pdf'] ?? '') === '1');

$bookLang = strtolower(trim((string)($_GET['lang'] ?? 'en')));
if (!in_array($bookLang, ['en', 'ar'], true)) {
    $bookLang = 'en';
}
$isEnglishBook = ($bookLang === 'en');

if ($tattooFrom === '' && $tattooTo === '') {
    http_response_code(400);
    exit('يجب تحديد مجال أرقام الوشم أولاً.');
}

/* =========================================================
   الدراسة الإحصائية حسب مجال رقم الوشم
   القيم غير المتوفرة في قاعدة البيانات تظهر "-"
========================================================= */

function tableExists(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM information_schema.tables
        WHERE table_schema = DATABASE()
          AND table_name = ?
    ");
    $stmt->execute([$table]);

    return (int)$stmt->fetchColumn() > 0;
}

function columnExists(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM information_schema.columns
        WHERE table_schema = DATABASE()
          AND table_name = ?
          AND column_name = ?
    ");
    $stmt->execute([$table, $column]);

    return (int)$stmt->fetchColumn() > 0;
}

$tattooConditions = [];
$tattooParams = [];

if ($tattooFrom !== '') {
    $tattooConditions[] = "
        h.tattoo_number REGEXP '^[0-9]+$'
        AND CAST(h.tattoo_number AS UNSIGNED) >= :tattoo_from
    ";
    $tattooParams[':tattoo_from'] = (int)$tattooFrom;
}

if ($tattooTo !== '') {
    $tattooConditions[] = "
        h.tattoo_number REGEXP '^[0-9]+$'
        AND CAST(h.tattoo_number AS UNSIGNED) <= :tattoo_to
    ";
    $tattooParams[':tattoo_to'] = (int)$tattooTo;
}

$tattooWhere = $tattooConditions
    ? implode(' AND ', $tattooConditions)
    : '1=1';

/* المسجلة */
$registeredStmt = $pdo->prepare("
    SELECT
        COUNT(DISTINCT CASE WHEN h.gender = 'F' THEN h.id END) AS females,
        COUNT(DISTINCT CASE WHEN h.gender = 'M' THEN h.id END) AS males
    FROM horses h
    WHERE
        h.tattoo_number IS NOT NULL
        AND h.tattoo_number <> ''
        AND {$tattooWhere}
");

$registeredStmt->execute($tattooParams);
$registered = $registeredStmt->fetch(PDO::FETCH_ASSOC) ?: [];

/* المستوردة / المصدرة */
$importedFemales = null;
$importedMales = null;
$exportedFemales = null;
$exportedMales = null;

if (
    tableExists($pdo, 'import_export_operations')
    && tableExists($pdo, 'import_export_operation_horses')
) {
    $movementStmt = $pdo->prepare("
        SELECT
            COUNT(
                DISTINCT CASE
                    WHEN op.operation_type = 'IMPORT'
                     AND h.gender = 'F'
                    THEN h.id
                END
            ) AS imported_females,

            COUNT(
                DISTINCT CASE
                    WHEN op.operation_type = 'IMPORT'
                     AND h.gender = 'M'
                    THEN h.id
                END
            ) AS imported_males,

            COUNT(
                DISTINCT CASE
                    WHEN op.operation_type = 'EXPORT'
                     AND h.gender = 'F'
                    THEN h.id
                END
            ) AS exported_females,

            COUNT(
                DISTINCT CASE
                    WHEN op.operation_type = 'EXPORT'
                     AND h.gender = 'M'
                    THEN h.id
                END
            ) AS exported_males

        FROM horses h

        INNER JOIN import_export_operation_horses ioh
            ON ioh.horse_id = h.id

        INNER JOIN import_export_operations op
            ON op.id = ioh.operation_id

        WHERE
            h.tattoo_number IS NOT NULL
            AND h.tattoo_number <> ''
            AND {$tattooWhere}
    ");

    $movementStmt->execute($tattooParams);
    $movement = $movementStmt->fetch(PDO::FETCH_ASSOC) ?: [];

    $importedFemales = (int)($movement['imported_females'] ?? 0);
    $importedMales   = (int)($movement['imported_males'] ?? 0);
    $exportedFemales = (int)($movement['exported_females'] ?? 0);
    $exportedMales   = (int)($movement['exported_males'] ?? 0);
}

/* النافقة:
   نحاول تلقائياً اكتشاف طريقة تسجيل النفوق.
   إذا لم يوجد حقل مناسب تبقى القيمة null وتظهر "-".
*/
$deadFemales = null;
$deadMales = null;

$deathCondition = null;

if (columnExists($pdo, 'horses', 'death_date')) {
    $deathCondition = "h.death_date IS NOT NULL";
} elseif (columnExists($pdo, 'horses', 'is_deceased')) {
    $deathCondition = "h.is_deceased = 1";
} elseif (columnExists($pdo, 'horses', 'is_dead')) {
    $deathCondition = "h.is_dead = 1";
} elseif (columnExists($pdo, 'horses', 'status')) {
    $deathCondition = "UPPER(h.status) IN ('DEAD','DECEASED')";
}

if ($deathCondition !== null) {
    $deadStmt = $pdo->prepare("
        SELECT
            COUNT(DISTINCT CASE WHEN h.gender = 'F' THEN h.id END) AS females,
            COUNT(DISTINCT CASE WHEN h.gender = 'M' THEN h.id END) AS males
        FROM horses h
        WHERE
            h.tattoo_number IS NOT NULL
            AND h.tattoo_number <> ''
            AND {$tattooWhere}
            AND {$deathCondition}
    ");

    $deadStmt->execute($tattooParams);
    $dead = $deadStmt->fetch(PDO::FETCH_ASSOC) ?: [];

    $deadFemales = (int)($dead['females'] ?? 0);
    $deadMales   = (int)($dead['males'] ?? 0);
}

$statistics = [
    ['label' => 'الإناث المسجلة',    'value' => (int)($registered['females'] ?? 0)],
    ['label' => 'الذكور المسجلة',    'value' => (int)($registered['males'] ?? 0)],
    ['label' => 'الإناث المستوردة',  'value' => $importedFemales],
    ['label' => 'الذكور المستوردة',  'value' => $importedMales],
    ['label' => 'الإناث المصدرة',    'value' => $exportedFemales],
    ['label' => 'الذكور المصدرة',    'value' => $exportedMales],
    ['label' => 'الإناث النافقة',    'value' => $deadFemales],
    ['label' => 'الذكور النافقة',    'value' => $deadMales],
];

$statisticsEn = [
    ['label' => 'Registered Females', 'value' => (int)($registered['females'] ?? 0)],
    ['label' => 'Registered Males', 'value' => (int)($registered['males'] ?? 0)],
    ['label' => 'Imported Females', 'value' => $importedFemales],
    ['label' => 'Imported Males', 'value' => $importedMales],
    ['label' => 'Exported Females', 'value' => $exportedFemales],
    ['label' => 'Exported Males', 'value' => $exportedMales],
    ['label' => 'Deceased Females', 'value' => $deadFemales],
    ['label' => 'Deceased Males', 'value' => $deadMales],
];

$introductionImage =
    trim((string)($bookSettings['introduction_image'] ?? ''));

$introductionImageExists =
    $introductionImage !== ''
    && is_file(
        dirname((dirname(__DIR__,3) . '/pedigree'))
        . '/'
        . ltrim($introductionImage, '/')
    );

$introductionPages = splitIntroductionIntoPages(
    (string)$bookSettings['introduction_text'],
    $introductionImageExists
        ? 850
        : 1350
);

$introductionPageCount = count($introductionPages);

$introductionPagesEn = splitTextIntoExactPages(
    (string)($bookSettings['introduction_text_en'] ?? ''),
    $introductionPageCount
);


/* =========================================================
   التبويب حسب السلالات / الرسن
   الخيول ضمن نفس مجال أرقام الوشم المختار للكتاب
========================================================= */

$halterStmt = $pdo->prepare("
    SELECT
        h.id,
        h.arabic_name,
        h.english_name,
        h.tattoo_number,

        ha.id AS halter_id,
        ha.arabic_name AS halter_name,
        ha.english_name AS halter_name_en,

        father.arabic_name AS father_name,
        father.english_name AS father_name_en,
        father.tattoo_number AS father_tattoo_number,

        mother.arabic_name AS mother_name,
        mother.english_name AS mother_name_en,
        mother.tattoo_number AS mother_tattoo_number

    FROM horses h

    INNER JOIN halters ha
        ON ha.id = h.halter_id

    LEFT JOIN horses father
        ON father.id = h.father_horse_id

    LEFT JOIN horses mother
        ON mother.id = h.mother_horse_id

    WHERE
        h.tattoo_number IS NOT NULL
        AND h.tattoo_number <> ''
        AND {$tattooWhere}

    ORDER BY
        ha.arabic_name ASC,
        h.arabic_name ASC,
        CAST(h.tattoo_number AS UNSIGNED) ASC,
        h.id ASC
");

$halterStmt->execute($tattooParams);

$halterRows =
    $halterStmt->fetchAll(PDO::FETCH_ASSOC);

/*
 * نقسم بيانات الرسن إلى صفحات.
 * 22 خيل في الصفحة يعطي مساحة مريحة مع عنوان الرسن ورأس الجدول.
 */
$halterRowsPerPage = 22;

$halterPages = [];

if ($halterRows) {
    $halterPages = array_chunk(
        $halterRows,
        $halterRowsPerPage
    );
} else {
    $halterPages = [[]];
}

$halterPageCount =
    count($halterPages);


/* =========================================================
   التبويب الأبجدي للخيول
   حسب الاسم العربي وضمن مجال أرقام الوشم المختار
========================================================= */

$alphabeticalStmt = $pdo->prepare("
    SELECT
        h.id,
        h.arabic_name,
        h.english_name,
        h.tattoo_number

    FROM horses h

    WHERE
        h.arabic_name IS NOT NULL
        AND h.arabic_name <> ''
        AND h.tattoo_number IS NOT NULL
        AND h.tattoo_number <> ''
        AND {$tattooWhere}

    ORDER BY
        h.arabic_name COLLATE utf8mb4_unicode_ci ASC,
        CAST(h.tattoo_number AS UNSIGNED) ASC,
        h.id ASC
");

$alphabeticalStmt->execute($tattooParams);

$alphabeticalRows =
    $alphabeticalStmt->fetchAll(PDO::FETCH_ASSOC);

/*
 * مثل النموذج المرفق:
 * جدول فيه مجموعتان بالصف الواحد:
 * الاسم | الرقم || الاسم | الرقم
 *
 * 52 خيل في صفحة = 26 سطر تقريباً.
 */
$alphabeticalRowsPerPage = 52;

$alphabeticalPages = [];

if ($alphabeticalRows) {
    $alphabeticalPages = array_chunk(
        $alphabeticalRows,
        $alphabeticalRowsPerPage
    );
} else {
    $alphabeticalPages = [[]];
}

$alphabeticalPageCount =
    count($alphabeticalPages);


/* =========================================================
   الأفحل المسجلة وإنتاجها
   الفحل = خيل ذكر وله إنتاج (خيول father_horse_id = id)
   ضمن مجال أرقام الوشم المختار للكتاب
========================================================= */

/*
 * شرط مجال الوشم العام مكتوب باستخدام alias اسمه h.
 * في استعلام الأفحل alias الخيل الناتج هو child، لذلك نحوله هنا
 * حتى لا يحدث Unknown column h.tattoo_number.
 */
$stallionTattooWhere = str_replace(
    'h.tattoo_number',
    'child.tattoo_number',
    $tattooWhere
);

$stallionStmt = $pdo->prepare("
    SELECT
        sire.id AS sire_id,
        sire.arabic_name AS sire_name,
        sire.english_name AS sire_name_en,
        sire.tattoo_number AS sire_tattoo_number,
        sire.birth_date AS sire_birth_date,

        child.id AS child_id,
        child.arabic_name AS child_name,
        child.english_name AS child_name_en,
        child.tattoo_number AS child_tattoo_number,
        child.birth_date AS child_birth_date

    FROM horses sire

    INNER JOIN horses child
        ON child.father_horse_id = sire.id

    WHERE
        sire.gender = 'M'
        AND child.tattoo_number IS NOT NULL
        AND child.tattoo_number <> ''
        AND {$stallionTattooWhere}

    ORDER BY
        sire.arabic_name COLLATE utf8mb4_unicode_ci ASC,
        child.arabic_name COLLATE utf8mb4_unicode_ci ASC,
        CAST(child.tattoo_number AS UNSIGNED) ASC,
        child.id ASC
");

$stallionStmt->execute($tattooParams);

$stallionRows =
    $stallionStmt->fetchAll(PDO::FETCH_ASSOC);

/*
 * كل صفحة تقارب 22 سطر حتى يبقى الجدول مريحاً.
 */
$stallionRowsPerPage = 22;
$stallionPages = [];
$rowsPage = [];
$previousSire = null;
foreach ($stallionRows as $r) {
    $sire = (int)$r['sire_id'];
    $newGroup = ($sire !== $previousSire);
    if ($rowsPage && count($rowsPage) + ($newGroup ? 2 : 1) > $stallionRowsPerPage) {
        $stallionPages[] = $rowsPage;
        $rowsPage = [];
        $newGroup = true;
    }
    if ($newGroup) $rowsPage[] = ['_sire_header' => true] + $r;
    $rowsPage[] = $r;
    $previousSire = $sire;
}
if ($rowsPage) $stallionPages[] = $rowsPage;
if (!$stallionPages) $stallionPages = [[]];
$stallionPageCount = count($stallionPages);


/* =========================================================
   الاستيراد والتصدير
   لكل خيل ضمن مجال أرقام الوشم المختار:
   - رقم الوشم
   - اسم الخيل
   - الرسن
   - الجنس
   - اللون
   - تاريخ الميلاد
   - آخر تاريخ تصدير
   - المصدر
   - المستورد
   - دولة الاستيراد
========================================================= */

$countries = [
    'SY' => 'سوريا',
    'JO' => 'الأردن',
    'LB' => 'لبنان',
    'IQ' => 'العراق',
    'SA' => 'السعودية',
    'AE' => 'الإمارات',
    'QA' => 'قطر',
    'KW' => 'الكويت',
    'BH' => 'البحرين',
    'OM' => 'عمان',
    'EG' => 'مصر',
    'TR' => 'تركيا',
    'DE' => 'ألمانيا',
    'FR' => 'فرنسا',
    'GB' => 'بريطانيا',
    'IT' => 'إيطاليا',
    'ES' => 'إسبانيا',
    'NL' => 'هولندا',
    'BE' => 'بلجيكا',
    'AT' => 'النمسا',
    'CH' => 'سويسرا',
    'SE' => 'السويد',
    'US' => 'الولايات المتحدة',
    'CA' => 'كندا',
    'AU' => 'أستراليا',
];

$countriesEn = [
    'SY' => 'Syria',
    'JO' => 'Jordan',
    'LB' => 'Lebanon',
    'IQ' => 'Iraq',
    'SA' => 'Saudi Arabia',
    'AE' => 'United Arab Emirates',
    'QA' => 'Qatar',
    'KW' => 'Kuwait',
    'BH' => 'Bahrain',
    'OM' => 'Oman',
    'EG' => 'Egypt',
    'TR' => 'Turkey',
    'DE' => 'Germany',
    'FR' => 'France',
    'GB' => 'United Kingdom',
    'IT' => 'Italy',
    'ES' => 'Spain',
    'NL' => 'Netherlands',
    'BE' => 'Belgium',
    'AT' => 'Austria',
    'CH' => 'Switzerland',
    'SE' => 'Sweden',
    'US' => 'United States',
    'CA' => 'Canada',
    'AU' => 'Australia',
];

$importExportStmt = $pdo->prepare("
    SELECT
        h.id,
        h.arabic_name,
        h.english_name,
        h.tattoo_number,
        h.gender,
        h.color,
        h.birth_date,

        ha.arabic_name AS halter_name,
        ha.english_name AS halter_name_en,

        (
            SELECT op.operation_date
            FROM import_export_operation_horses ioh
            INNER JOIN import_export_operations op
                ON op.id = ioh.operation_id
            WHERE
                ioh.horse_id = h.id
                AND op.operation_type = 'EXPORT'
            ORDER BY
                op.operation_date DESC,
                op.id DESC
            LIMIT 1
        ) AS export_date,

        (
            SELECT COALESCE(
                NULLIF(p.arabic_name, ''),
                NULLIF(op.source_name, ''),
                NULLIF(op.counterparty_name, '')
            )
            FROM import_export_operation_horses ioh
            INNER JOIN import_export_operations op
                ON op.id = ioh.operation_id
            LEFT JOIN import_export_parties p
                ON p.id = op.party_id
            WHERE
                ioh.horse_id = h.id
                AND op.operation_type = 'EXPORT'
            ORDER BY
                op.operation_date DESC,
                op.id DESC
            LIMIT 1
        ) AS exporter_name,

        (
            SELECT COALESCE(
                NULLIF(p.arabic_name, ''),
                NULLIF(op.counterparty_name, '')
            )
            FROM import_export_operation_horses ioh
            INNER JOIN import_export_operations op
                ON op.id = ioh.operation_id
            LEFT JOIN import_export_parties p
                ON p.id = op.party_id
            WHERE
                ioh.horse_id = h.id
                AND op.operation_type = 'IMPORT'
            ORDER BY
                op.operation_date DESC,
                op.id DESC
            LIMIT 1
        ) AS importer_name,

        (
            SELECT op.country_code
            FROM import_export_operation_horses ioh
            INNER JOIN import_export_operations op
                ON op.id = ioh.operation_id
            WHERE
                ioh.horse_id = h.id
                AND op.operation_type = 'IMPORT'
            ORDER BY
                op.operation_date DESC,
                op.id DESC
            LIMIT 1
        ) AS import_country_code

    FROM horses h

    LEFT JOIN halters ha
        ON ha.id = h.halter_id

    WHERE
        h.tattoo_number IS NOT NULL
        AND h.tattoo_number <> ''
        AND {$tattooWhere}

        AND EXISTS (
            SELECT 1
            FROM import_export_operation_horses iohx
            INNER JOIN import_export_operations opx
                ON opx.id = iohx.operation_id
            WHERE iohx.horse_id = h.id
        )

    ORDER BY
        CAST(h.tattoo_number AS UNSIGNED) ASC,
        h.arabic_name COLLATE utf8mb4_unicode_ci ASC,
        h.id ASC
");

$importExportStmt->execute($tattooParams);

$importExportRows =
    $importExportStmt->fetchAll(PDO::FETCH_ASSOC);

$importExportRowsPerPage = 17;

$importExportPages = [];

if ($importExportRows) {
    $importExportPages = array_chunk(
        $importExportRows,
        $importExportRowsPerPage
    );
}

$hasImportExport = !empty($importExportRows);
$importExportPageCount =
    count($importExportPages);


/* =========================================================
   مخططات الأنساب - الجيل الرابع
   صفحة مستقلة لكل خيل ضمن مجال أرقام الوشم المختار
========================================================= */

$pedigreeRootStmt = $pdo->prepare("
    SELECT
        h.id,
        h.arabic_name,
        h.english_name,
        h.tattoo_number,
        h.gender,
        h.birth_date,
        h.color,
        h.father_horse_id,
        h.mother_horse_id,

        g.name_ar AS governorate_name,
        g.name_en AS governorate_name_en,
        ha.arabic_name AS halter_name,
        ha.english_name AS halter_name_en,
        o.arabic_name AS owner_name,
        o.english_name AS owner_name_en

    FROM horses h

    LEFT JOIN governorates g
        ON g.id = h.governorate_id

    LEFT JOIN halters ha
        ON ha.id = h.halter_id

    LEFT JOIN owners o
        ON o.id = h.current_owner_id

    WHERE
        h.tattoo_number IS NOT NULL
        AND h.tattoo_number <> ''
        AND {$tattooWhere}

    ORDER BY
        CAST(h.tattoo_number AS UNSIGNED) ASC,
        h.arabic_name COLLATE utf8mb4_unicode_ci ASC,
        h.id ASC
");

$pedigreeRootStmt->execute($tattooParams);

$pedigreeRoots =
    $pedigreeRootStmt->fetchAll(PDO::FETCH_ASSOC);

$pedigreeHorseMap = [];

foreach ($pedigreeRoots as $rootHorse) {
    $pedigreeHorseMap[(int)$rootHorse['id']] =
        $rootHorse;
}

/*
 * تحميل الأسلاف جيلاً بعد جيل حتى الجيل الرابع.
 * استعلام واحد لكل مستوى بدل استعلام لكل خيل.
 */
$currentAncestorIds = [];

foreach ($pedigreeRoots as $rootHorse) {

    if (!empty($rootHorse['father_horse_id'])) {
        $currentAncestorIds[] =
            (int)$rootHorse['father_horse_id'];
    }

    if (!empty($rootHorse['mother_horse_id'])) {
        $currentAncestorIds[] =
            (int)$rootHorse['mother_horse_id'];
    }
}

$currentAncestorIds =
    array_values(
        array_unique(
            array_filter($currentAncestorIds)
        )
    );

for ($ancestorLevel = 1; $ancestorLevel <= 4; $ancestorLevel++) {

    if (!$currentAncestorIds) {
        break;
    }

    $missingAncestorIds =
        array_values(
            array_filter(
                $currentAncestorIds,
                static fn(int $id): bool =>
                    !isset($pedigreeHorseMap[$id])
            )
        );

    if ($missingAncestorIds) {

        $placeholders =
            implode(
                ',',
                array_fill(
                    0,
                    count($missingAncestorIds),
                    '?'
                )
            );

        $ancestorStmt =
            $pdo->prepare("
                SELECT
                    id,
                    arabic_name,
                    english_name,
                    tattoo_number,
                    gender,
                    birth_date,
                    color,
                    father_horse_id,
                    mother_horse_id

                FROM horses

                WHERE id IN ($placeholders)
            ");

        $ancestorStmt->execute(
            $missingAncestorIds
        );

        foreach (
            $ancestorStmt->fetchAll(PDO::FETCH_ASSOC)
            as $ancestorHorse
        ) {
            $pedigreeHorseMap[
                (int)$ancestorHorse['id']
            ] = $ancestorHorse;
        }
    }

    $nextAncestorIds = [];

    foreach ($currentAncestorIds as $ancestorId) {

        $ancestorHorse =
            $pedigreeHorseMap[$ancestorId]
            ?? null;

        if (!$ancestorHorse) {
            continue;
        }

        if (!empty($ancestorHorse['father_horse_id'])) {
            $nextAncestorIds[] =
                (int)$ancestorHorse['father_horse_id'];
        }

        if (!empty($ancestorHorse['mother_horse_id'])) {
            $nextAncestorIds[] =
                (int)$ancestorHorse['mother_horse_id'];
        }
    }

    $currentAncestorIds =
        array_values(
            array_unique(
                array_filter($nextAncestorIds)
            )
        );
}

function buildBookPedigreeGenerations(
    array $rootHorse,
    array $horseMap,
    int $maxGeneration = 4
): array {

    $generations = [];
    $previous = [
        [
            'horse' => $rootHorse,
            'path' => ''
        ]
    ];

    for ($level = 1; $level <= $maxGeneration; $level++) {

        $current = [];

        foreach ($previous as $node) {

            $horse =
                $node['horse'];

            $father = null;
            $mother = null;

            if (
                $horse
                && !empty($horse['father_horse_id'])
            ) {
                $father =
                    $horseMap[
                        (int)$horse['father_horse_id']
                    ] ?? null;
            }

            if (
                $horse
                && !empty($horse['mother_horse_id'])
            ) {
                $mother =
                    $horseMap[
                        (int)$horse['mother_horse_id']
                    ] ?? null;
            }

            $current[] = [
                'horse' => $father,
                'path' => $node['path'] . 'F',
            ];

            $current[] = [
                'horse' => $mother,
                'path' => $node['path'] . 'M',
            ];
        }

        $generations[$level] = $current;
        $previous = $current;
    }

    return $generations;
}

$pedigreeChartCount =
    max(
        1,
        (int)ceil(count($pedigreeRoots) / 2)
    );


/* =========================================================
   ترقيم صفحات الكتاب تلقائياً
   عند إضافة صفحة جديدة لاحقاً، أضف مفتاحها هنا فقط.
========================================================= */

$pageStructure = [
    'cover',
    'blank_after_cover',
    'religious',
    'blank_after_religious',
    'publication',
    'blank_after_publication',
    'contents',
    'blank_after_contents',
];

for ($i = 1; $i <= $introductionPageCount; $i++) {
    $pageStructure[] = 'introduction_' . $i;
}

$pageStructure[] = 'blank_after_introduction';
$pageStructure[] = 'statistics';

/* صفحة فارغة بعد الدراسة الإحصائية */
$pageStructure[] = 'blank_after_statistics';

/* صفحة عنوان التبويب حسب السلالات */
$pageStructure[] = 'breeds_section';

/* صفحة فارغة بعد عنوان القسم */
$pageStructure[] = 'blank_after_breeds_section';

/* صفحات جداول الرسن */
for ($i = 1; $i <= $halterPageCount; $i++) {
    $pageStructure[] = 'halter_page_' . $i;
}

/* صفحة فارغة بعد انتهاء جداول الرسن */
$pageStructure[] = 'blank_after_halters';

/* صفحة عنوان التبويب الأبجدي */
$pageStructure[] = 'alphabetical_section';

/* صفحات جدول الخيول الأبجدي */
for ($i = 1; $i <= $alphabeticalPageCount; $i++) {
    $pageStructure[] = 'alphabetical_page_' . $i;
}

/* صفحة فارغة بعد انتهاء التبويب الأبجدي */
$pageStructure[] = 'blank_after_alphabetical';

/* صفحة عنوان الأفحل المسجلة وإنتاجها */
$pageStructure[] = 'stallions_section';

/* صفحات جدول الأفحل وإنتاجها */
for ($i = 1; $i <= $stallionPageCount; $i++) {
    $pageStructure[] = 'stallion_page_' . $i;
}

/* صفحة فارغة بعد الأفحل المسجلة وإنتاجها */
$pageStructure[] = 'blank_after_stallions';

/* صفحة عنوان الاستيراد والتصدير */
if ($hasImportExport) {
$pageStructure[] = 'import_export_section';

/* صفحات جدول الاستيراد والتصدير */
for ($i = 1; $i <= $importExportPageCount; $i++) {
    $pageStructure[] = 'import_export_page_' . $i;
}

/* صفحة فارغة بعد الاستيراد والتصدير */
$pageStructure[] = 'blank_after_import_export';
}

/* صفحة عنوان مخططات الأنساب */
$pageStructure[] = 'pedigree_charts_section';

/* صفحة مستقلة لكل خيل */
for ($i = 1; $i <= $pedigreeChartCount; $i++) {
    $pageStructure[] = 'pedigree_chart_' . $i;
}

$pageNumbers = [];

foreach ($pageStructure as $index => $pageKey) {
    $pageNumbers[$pageKey] = $index + 1;
}

$introductionFirstPage = $pageNumbers['introduction_1'];
$statisticsPage = $pageNumbers['statistics'];
$breedsSectionPage = $pageNumbers['breeds_section'];
$halterFirstPage = $pageNumbers['halter_page_1'];
$alphabeticalSectionPage = $pageNumbers['alphabetical_section'];
$alphabeticalFirstPage = $pageNumbers['alphabetical_page_1'];
$stallionsSectionPage = $pageNumbers['stallions_section'];
$stallionFirstPage = $pageNumbers['stallion_page_1'];
$importExportSectionPage = ($pageNumbers['import_export_section'] ?? null);
$importExportFirstPage = ($pageNumbers['import_export_page_1'] ?? null);
$pedigreeChartsSectionPage = $pageNumbers['pedigree_charts_section'];
$pedigreeChartsFirstPage = $pageNumbers['pedigree_chart_1'];

/*
 * لاحقاً عندما نضيف صفحات محتوى الكتاب الفعلية:
 * عدّل هذه القيم آلياً حسب عدد الصفحات الناتجة.
 *
 * حالياً الصفحات 1 - 7 هي الصفحات التمهيدية فقط.
 */
$toc = [
    [
        'title' => (string)$bookSettings['introduction_title'],
        'page' => $introductionFirstPage
    ],
    [
        'title' => 'الدراسة الإحصائية',
        'page' => $statisticsPage
    ],
    ['title' => 'التبويب حسب السلالات',   'page' => $breedsSectionPage],
    ['title' => 'التبويب الأبجدي',         'page' => $alphabeticalSectionPage],
    ['title' => 'الأفحل المسجلة وإنتاجها', 'page' => $stallionsSectionPage],
    ['title' => 'مخططات الأنساب',          'page' => $pedigreeChartsSectionPage],
];

$tocEn = [
    ['title' => (string)($bookSettings['introduction_title_en'] ?? 'Introduction'), 'page' => $introductionFirstPage],
    ['title' => 'Statistical Study', 'page' => $statisticsPage],
    ['title' => 'Classification by Strains', 'page' => $breedsSectionPage],
    ['title' => 'Alphabetical Index', 'page' => $alphabeticalSectionPage],
    ['title' => 'Registered Stallions and Their Progeny', 'page' => $stallionsSectionPage],
    ['title' => 'Pedigree Charts', 'page' => $pedigreeChartsSectionPage],
];

if ($hasImportExport) {
    array_splice($toc, count($toc)-1, 0, [['title'=>'الاستيراد والتصدير','page'=>$importExportSectionPage]]);
    array_splice($tocEn, count($tocEn)-1, 0, [['title'=>'Import and Export','page'=>$importExportSectionPage]]);
}
$rangeText = '';

if ($tattooFrom !== '' && $tattooTo !== '') {
    $rangeText = 'يغطي التسجيل من الرقم ('
        . arabicDigits($tattooFrom)
        . ' - '
        . arabicDigits($tattooTo)
        . ')';
} elseif ($tattooFrom !== '') {
    $rangeText = 'يغطي التسجيل ابتداءً من الرقم ('
        . arabicDigits($tattooFrom)
        . ')';
} else {
    $rangeText = 'يغطي التسجيل حتى الرقم ('
        . arabicDigits($tattooTo)
        . ')';
}

$rangeTextEn = '';

if ($tattooFrom !== '' && $tattooTo !== '') {
    $rangeTextEn = 'Registration covers tattoo numbers (' . $tattooFrom . ' - ' . $tattooTo . ')';
} elseif ($tattooFrom !== '') {
    $rangeTextEn = 'Registration starts from tattoo number (' . $tattooFrom . ')';
} else {
    $rangeTextEn = 'Registration covers up to tattoo number (' . $tattooTo . ')';
}

require dirname(__DIR__,2) . '/Views/pedigree/book_print.php';
