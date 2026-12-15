<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/samples') . '/../includes/auth_check.php';
requireRole(['ADMIN','SAMPLES_DEPARTMENT']);
require (dirname(__DIR__,3) . '/samples') . '/../db.php';
require (dirname(__DIR__,3) . '/samples') . '/../includes/parentage.php';

$activePage = 'lab-results';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(?string $v): string {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

function resultText(?string $r): string {
    return match($r) {
        'BOTH_PARENTS_MATCH' => 'مطابق للطرفين',
        'MOTHER_EXCLUDED' => 'مستبعد الأم',
        'FATHER_EXCLUDED' => 'مستبعد الأب',
        'BOTH_PARENTS_EXCLUDED' => 'مستبعد الطرفين',
        default => 'قيد الاختبار'
    };
}

function resultClass(?string $r): string {
    return match($r) {
        'BOTH_PARENTS_MATCH' => 'success',
        'MOTHER_EXCLUDED','FATHER_EXCLUDED','BOTH_PARENTS_EXCLUDED' => 'danger',
        default => 'warning'
    };
}

function tattooStatusText(?string $status): string {
    return match($status) {
        'TATTOOED' => 'تم الوشم',
        'PENDING_TATTOO' => 'قيد الوشم',
        'NOT_TATTOOED' => 'لم يتم الوشم',
        default => '—'
    };
}

function tattooStatusClass(?string $status): string {
    return match($status) {
        'TATTOOED' => 'success',
        'PENDING_TATTOO' => 'warning',
        'NOT_TATTOOED' => 'danger',
        default => 'warning'
    };
}

/* ================= AJAX UPDATE ================= */
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='update_result') {
    header('Content-Type: application/json; charset=utf-8');

    try {
        if (
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))
        ) {
            throw new RuntimeException('انتهت صلاحية الجلسة. أعد تحميل الصفحة.');
        }

        foreach (['sample_id','lab_number','laboratory_result','notes','remove_pdf'] as $field) {if(isset($_POST[$field]) && !is_string($_POST[$field])) throw new RuntimeException('بيانات غير صحيحة.');}
        $sampleId = (int)($_POST['sample_id'] ?? 0);
        $labNumber = trim((string)($_POST['lab_number'] ?? ''));
        $result = trim((string)($_POST['laboratory_result'] ?? ''));
        $notes = trim((string)($_POST['notes'] ?? ''));
        $removePdf = (string)($_POST['remove_pdf'] ?? '') === '1';


        $allowed = [
            'UNDER_TEST',
            'BOTH_PARENTS_MATCH',
            'MOTHER_EXCLUDED',
            'FATHER_EXCLUDED',
            'BOTH_PARENTS_EXCLUDED'
        ];

        if ($sampleId <= 0 || !in_array($result, $allowed, true)) {
            throw new RuntimeException('البيانات المدخلة غير صحيحة.');
        }

        $pdo->beginTransaction();
        $lab = new \Horses\Services\LabResultService($pdo);
        $old = $lab->lockSample($sampleId);
        $lab->assertNoPending($sampleId);

        if (!$old) {
            throw new RuntimeException('العينة غير موجودة.');
        }

        $pdfPath = $old['lab_result_pdf'] ?? null;
        $newPdfAbsolute = null;

        if ($removePdf) {
            $pdfPath = null;
        }

        if (isset($_FILES['lab_result_pdf']) && ($_FILES['lab_result_pdf']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['lab_result_pdf'];

            if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                throw new RuntimeException('تعذر رفع ملف PDF.');
            }
            if ((int)($file['size'] ?? 0) > 10 * 1024 * 1024) {
                throw new RuntimeException('حجم ملف PDF يجب ألا يتجاوز 10 MB.');
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file((string)$file['tmp_name']);
            if ($mime !== 'application/pdf') {
                throw new RuntimeException('الملف المرفوع يجب أن يكون PDF فقط.');
            }

            $uploadDir = \Horses\Services\DocumentService::labDirectory();
            if (is_link($uploadDir)) throw new RuntimeException('مسار الوثائق غير صالح.');
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0700, true) && !is_dir($uploadDir)) {
                throw new RuntimeException('تعذر إنشاء مجلد ملفات نتائج المختبر.');
            }

            $fileName = 'horse_' . (int)$old['horse_id'] . '_sample_' . $sampleId . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(5)) . '.pdf';
            $newPdfAbsolute = $uploadDir . '/' . $fileName;

            if (!move_uploaded_file((string)$file['tmp_name'], $newPdfAbsolute)) {
                throw new RuntimeException('تعذر حفظ ملف PDF على الخادم.');
            }

            $pdfPath = 'uploads/lab_results/' . $fileName;
        }

        $before = \Horses\Services\LabResultService::snapshot($old);
        $new = ['lab_number'=>$labNumber!==''?$labNumber:null,'laboratory_result'=>$result,'notes'=>$notes!==''?$notes:null,'lab_result_pdf'=>$pdfPath];
        if (strlen($labNumber)>100 || strlen($notes)>60000) throw new RuntimeException('بيانات النتيجة طويلة جداً.');
        if ($currentUser['role_code']==='ADMIN') {
            $lab->apply($old,$new,(int)$currentUser['id']);
            $message='تم حفظ بيانات المختبر بنجاح.';
        } else {
            $new['_workflow']='staged_lab_v1';
            $message='تم إرسال النتيجة للموافقة. لم تتغير البيانات المعتمدة.';
        }
        // The existing database trigger creates the approval. For ADMIN it is approved immediately.
        $lab->audit('UPDATE_LAB_RESULT',$sampleId,(int)$old['horse_id'],(int)$currentUser['id'],$before,$new);
        // Fail closed if the trigger is missing or failed to create the record.
        $auditId=(int)$pdo->lastInsertId();
        $verify=$pdo->prepare('SELECT status FROM approval_requests WHERE audit_log_id=?');$verify->execute([$auditId]);
        if($verify->fetchColumn()!==($currentUser['role_code']==='ADMIN'?'APPROVED':'PENDING')) throw new RuntimeException('تعذر إنشاء سجل الموافقة.');
        $pdo->commit();
        $newPdfAbsolute=null; // committed document retained, including old and rejected versions
        echo json_encode(['ok'=>true,'message'=>$message,'pending'=>$currentUser['role_code']!=='ADMIN'],JSON_UNESCAPED_UNICODE);
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        if (isset($newPdfAbsolute) && $newPdfAbsolute && is_file($newPdfAbsolute)) {
            @unlink($newPdfAbsolute);
        }
        http_response_code(422);
        echo json_encode(['ok'=>false,'message'=>($ex instanceof RuntimeException && !$ex instanceof PDOException ? $ex->getMessage() : 'تعذر حفظ النتيجة.')], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

/* ================= FILTERS ================= */
$labNumber = trim((string)($_GET['lab_number'] ?? ''));


/* ================= PAGINATION ================= */

$perPage = 10;

$page = max(
    1,
    (int)($_GET['page'] ?? 1)
);

$where=["h.current_sample_id=s.id", "COALESCE((SELECT ar.status FROM approval_requests ar WHERE ar.action_code='COMPLETE_SAMPLE_REGISTRATION' AND ar.entity_type='HORSE' AND ar.entity_id=h.id ORDER BY ar.id DESC LIMIT 1),'APPROVED')='APPROVED'"]; $params=[];

require_once (dirname(__DIR__,3) . '/samples') . '/../includes/components/horse-search/search.php';
$horseSearchMode = 'results';
horseSearchApply($horseSearchMode, $where, $params);

$whereSql = $where ? ' WHERE '.implode(' AND ',$where) : '';

/* ================= PAGINATED DATA ================= */

$countSql = "
SELECT COUNT(*)
FROM samples s
JOIN horses h ON h.id=s.horse_id
LEFT JOIN horses father ON father.id=h.father_horse_id
LEFT JOIN horses mother ON mother.id=h.mother_horse_id
LEFT JOIN governorates g ON g.id=h.governorate_id
{$whereSql}
";

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$totalFiltered = (int)$countStmt->fetchColumn();

$totalPages = max(
    1,
    (int)ceil($totalFiltered / $perPage)
);

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

$sql = "
SELECT
    s.id sample_id,
    s.sample_number,
    s.lab_number,
    s.laboratory_result,
    s.notes sample_notes,
    s.lab_result_pdf,
    s.updated_at,
    EXISTS(SELECT 1 FROM approval_requests pa WHERE pa.action_code='UPDATE_LAB_RESULT' AND pa.entity_type='SAMPLE' AND pa.entity_id=s.id AND pa.status='PENDING') AS pending_lab_review,

    h.id horse_id,
    h.arabic_name,
    h.english_name,
    h.gender,
    h.parcel_number,
    h.birth_date,
    h.color,
    h.horse_type,
    h.ueln,
    h.tattoo_number,
    h.tattoo_status,
    h.notes horse_notes,

    h.father_sample_number,
    h.mother_sample_number,

    father.arabic_name father_name,
    father.english_name father_name_en,
    father.tattoo_number father_tattoo_number,

    mother.arabic_name mother_name,
    mother.english_name mother_name_en,
    mother.tattoo_number mother_tattoo_number,

    g.name_ar governorate_name

FROM samples s

JOIN horses h
    ON h.id=s.horse_id

LEFT JOIN horses father
    ON father.id=h.father_horse_id

LEFT JOIN horses mother
    ON mother.id=h.mother_horse_id

LEFT JOIN governorates g
    ON g.id=h.governorate_id

{$whereSql}

ORDER BY s.id DESC

LIMIT {$perPage}
OFFSET {$offset}
";

$stmt=$pdo->prepare($sql);
$stmt->execute($params);
$rows=$stmt->fetchAll();


/* ================= EXCEL EXPORT ================= */

if (($_GET['export'] ?? '') === 'excel') {

    $exportSql = "
    SELECT
        s.id sample_id,
        s.sample_number,
        s.lab_number,
        s.laboratory_result,
        s.updated_at,

        h.arabic_name,
        h.english_name,
        h.gender,
        h.parcel_number,
        h.tattoo_number,
        h.tattoo_status,

        father.arabic_name father_name,
        mother.arabic_name mother_name,

        h.father_sample_number,
        h.mother_sample_number,

        g.name_ar governorate_name

    FROM samples s

    JOIN horses h
        ON h.id=s.horse_id

    LEFT JOIN horses father
        ON father.id=h.father_horse_id

    LEFT JOIN horses mother
        ON mother.id=h.mother_horse_id

    LEFT JOIN governorates g
        ON g.id=h.governorate_id

    {$whereSql}

    ORDER BY s.id DESC
    ";

    $exportStmt = $pdo->prepare($exportSql);
    $exportStmt->execute($params);
    $exportRows = $exportStmt->fetchAll();

    $filename = 'lab_results_' . date('Y-m-d_H-i') . '.csv';

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');

    fwrite($output, "\xEF\xBB\xBF");

    fputcsv($output, [
        '#',
        'اسم الخيل بالعربي',
        'اسم الخيل بالإنكليزي',
        'رقم العينة',
        'رقم المختبر',
        'نتيجة المختبر',
        'حالة الوشم',
        'الجنس',
        'رقم الطرد',
        'المحافظة',
        'اسم الأب',
        'عينة الأب',
        'اسم الأم',
        'عينة الأم',
        'رقم الوشم',
        'آخر تحديث'
    ]);

    foreach ($exportRows as $row) {

        fputcsv($output, [
            $row['sample_id'],
            $row['arabic_name'],
            $row['english_name'],
            $row['sample_number'],
            $row['lab_number'],
            resultText($row['laboratory_result']),
            tattooStatusText($row['tattoo_status']),
            $row['gender'] === 'M' ? 'ذكر' : 'أنثى',
            $row['parcel_number'],
            $row['governorate_name'],
            $row['father_name'],
            $row['father_sample_number'],
            $row['mother_name'],
            $row['mother_sample_number'],
            $row['tattoo_number'],
            $row['updated_at']
        ]);
    }

    fclose($output);
    exit;
}


$exportParams = $_GET;
unset($exportParams['export']);
$exportParams['export'] = 'excel';

$exportUrl =
    BASE_URL
    . '/samples/results.php?'
    . http_build_query($exportParams);


function pageUrl(int $targetPage): string
{
    $query = $_GET;

    unset($query['export']);

    $query['page'] = $targetPage;

    return
        BASE_URL
        . '/samples/results.php?'
        . http_build_query($query);
}

$fromRow =
    $totalFiltered > 0
        ? $offset + 1
        : 0;

$toRow =
    min(
        $offset + $perPage,
        $totalFiltered
    );

$stats=$pdo->query("
SELECT
COUNT(*) total,
SUM(laboratory_result='UNDER_TEST') under_test,
SUM(laboratory_result='BOTH_PARENTS_MATCH') matched,
SUM(laboratory_result IN ('MOTHER_EXCLUDED','FATHER_EXCLUDED','BOTH_PARENTS_EXCLUDED')) excluded
FROM samples
")->fetch();

require dirname(__DIR__,2) . '/Views/samples/results.php';
