<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/pedigree') . '/../includes/auth_check.php';
requireRole(['ADMIN','PEDIGREE_DEPARTMENT']);
require (dirname(__DIR__,3) . '/pedigree') . '/../db.php';

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$sampleFrom = trim((string)($_GET['sample_from'] ?? ''));
$sampleTo   = trim((string)($_GET['sample_to'] ?? ''));
$tattooFrom = trim((string)($_GET['tattoo_from'] ?? ''));
$tattooTo   = trim((string)($_GET['tattoo_to'] ?? ''));

$where = [];
$params = [];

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

try {
    addRange($where, $params, 's.sample_number', $sampleFrom, $sampleTo, 'sample');
    addRange($where, $params, 'hnc.tattoo_number', $tattooFrom, $tattooTo, 'tattoo');

    if (!$where) {
        throw new RuntimeException('لم يتم تحديد نطاق للطباعة.');
    }

    // فقط تغييرات الاسم الحقيقية، بدون السجلات التي الاسم فيها قبل وبعد نفسه.
    $where[] = "(
        COALESCE(TRIM(hnc.old_arabic_name), '') <> COALESCE(TRIM(hnc.new_arabic_name), '')
        OR COALESCE(TRIM(hnc.old_english_name), '') <> COALESCE(TRIM(hnc.new_english_name), '')
    )";

    $stmt = $pdo->prepare("
        SELECT
            hnc.id,
            hnc.old_english_name,
            hnc.new_english_name,
            hnc.old_arabic_name,
            hnc.new_arabic_name,
            hnc.tattoo_number,
            s.sample_number,
            s.lab_number
        FROM horse_name_changes hnc
        INNER JOIN horses h ON h.id = hnc.horse_id
        LEFT JOIN samples s ON s.id = h.current_sample_id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY
            CASE WHEN s.sample_number REGEXP '^[0-9]+$'
                 THEN CAST(s.sample_number AS UNSIGNED) ELSE 999999999 END,
            s.sample_number,
            hnc.id
    ");
    $stmt->execute($params);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $ex) {
    http_response_code(400);
    error_log('Horses name change print failed: '.get_class($ex)); exit('تعذر إعداد التقرير للطباعة.');
}

require dirname(__DIR__,2) . '/Views/pedigree/print_name_change_book.php';
