<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/samples') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'SAMPLES_DEPARTMENT']);
require (dirname(__DIR__,3) . '/samples') . '/../db.php';

$activePage = 'excluded';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function resultText(?string $result): string
{
    return match ($result) {
        'MOTHER_EXCLUDED' => 'مستبعد الأم',
        'FATHER_EXCLUDED' => 'مستبعد الأب',
        'BOTH_PARENTS_EXCLUDED' => 'مستبعد الطرفين',
        default => $result ?? ''
    };
}

function resultClass(?string $result): string
{
    return match ($result) {
        'BOTH_PARENTS_EXCLUDED' => 'danger-strong',
        'MOTHER_EXCLUDED', 'FATHER_EXCLUDED' => 'danger',
        default => 'warning'
    };
}

/* =========================================================
   AJAX: REPLACE PARENT SAMPLE
========================================================= */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'replace_parent_sample'
) {
    header('Content-Type: application/json; charset=utf-8');

    try {
        if(!\Horses\Core\Session::validToken($_POST['csrf_token']??null))throw new RuntimeException('انتهت صلاحية الجلسة.');
        foreach(['horse_id','parent_type','new_sample_number','reason'] as $field)if(isset($_POST[$field])&&!is_string($_POST[$field]))throw new RuntimeException('بيانات غير صحيحة.');
        $horseId=(int)($_POST['horse_id']??0);$type=trim((string)($_POST['parent_type']??''));$number=trim((string)($_POST['new_sample_number']??''));$reason=trim((string)($_POST['reason']??''));
        $pdo->beginTransaction();$service=new \Horses\Services\ParentReplacementService($pdo);[$old,$new]=$service->prepare($horseId,$type,$number,$reason);$service->assertNoPending($horseId);
        $admin=$currentUser['role_code']==='ADMIN';if($admin)$service->apply($horseId,(int)$currentUser['id'],$old,$new);
        $service->audit('REPLACE_PARENT_SAMPLE',$horseId,(int)$currentUser['id'],$old,$new);$auditId=(int)$pdo->lastInsertId();
        $q=$pdo->prepare('SELECT status FROM approval_requests WHERE audit_log_id=?');$q->execute([$auditId]);if($q->fetchColumn()!==($admin?'APPROVED':'PENDING'))throw new RuntimeException('تعذر إنشاء سجل الموافقة.');
        $pdo->commit();echo json_encode(['ok'=>true,'pending'=>!$admin,'message'=>$admin?'تم استبدال العينة وفتح دورة اختبار جديدة دون تغيير الملكية.':'تم إرسال طلب الاستبدال للموافقة دون تغيير النسب المعتمد.'],JSON_UNESCAPED_UNICODE);
    } catch(Throwable $e) {if($pdo->inTransaction())$pdo->rollBack();http_response_code(422);echo json_encode(['ok'=>false,'message'=>$e instanceof RuntimeException&&!($e instanceof PDOException)?$e->getMessage():'تعذر تنفيذ الطلب.'],JSON_UNESCAPED_UNICODE);}
    exit;
}

/* =========================================================
   FILTERS
========================================================= */

$where = ["
    s.laboratory_result IN (
        'MOTHER_EXCLUDED',
        'FATHER_EXCLUDED',
        'BOTH_PARENTS_EXCLUDED'
    )
"];
$params = [];

require_once (dirname(__DIR__,3) . '/samples') . '/../includes/components/horse-search/search.php';
$horseSearchMode = 'excluded';
horseSearchApply($horseSearchMode, $where, $params);

$whereSql = ' WHERE ' . implode(' AND ', $where);

/* =========================================================
   EXCLUDED DATA
========================================================= */
$sql = "
    SELECT
        h.id AS horse_id,
        h.arabic_name,
        h.english_name,
        h.gender,
        h.parcel_number,
        h.birth_date,
        h.color,
        h.tattoo_number,

        s.id AS sample_id,
        s.sample_number,
        s.lab_number,
        s.laboratory_result,
        s.notes AS sample_notes,

        h.father_horse_id,
        h.father_sample_number,
        father.arabic_name AS father_name_ar,
        father.english_name AS father_name_en,
        father.tattoo_number AS father_tattoo,

        h.mother_horse_id,
        h.mother_sample_number,
        mother.arabic_name AS mother_name_ar,
        mother.english_name AS mother_name_en,
        mother.tattoo_number AS mother_tattoo,

        g.name_ar AS governorate_name

    FROM horses h
    INNER JOIN samples s ON s.id = h.current_sample_id
    LEFT JOIN horses father ON father.id = h.father_horse_id
    LEFT JOIN horses mother ON mother.id = h.mother_horse_id
    LEFT JOIN governorates g ON g.id = h.governorate_id

    $whereSql

    ORDER BY s.updated_at DESC, h.id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

/* =========================================================
   STATS
========================================================= */
$stats = $pdo->query("
    SELECT
        SUM(laboratory_result = 'MOTHER_EXCLUDED') AS mother_excluded,
        SUM(laboratory_result = 'FATHER_EXCLUDED') AS father_excluded,
        SUM(laboratory_result = 'BOTH_PARENTS_EXCLUDED') AS both_excluded,
        SUM(laboratory_result IN (
            'MOTHER_EXCLUDED',
            'FATHER_EXCLUDED',
            'BOTH_PARENTS_EXCLUDED'
        )) AS total
    FROM samples
")->fetch();

/* =========================================================
   RECENT REPLACEMENTS
========================================================= */
$replacements = $pdo->query("
    SELECT
        sr.id,
        sr.horse_id,
        h.arabic_name AS horse_name,
        sr.parent_type,
        sr.old_sample_number,
        sr.new_sample_number,
        sr.status,
        sr.created_at,
        u.full_name AS user_name
    FROM sample_replacements sr
    INNER JOIN horses h ON h.id = sr.horse_id
    LEFT JOIN users u ON u.id = sr.created_by
    ORDER BY sr.id DESC
    LIMIT 12
")->fetchAll();

require dirname(__DIR__,2) . '/Views/samples/excluded.php';
