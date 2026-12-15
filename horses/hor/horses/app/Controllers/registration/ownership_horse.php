<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/registration') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'REGISTRATION_DEPARTMENT']);
require (dirname(__DIR__,3) . '/registration') . '/../db.php';

header('Content-Type: application/json; charset=UTF-8');

function jsonResponse(array $data, int $status = 200): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$sampleNumber = trim((string)($_GET['sample_number'] ?? ''));
if ($sampleNumber === '') {
    jsonResponse(['ok'=>false,'message'=>'رقم العينة مطلوب.'], 422);
}

$stmt = $pdo->prepare("
    SELECT
        h.id,
        h.arabic_name,
        h.english_name,
        h.tattoo_number,
        h.current_owner_id,
        h.color,
        h.birth_date,
        h.governorate_id,
        s.sample_number,
        o.arabic_name AS owner_name,
        o.english_name AS owner_name_en,
        g.name_ar AS governorate_name,

        father.arabic_name AS father_name,
        father.tattoo_number AS father_tattoo,
        fs.sample_number AS father_sample,

        mother.arabic_name AS mother_name,
        mother.tattoo_number AS mother_tattoo,
        ms.sample_number AS mother_sample,

        (
            SELECT oh.ownership_date
            FROM horse_ownership_history oh
            WHERE oh.horse_id = h.id
            ORDER BY oh.ownership_date DESC, oh.id DESC
            LIMIT 1
        ) AS current_ownership_date

    FROM horses h
    INNER JOIN samples s
        ON s.id = h.current_sample_id
    LEFT JOIN owners o
        ON o.id = h.current_owner_id
    LEFT JOIN governorates g
        ON g.id = h.governorate_id

    LEFT JOIN horses father
        ON father.id = h.father_horse_id
    LEFT JOIN samples fs
        ON fs.id = father.current_sample_id

    LEFT JOIN horses mother
        ON mother.id = h.mother_horse_id
    LEFT JOIN samples ms
        ON ms.id = mother.current_sample_id

    WHERE s.sample_number = ?
    LIMIT 1
");
$stmt->execute([$sampleNumber]);
$horse = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$horse) {
    jsonResponse(['ok'=>false,'message'=>'لم يتم العثور على خيل بهذا رقم العينة.'], 404);
}

function parentDisplay(?string $name, ?string $tattoo, ?string $sample): string {
    $parts = [];
    if ($name) $parts[] = $name;
    $parts[] = 'وشم: ' . ($tattoo ?: '—');
    $parts[] = 'عينة: ' . ($sample ?: '—');
    return implode(' | ', $parts);
}

jsonResponse([
    'ok'=>true,
    'horse'=>[
        'id'=>(int)$horse['id'],
        'arabic_name'=>$horse['arabic_name'],
        'english_name'=>$horse['english_name'],
        'sample_number'=>$horse['sample_number'],
        'tattoo_number'=>$horse['tattoo_number'],
        'current_owner_id'=>$horse['current_owner_id'] ? (int)$horse['current_owner_id'] : null,
        'owner_name'=>$horse['owner_name'] ?: 'لا يوجد مالك مسجل',
        'owner_name_en'=>$horse['owner_name_en'],
        'color'=>$horse['color'],
        'birth_date'=>$horse['birth_date'],
        'governorate_id'=>$horse['governorate_id'] ? (int)$horse['governorate_id'] : null,
        'governorate_name'=>$horse['governorate_name'],
        'current_ownership_date'=>$horse['current_ownership_date'],
        'father'=>[
            'name'=>$horse['father_name'],
            'tattoo_number'=>$horse['father_tattoo'],
            'sample_number'=>$horse['father_sample']
        ],
        'mother'=>[
            'name'=>$horse['mother_name'],
            'tattoo_number'=>$horse['mother_tattoo'],
            'sample_number'=>$horse['mother_sample']
        ],
        'father_display'=>parentDisplay($horse['father_name'],$horse['father_tattoo'],$horse['father_sample']),
        'mother_display'=>parentDisplay($horse['mother_name'],$horse['mother_tattoo'],$horse['mother_sample'])
    ]
]);
