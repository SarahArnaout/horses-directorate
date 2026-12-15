<?php

declare(strict_types=1);

require (dirname(__DIR__,3) . '/registration') . '/../includes/auth_check.php';

requireRole([
    'ADMIN',
    'REGISTRATION_DEPARTMENT',
]);

require (dirname(__DIR__,3) . '/registration') . '/../db.php';


/*
|--------------------------------------------------------------------------
| إعدادات الصفحة
|--------------------------------------------------------------------------
*/

$activePage = 'stables';


/*
|--------------------------------------------------------------------------
| دالة الحماية عند الطباعة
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


/*
|--------------------------------------------------------------------------
| البحث
|--------------------------------------------------------------------------
*/

$search = trim((string) ($_GET['search'] ?? ''));

$where  = '';
$params = [];

if ($search !== '') {

    $where = '
        WHERE
            os.trade_name LIKE ?
            OR os.location LIKE ?
            OR o.arabic_name LIKE ?
            OR o.english_name LIKE ?
    ';

    $like = '%' . $search . '%';

    $params = [
        $like,
        $like,
        $like,
        $like,
    ];
}


/*
|--------------------------------------------------------------------------
| جلب الإسطبلات
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare(
    "
        SELECT
            os.id,
            os.owner_id,
            os.trade_name,
            os.location,
            os.seal_image,

            o.arabic_name AS owner_name_ar,
            o.english_name AS owner_name_en,

            COUNT(h.id) AS horses_count

        FROM owner_stables os

        INNER JOIN owners o
            ON o.id = os.owner_id

        LEFT JOIN horses h
            ON h.stable_id = os.id

        $where

        GROUP BY
            os.id,
            os.owner_id,
            os.trade_name,
            os.location,
            os.seal_image,
            o.arabic_name,
            o.english_name

        ORDER BY
            o.arabic_name,
            os.trade_name,
            os.id
    "
);

$stmt->execute($params);

$stables = $stmt->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| جلب الخيول الخاصة بكل إسطبل
|--------------------------------------------------------------------------
*/

$horsesByStable = [];

if ($stables) {

    $stableIds = array_map(
        fn(array $stable): int => (int) $stable['id'],
        $stables
    );

    $placeholders = implode(
        ',',
        array_fill(0, count($stableIds), '?')
    );

    $horsesStmt = $pdo->prepare(
        "
            SELECT
                h.id,
                h.stable_id,
                h.arabic_name,
                h.english_name,
                h.tattoo_number,
                h.gender,
                h.color,

                s.sample_number,
                s.lab_number

            FROM horses h

            LEFT JOIN samples s
                ON s.id = h.current_sample_id

            WHERE h.stable_id IN ($placeholders)

            ORDER BY
                h.arabic_name,
                h.id
        "
    );

    $horsesStmt->execute($stableIds);

    $horseRows = $horsesStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($horseRows as $horse) {

        $stableId = (int) $horse['stable_id'];

        $horsesByStable[$stableId][] = $horse;
    }
}

require dirname(__DIR__,2) . '/Views/registration/stables.php';
