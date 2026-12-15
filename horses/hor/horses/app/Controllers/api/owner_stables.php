<?php
declare(strict_types=1);
require (dirname(__DIR__,3) . '/api') . '/../includes/auth_check.php';
requireRole(['ADMIN','REGISTRATION_DEPARTMENT']);
require (dirname(__DIR__,3) . '/api') . '/../db.php';

header('Content-Type: application/json; charset=utf-8');

$ownerId = (int)($_GET['owner_id'] ?? 0);
if ($ownerId <= 0) {
    http_response_code(422);
    echo json_encode(['ok'=>false,'message'=>'المالك غير صحيح.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = $pdo->prepare("
    SELECT id, owner_id, trade_name, location
    FROM owner_stables
    WHERE owner_id = ?
    ORDER BY trade_name ASC, id ASC
");
$stmt->execute([$ownerId]);

echo json_encode([
    'ok'=>true,
    'stables'=>$stmt->fetchAll(PDO::FETCH_ASSOC)
], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
