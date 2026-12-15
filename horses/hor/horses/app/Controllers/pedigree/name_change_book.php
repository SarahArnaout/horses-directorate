<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/pedigree') . '/../includes/auth_check.php';
requireRole(['ADMIN','PEDIGREE_DEPARTMENT']);
require (dirname(__DIR__,3) . '/pedigree') . '/../db.php';

$activePage = 'name-change-book';

function e(?string $v): string {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

$sampleFrom = trim((string)($_GET['sample_from'] ?? ''));
$sampleTo   = trim((string)($_GET['sample_to'] ?? ''));
$tattooFrom = trim((string)($_GET['tattoo_from'] ?? ''));
$tattooTo   = trim((string)($_GET['tattoo_to'] ?? ''));

$searched = ($sampleFrom !== '' || $sampleTo !== '' || $tattooFrom !== '' || $tattooTo !== '');
$rows = [];
$error = '';

function addRange(array &$where, array &$params, string $column, string $from, string $to, string $prefix): void {
    if ($from === '' && $to === '') return;
    // A single boundary is an exact identifier search.
    if ($from === '') $from = $to;
    if ($to === '') $to = $from;

    if (ctype_digit($from) && ctype_digit($to)) {
        $where[] = "CAST($column AS UNSIGNED) BETWEEN :{$prefix}_from_n AND :{$prefix}_to_n";
        $params[":{$prefix}_from_n"] = (int)$from;
        $params[":{$prefix}_to_n"] = (int)$to;
    } else {
        $where[] = "$column BETWEEN :{$prefix}_from AND :{$prefix}_to";
        $params[":{$prefix}_from"] = $from;
        $params[":{$prefix}_to"] = $to;
    }
}

if ($searched) {
    try {
        $where = [];
        $params = [];

        addRange($where, $params, 's.sample_number', $sampleFrom, $sampleTo, 'sample');
        addRange($where, $params, 'hnc.tattoo_number', $tattooFrom, $tattooTo, 'tattoo');

        if (!$where) {
            throw new RuntimeException('أدخل نطاق العينة أو نطاق الوشم.');
        }

        // في كتاب تغييرات الأسماء نعرض فقط السجل الذي تغيّر فيه الاسم فعلياً.
        $where[] = "(
            COALESCE(TRIM(hnc.old_arabic_name), '') <> COALESCE(TRIM(hnc.new_arabic_name), '')
            OR
            COALESCE(TRIM(hnc.old_english_name), '') <> COALESCE(TRIM(hnc.new_english_name), '')
        )";

        $sql = "
            SELECT
                hnc.id,
                hnc.horse_id,
                hnc.tattoo_number,
                hnc.old_arabic_name,
                hnc.new_arabic_name,
                hnc.old_english_name,
                hnc.new_english_name,
                hnc.request_date,
                hnc.official_book_number,
                hnc.created_at,
                s.sample_number,
                s.lab_number
            FROM horse_name_changes hnc
            INNER JOIN horses h ON h.id = hnc.horse_id
            LEFT JOIN samples s ON s.id = h.current_sample_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY
                CASE WHEN s.sample_number REGEXP '^[0-9]+$' THEN CAST(s.sample_number AS UNSIGNED) ELSE 999999999 END,
                s.sample_number ASC,
                CASE WHEN hnc.tattoo_number REGEXP '^[0-9]+$' THEN CAST(hnc.tattoo_number AS UNSIGNED) ELSE 999999999 END,
                hnc.tattoo_number ASC,
                hnc.id ASC
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $ex) {
        $error = 'تعذر تحميل سجل تغيير الأسماء.'; error_log('Horses name change report failed: '.get_class($ex));
    }
}

require dirname(__DIR__,2) . '/Views/pedigree/name_change_book.php';
