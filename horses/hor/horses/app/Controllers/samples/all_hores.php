<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/samples') . '/../includes/auth_check.php';

requireRole([
    'ADMIN',
    'SAMPLES_DEPARTMENT'
]);

require (dirname(__DIR__,3) . '/samples') . '/../db.php';

$activePage = 'samples';

/* =========================================================
   HELPERS
========================================================= */

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

function genderText(?string $gender): string
{
    return $gender === 'M'
        ? 'ذكر'
        : ($gender === 'F' ? 'أنثى' : '—');
}

/* =========================================================
   FILTERS
========================================================= */





$gender =
    trim((string)($_GET['gender'] ?? ''));







/* =========================================================
   PAGINATION
========================================================= */

$perPage = 10;

$page =
    max(
        1,
        (int)($_GET['page'] ?? 1)
    );


/* =========================================================
   WHERE
========================================================= */

$where = [];
$params = [];


require_once (dirname(__DIR__,3) . '/samples') . '/../includes/components/horse-search/search.php';
$horseSearchMode = 'samples';
horseSearchApply($horseSearchMode, $where, $params);

$whereSql =
    $where
        ? ' WHERE ' . implode(' AND ', $where)
        : '';


/* =========================================================
   JOINS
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


/* =========================================================
   TOTAL FILTERED ROWS
========================================================= */

$countStmt =
    $pdo->prepare("
        SELECT COUNT(DISTINCT h.id)
        FROM horses h
        $joins
        $whereSql
    ");

$countStmt->execute($params);

$totalFiltered =
    (int)$countStmt->fetchColumn();


$totalPages =
    max(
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


/* =========================================================
   MAIN DATA QUERY
========================================================= */

$sql = "
    SELECT
        h.id,
        h.parcel_number,
        h.arabic_name,
        h.english_name,
        h.gender,
        h.birth_date,
        h.color,
        h.horse_type,
        h.tattoo_number,
        h.tattoo_status,
        h.ueln,
        h.notes AS horse_notes,

        s.sample_number,
        s.lab_number,
        s.laboratory_result,
        s.notes AS sample_notes,

        g.name_ar AS governorate_name,
        g.name_en AS governorate_name_en,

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
        h.mother_sample_number,

        h.created_at,
        h.updated_at

    FROM horses h

    $joins

    $whereSql

    ORDER BY h.id DESC

    LIMIT $perPage
    OFFSET $offset
";

$stmt =
    $pdo->prepare($sql);

$stmt->execute($params);

$horses =
    $stmt->fetchAll();


/* =========================================================
   EXPORT ALL FILTERED ROWS
========================================================= */

if (
    ($_GET['export'] ?? '')
    === 'excel'
) {

    $exportSql = "
        SELECT
            h.id,
            h.arabic_name,
            h.english_name,
            s.sample_number,
            h.tattoo_number,
            h.parcel_number,
            h.gender,
            h.birth_date,
            h.color,
            h.horse_type,
            g.name_ar AS governorate_name,
            o.arabic_name AS owner_name,
            b.arabic_name AS breeder_name,
            ha.arabic_name AS halter_name,
            father.arabic_name AS father_name,
            h.father_sample_number,
            mother.arabic_name AS mother_name,
            h.mother_sample_number,
            h.notes
        FROM horses h
        $joins
        $whereSql
        ORDER BY h.id DESC
    ";

    $exportStmt =
        $pdo->prepare($exportSql);

    $exportStmt->execute($params);

    $exportRows =
        $exportStmt->fetchAll();


    $filename =
        'horses_'
        . date('Y-m-d_H-i')
        . '.csv';


    header(
        'Content-Type: text/csv; charset=UTF-8'
    );

    header(
        'Content-Disposition: attachment; filename="'
        . $filename
        . '"'
    );

    header('Pragma: no-cache');
    header('Expires: 0');


    $output =
        fopen(
            'php://output',
            'w'
        );


    fwrite(
        $output,
        "\xEF\xBB\xBF"
    );


    fputcsv(
        $output,
        [
            '#',
            'اسم الخيل بالعربي',
            'اسم الخيل بالإنكليزي',
            'رقم العينة',
            'رقم الوشم',
            'رقم الطرد',
            'الجنس',
            'تاريخ الميلاد',
            'اللون',
            'النوع',
            'المحافظة',
            'المالك',
            'المولد',
            'الرسن',
            'الأب',
            'رقم عينة الأب',
            'الأم',
            'رقم عينة الأم',
            'الملاحظات'
        ]
    );


    foreach ($exportRows as $horse) {

        fputcsv(
            $output,
            [
                $horse['id'],
                $horse['arabic_name'],
                $horse['english_name'],
                $horse['sample_number'],
                $horse['tattoo_number'],
                $horse['parcel_number'],
                genderText($horse['gender']),
                $horse['birth_date'],
                $horse['color'],
                $horse['horse_type'],
                $horse['governorate_name'],
                $horse['owner_name'],
                $horse['breeder_name'],
                $horse['halter_name'],
                $horse['father_name'],
                $horse['father_sample_number'],
                $horse['mother_name'],
                $horse['mother_sample_number'],
                $horse['notes']
            ]
        );
    }


    fclose($output);

    exit;
}


/* =========================================================
   FILTER LISTS
========================================================= */

$governorates =
    $pdo
        ->query("
            SELECT id, name_ar
            FROM governorates
            ORDER BY name_ar
        ")
        ->fetchAll();


$owners =
    $pdo
        ->query("
            SELECT id, arabic_name
            FROM owners
            ORDER BY arabic_name
        ")
        ->fetchAll();


$halters =
    $pdo
        ->query("
            SELECT id, arabic_name
            FROM halters
            ORDER BY arabic_name
        ")
        ->fetchAll();


/* =========================================================
   STATISTICS
========================================================= */

$totalHorses =
    (int)$pdo
        ->query("
            SELECT COUNT(*)
            FROM horses
        ")
        ->fetchColumn();


$totalMales =
    (int)$pdo
        ->query("
            SELECT COUNT(*)
            FROM horses
            WHERE gender = 'M'
        ")
        ->fetchColumn();


$totalFemales =
    (int)$pdo
        ->query("
            SELECT COUNT(*)
            FROM horses
            WHERE gender = 'F'
        ")
        ->fetchColumn();


/* =========================================================
   URL HELPERS
========================================================= */

function pageUrl(int $targetPage): string
{
    $query = $_GET;

    unset(
        $query['export']
    );

    $query['page'] =
        $targetPage;

    return
        BASE_URL
        . '/samples/all_hores.php?'
        . http_build_query($query);
}


$exportParams =
    $_GET;

unset(
    $exportParams['page']
);

$exportParams['export'] =
    'excel';


$exportUrl =
    BASE_URL
    . '/samples/all_hores.php?'
    . http_build_query(
        $exportParams
    );


$printParams =
    $_GET;

unset(
    $printParams['export'],
    $printParams['page']
);


$printUrl =
    BASE_URL
    . '/samples/print_lab_request.php?'
    . http_build_query(
        $printParams
    );


$fromRow =
    $totalFiltered > 0
        ? $offset + 1
        : 0;


$toRow =
    min(
        $offset + $perPage,
        $totalFiltered
    );

require dirname(__DIR__,2) . '/Views/samples/all_hores.php';
