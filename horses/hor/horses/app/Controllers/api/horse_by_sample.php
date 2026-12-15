<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/api') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'SAMPLES_DEPARTMENT', 'REGISTRATION_DEPARTMENT']);
require (dirname(__DIR__,3) . '/api') . '/../db.php';

header('Content-Type: application/json; charset=utf-8');

$sampleNumber = trim((string)($_GET['sample_number'] ?? ''));
$parentType = trim((string)($_GET['parent_type'] ?? ''));

if ($sampleNumber === '' || !in_array($parentType, ['father','mother'], true)) {
    http_response_code(422);
    echo json_encode(['ok'=>false,'message'=>'بيانات البحث غير مكتملة.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = $pdo->prepare("
    SELECT
        h.id,
        h.arabic_name,
        h.english_name,
        h.gender,
        h.birth_date,
        h.color,
        h.governorate_id,
        h.tattoo_number,
        h.current_owner_id,
        h.halter_id,
        h.breeder_id,
        o.arabic_name AS owner_name_ar,
        ha.arabic_name AS halter_name_ar,
        b.arabic_name AS breeder_name_ar,
        g.name_ar AS governorate_name_ar,
        s.sample_number,
        s.lab_number
    FROM samples s
    INNER JOIN horses h ON h.id = s.horse_id
    LEFT JOIN owners o ON o.id = h.current_owner_id
    LEFT JOIN halters ha ON ha.id = h.halter_id
    LEFT JOIN breeders b ON b.id = h.breeder_id
    LEFT JOIN governorates g ON g.id = h.governorate_id
    WHERE TRIM(s.sample_number) = TRIM(?)
    LIMIT 1
");
$stmt->execute([$sampleNumber]);
$horse = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$horse) {
    http_response_code(404);
    echo json_encode(['ok'=>false,'message'=>'لم يتم العثور على خيل مرتبط برقم العينة.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$expected = $parentType === 'father' ? 'M' : 'F';
if ($horse['gender'] !== $expected) {
    http_response_code(422);
    echo json_encode([
        'ok'=>false,
        'message'=>$parentType === 'father'
            ? 'العينة لا تخص خيلاً ذكراً، لذلك لا يمكن اختيارها كأب.'
            : 'العينة لا تخص خيلاً أنثى، لذلك لا يمكن اختيارها كأم.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    'ok'=>true,
    'horse'=>[
        'id'=>(int)$horse['id'],
        'arabic_name'=>$horse['arabic_name'],
        'english_name'=>$horse['english_name'],
        'birth_date'=>$horse['birth_date'],
        'color'=>$horse['color'],
        'governorate_id'=>$horse['governorate_id'] ? (int)$horse['governorate_id'] : null,
        'governorate_name_ar'=>$horse['governorate_name_ar'],
        'tattoo_number'=>$horse['tattoo_number'],
        'sample_number'=>$horse['sample_number'],
        'lab_number'=>$horse['lab_number'],
        'owner_id'=>$horse['current_owner_id'] ? (int)$horse['current_owner_id'] : null,
        'owner_name_ar'=>$horse['owner_name_ar'],
        'halter_id'=>$horse['halter_id'] ? (int)$horse['halter_id'] : null,
        'halter_name_ar'=>$horse['halter_name_ar'],
        'breeder_id'=>$horse['breeder_id'] ? (int)$horse['breeder_id'] : null,
        'breeder_name_ar'=>$horse['breeder_name_ar']
    ]
], JSON_UNESCAPED_UNICODE);
