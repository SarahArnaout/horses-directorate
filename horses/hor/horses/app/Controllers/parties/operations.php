<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/parties') . '/../includes/auth_check.php';
requireRole(['ADMIN','IMPORT_EXPORT_DEPARTMENT']);
require (dirname(__DIR__,3) . '/parties') . '/../db.php';

$activePage = 'import-export-operations';

function e(?string $v): string {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

$countries = [
    'SY'=>'سوريا','JO'=>'الأردن','LB'=>'لبنان','IQ'=>'العراق','SA'=>'السعودية','AE'=>'الإمارات',
    'QA'=>'قطر','KW'=>'الكويت','BH'=>'البحرين','OM'=>'عمان','EG'=>'مصر','TR'=>'تركيا',
    'DE'=>'ألمانيا','FR'=>'فرنسا','GB'=>'بريطانيا','IT'=>'إيطاليا','ES'=>'إسبانيا',
    'NL'=>'هولندا','BE'=>'بلجيكا','AT'=>'النمسا','CH'=>'سويسرا','SE'=>'السويد',
    'US'=>'الولايات المتحدة','CA'=>'كندا','AU'=>'أستراليا'
];

$type = trim((string)($_GET['type'] ?? ''));
$search = trim((string)($_GET['search'] ?? ''));
$dateFrom = trim((string)($_GET['date_from'] ?? ''));
$dateTo = trim((string)($_GET['date_to'] ?? ''));
$countryCode = trim((string)($_GET['country_code'] ?? ''));

$where = [];
$params = [];

if (in_array($type, ['IMPORT','EXPORT'], true)) {
    $where[] = 'op.operation_type = ?';
    $params[] = $type;
}

if ($search !== '') {
    $where[] = '(
        p.arabic_name LIKE ?
        OR p.english_name LIKE ?
        OR op.counterparty_name LIKE ?
        OR h.arabic_name LIKE ?
        OR h.english_name LIKE ?
        OR s.sample_number LIKE ?
    )';

    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like, $like, $like, $like);
}

if ($dateFrom !== '') {
    $where[] = 'op.operation_date >= ?';
    $params[] = $dateFrom;
}

if ($dateTo !== '') {
    $where[] = 'op.operation_date <= ?';
    $params[] = $dateTo;
}

if ($countryCode !== '' && isset($countries[$countryCode])) {
    $where[] = 'op.country_code = ?';
    $params[] = $countryCode;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$joins = "
    INNER JOIN import_export_parties p
        ON p.id = op.party_id

    LEFT JOIN users u
        ON u.id = op.created_by

    LEFT JOIN import_export_operation_horses ioh
        ON ioh.operation_id = op.id

    LEFT JOIN horses h
        ON h.id = ioh.horse_id

    LEFT JOIN samples s
        ON s.id = h.current_sample_id
";

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));

$countStmt = $pdo->prepare("
    SELECT COUNT(DISTINCT op.id)
    FROM import_export_operations op
    $joins
    $whereSql
");
$countStmt->execute($params);

$totalFiltered = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalFiltered / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("
    SELECT
        op.id,
        op.operation_type,
        op.counterparty_name,
        op.country_code,
        op.operation_date,
        op.notes,
        op.created_at,

        p.arabic_name AS party_name,
        p.english_name AS party_name_en,

        u.full_name AS created_by_name,

        GROUP_CONCAT(
            DISTINCT h.arabic_name
            ORDER BY h.id
            SEPARATOR ' | '
        ) AS horse_names,

        GROUP_CONCAT(
    DISTINCT h.tattoo_number
    ORDER BY h.id
    SEPARATOR ' | '
) AS tattoo_numbers,

        COUNT(DISTINCT h.id) AS horses_count

    FROM import_export_operations op

    $joins

    $whereSql

    GROUP BY
        op.id,
        op.operation_type,
        op.counterparty_name,
        op.country_code,
        op.operation_date,
        op.notes,
        op.created_at,
        p.arabic_name,
        p.english_name,
        u.full_name

    ORDER BY op.id DESC

    LIMIT $perPage
    OFFSET $offset
");
$stmt->execute($params);
$rows = $stmt->fetchAll();

function pageUrl(int $page): string {
    $query = $_GET;
    $query['page'] = $page;
    return BASE_URL . '/parties/operations.php?' . http_build_query($query);
}

$fromRow = $totalFiltered > 0 ? $offset + 1 : 0;
$toRow = min($offset + $perPage, $totalFiltered);
require dirname(__DIR__,2) . '/Views/parties/operations.php';
