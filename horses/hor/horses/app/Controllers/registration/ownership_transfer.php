<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/registration') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'REGISTRATION_DEPARTMENT']);
require (dirname(__DIR__,3) . '/registration') . '/../db.php';

$activePage = 'ownership-create';
$correction = null;
if (isset($_GET['correction_id'])) {
    $q=$pdo->prepare("SELECT ar.*,s.sample_number FROM approval_requests ar JOIN horses h ON h.id=ar.horse_id JOIN samples s ON s.id=h.current_sample_id WHERE ar.id=? AND ar.department_code=? AND ar.action_code='TRANSFER_OWNERSHIP' AND ar.status='REJECTED'");
    $q->execute([(int)$_GET['correction_id'],$currentUser['role_code']]);
    $row=$q->fetch();
    $data=$row?json_decode((string)$row['new_values'],true):null;
    if (!$row || !is_array($data) || ($data['_workflow']??'')!=='staged_ownership_v1') { http_response_code(404); exit('طلب التصحيح غير متاح.'); }
    $correction=array_intersect_key($data,array_flip(['owner_id','stable_id','governorate_id','ownership_date','notes']));
    $correction['id']=(int)$row['id'];
    $correction['sample_number']=$row['sample_number'];
    $correction['horse_id']=(int)$row['horse_id'];
    $correction['admin_note']=$row['admin_note'];
}


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/* =========================================================
   FLASH
========================================================= */

$message =
    $_SESSION['ownership_message']
    ?? null;

$messageType =
    $_SESSION['ownership_message_type']
    ?? 'success';

unset(
    $_SESSION['ownership_message'],
    $_SESSION['ownership_message_type']
);

/* =========================================================
   OWNERS LIST
========================================================= */

$owners = $pdo
    ->query("
        SELECT
            id,
            arabic_name,
            english_name,
            phone
        FROM owners
        ORDER BY arabic_name
    ")
    ->fetchAll();

$governorates = $pdo
    ->query("
        SELECT id, name_ar, name_en
        FROM governorates
        ORDER BY name_ar
    ")
    ->fetchAll();

/* =========================================================
   SAVE TRANSFER
========================================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'transfer_ownership'
) {
    try {

        if (
            empty($_SESSION['csrf_token'])
            || !hash_equals(
                $_SESSION['csrf_token'],
                (string)($_POST['csrf_token'] ?? '')
            )
        ) {
            throw new RuntimeException(
                'انتهت صلاحية الجلسة. أعد تحميل الصفحة.'
            );
        }

        $horseId =
            (int)($_POST['horse_id'] ?? 0);

        $newOwnerId =
            (int)($_POST['new_owner_id'] ?? 0);

        $newStableId =
            (int)($_POST['new_stable_id'] ?? 0);

        $ownershipDate =
            trim((string)($_POST['ownership_date'] ?? ''));

        $newGovernorateId =
            (int)($_POST['new_governorate_id'] ?? 0);

        $transferNotes =
            trim((string)($_POST['notes'] ?? ''));

        if ($horseId <= 0) {
            throw new RuntimeException(
                'يجب اختيار الخيل من خلال رقم العينة.'
            );
        }

        if ($newOwnerId <= 0) {
            throw new RuntimeException(
                'يجب اختيار المالك الجديد.'
            );
        }

        if ($newStableId <= 0) {
            throw new RuntimeException(
                'يجب اختيار المربط / الإسطبل التابع للمالك الجديد.'
            );
        }

        if ($ownershipDate === '') {
            throw new RuntimeException(
                'تاريخ نقل الملكية مطلوب.'
            );
        }

        if ($newGovernorateId <= 0) {
            throw new RuntimeException(
                'يجب اختيار المحافظة الجديدة للخيل.'
            );
        }

        if (mb_strlen($transferNotes, 'UTF-8') > 2000) {
            throw new RuntimeException(
                'الملاحظات طويلة جداً.'
            );
        }

        $horseStmt = $pdo->prepare("
            SELECT
                h.id,
                h.arabic_name,
                h.english_name,
                h.tattoo_number,
                h.current_owner_id,
                s.sample_number
            FROM horses h
            LEFT JOIN samples s
                ON s.id = h.current_sample_id
            WHERE h.id = ?
            LIMIT 1
        ");

        $horseStmt->execute([
            $horseId
        ]);

        $horse =
            $horseStmt->fetch();

        if (!$horse) {
            throw new RuntimeException(
                'الخيل غير موجود.'
            );
        }

        if (
            (int)$horse['current_owner_id']
            === $newOwnerId
        ) {
            throw new RuntimeException(
                'المالك الجديد هو المالك الحالي نفسه.'
            );
        }

        $ownerStmt = $pdo->prepare("
            SELECT id, arabic_name
            FROM owners
            WHERE id = ?
            LIMIT 1
        ");

        $ownerStmt->execute([
            $newOwnerId
        ]);

        $newOwner =
            $ownerStmt->fetch();

        if (!$newOwner) {
            throw new RuntimeException(
                'المالك الجديد غير موجود.'
            );
        }

        $stableStmt = $pdo->prepare("
            SELECT id, trade_name
            FROM owner_stables
            WHERE id = ? AND owner_id = ?
            LIMIT 1
        ");
        $stableStmt->execute([$newStableId, $newOwnerId]);
        $newStable = $stableStmt->fetch();
        if (!$newStable) {
            throw new RuntimeException(
                'المربط / الإسطبل المحدد لا يتبع للمالك الجديد.'
            );
        }

        $governorateStmt = $pdo->prepare("
            SELECT id, name_ar
            FROM governorates
            WHERE id = ?
            LIMIT 1
        ");
        $governorateStmt->execute([$newGovernorateId]);
        $newGovernorate = $governorateStmt->fetch();

        if (!$newGovernorate) {
            throw new RuntimeException(
                'المحافظة المحددة غير موجودة.'
            );
        }

        /* صورة الإجراء إجبارية */
        if (
            !isset($_FILES['procedure_image'])
            || $_FILES['procedure_image']['error']
                === UPLOAD_ERR_NO_FILE
        ) {
            throw new RuntimeException(
                'صورة إجراء نقل الملكية مطلوبة.'
            );
        }

        $file =
            $_FILES['procedure_image'];

        if (
            $file['error']
            !== UPLOAD_ERR_OK
        ) {
            throw new RuntimeException(
                'حدث خطأ أثناء رفع صورة الإجراء.'
            );
        }

        if (
            $file['size']
            > 5 * 1024 * 1024
        ) {
            throw new RuntimeException(
                'حجم صورة الإجراء يجب ألا يتجاوز 5MB.'
            );
        }

        $finfo =
            new finfo(
                FILEINFO_MIME_TYPE
            );

        $mime =
            $finfo->file(
                $file['tmp_name']
            );

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowed[$mime]) || !\Horses\Services\DocumentService::validImage($file,$allowed[$mime])) {
            throw new RuntimeException(
                'صيغة صورة الإجراء غير مسموحة.'
            );
        }

        $uploadDir =
            (dirname(__DIR__,3) . '/registration')
            . '/../uploads/ownership/';

        if (
            !is_dir($uploadDir)
        ) {
            if (
                !mkdir(
                    $uploadDir,
                    0755,
                    true
                )
                && !is_dir($uploadDir)
            ) {
                throw new RuntimeException(
                    'تعذر إنشاء مجلد صور نقل الملكية.'
                );
            }
        }

        $filename =
            'ownership_'
            . $horseId
            . '_'
            . date('YmdHis')
            . '_'
            . bin2hex(
                random_bytes(5)
            )
            . '.'
            . $allowed[$mime];

        $destination =
            $uploadDir
            . $filename;

        if (
            !move_uploaded_file(
                $file['tmp_name'],
                $destination
            )
        ) {
            throw new RuntimeException(
                'تعذر حفظ صورة الإجراء.'
            );
        }

        $procedurePath =
            'uploads/ownership/'
            . $filename;

        try {
            $pdo->beginTransaction();
            $service = new \Horses\Services\OwnershipService($pdo);
            $old = $service->snapshot($horseId);
            $expectedOwner=filter_var($_POST['expected_owner_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);
            if($expectedOwner===false||$expectedOwner!==$old['owner_id']||(string)($_POST['expected_ownership_date']??'')!==(string)$old['latest_date'])throw new RuntimeException('تغيرت بيانات المالك؛ أعد البحث عن الخيل قبل النقل.');
            $service->assertNoPending($horseId);
            $new = ['_workflow'=>'staged_ownership_v1','owner_id'=>$newOwnerId,'stable_id'=>$newStableId,'governorate_id'=>$newGovernorateId,'ownership_date'=>$ownershipDate,'notes'=>$transferNotes,'procedure_image'=>$procedurePath];
            $correctionId=(int)($_POST['correction_id']??0);
            if ($correctionId > 0) {
                $q=$pdo->prepare("SELECT id FROM approval_requests WHERE id=? AND department_code=? AND action_code='TRANSFER_OWNERSHIP' AND entity_type='HORSE_OWNERSHIP' AND entity_id=? AND horse_id=? AND status='REJECTED' FOR UPDATE");
                $q->execute([$correctionId,$currentUser['role_code'],$horseId,$horseId]);
                if (!$q->fetchColumn()) throw new RuntimeException('طلب التصحيح غير صالح.');
                $q=$pdo->prepare("SELECT id FROM approval_requests WHERE department_code=? AND action_code='TRANSFER_OWNERSHIP' AND entity_id=? AND JSON_UNQUOTE(JSON_EXTRACT(CASE WHEN JSON_VALID(new_values) THEN new_values ELSE '{}' END, '$._corrects_approval_id'))=? LIMIT 1 FOR UPDATE");
                $q->execute([$currentUser['role_code'],$horseId,(string)$correctionId]);
                if ($q->fetchColumn()) throw new RuntimeException('تم تصحيح الطلب سابقاً.');
                $new['_corrects_approval_id']=$correctionId;
            }
            $service->validate($old,$new);
            $isAdmin=$currentUser['role_code']==='ADMIN';
            $entity=$isAdmin?$service->apply($horseId,(int)$currentUser['id'],$old,$new):$horseId;
            $service->audit('TRANSFER_OWNERSHIP',$entity,$horseId,(int)$currentUser['id'],$old,$new);
            if ($correctionId > 0) {
                $q=$pdo->prepare("SELECT id FROM approval_requests WHERE department_code=? AND action_code='TRANSFER_OWNERSHIP' AND entity_id=? AND status='PENDING' AND JSON_UNQUOTE(JSON_EXTRACT(CASE WHEN JSON_VALID(new_values) THEN new_values ELSE '{}' END, '$._corrects_approval_id'))=?");
                $q->execute([$currentUser['role_code'],$horseId,(string)$correctionId]);
                if (!$q->fetchColumn()) throw new RuntimeException('تعذر إنشاء طلب التصحيح.');
            }
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            if (is_file($destination)) @unlink($destination);
            throw $e;
        }

        $_SESSION['ownership_message'] =
            $isAdmin ? 'تم نقل ملكية الخيل بنجاح.' : 'تم إرسال طلب نقل الملكية للمراجعة دون تغيير المالك الحالي.';

        $_SESSION['ownership_message_type'] =
            'success';

        header(
            'Location: '
            . BASE_URL
            . '/registration/ownership_transfer.php'
        );

        exit;

    } catch (Throwable $e) {

        $_SESSION['ownership_message'] =
            \Horses\Services\OperationalRules::publicError($e);

        $_SESSION['ownership_message_type'] =
            'error';

        header(
            'Location: '
            . BASE_URL
            . '/registration/ownership_transfer.php'
        );

        exit;
    }
}

/* =========================================================
   OWNERSHIP HISTORY + PAGINATION
========================================================= */

$historyPerPage = 10;

$historyPage = max(
    1,
    (int)($_GET['history_page'] ?? 1)
);


$historyCount =
    (int)$pdo
        ->query("
            SELECT COUNT(*)
            FROM horse_ownership_history
        ")
        ->fetchColumn();


$historyTotalPages = max(
    1,
    (int)ceil(
        $historyCount / $historyPerPage
    )
);


if ($historyPage > $historyTotalPages) {
    $historyPage = $historyTotalPages;
}


$historyOffset =
    ($historyPage - 1)
    * $historyPerPage;


$historyStmt =
    $pdo->prepare("
        SELECT
            oh.id,
            oh.ownership_date,
            oh.sample_number_snapshot,
            oh.tattoo_number_snapshot,
            oh.procedure_image,
            oh.notes,
            oh.created_at,

            h.arabic_name AS horse_name,
            h.english_name AS horse_name_en,

            o.arabic_name AS owner_name,
            o.english_name AS owner_name_en,

            u.full_name AS created_by_name,
            g.name_ar AS governorate_name

        FROM horse_ownership_history oh

        INNER JOIN horses h
            ON h.id = oh.horse_id

        INNER JOIN owners o
            ON o.id = oh.owner_id

        LEFT JOIN users u
            ON u.id = oh.created_by

        LEFT JOIN governorates g
            ON g.id = oh.new_governorate_id

        ORDER BY
            oh.ownership_date DESC,
            oh.id DESC

        LIMIT $historyPerPage
        OFFSET $historyOffset
    ");


$historyStmt->execute();

$history =
    $historyStmt->fetchAll();


function historyPageUrl(int $targetPage): string
{
    $query = $_GET;

    $query['history_page'] =
        $targetPage;

    return
        BASE_URL
        . '/registration/ownership_transfer.php?'
        . http_build_query($query);
}


$historyFromRow =
    $historyCount > 0
        ? $historyOffset + 1
        : 0;


$historyToRow =
    min(
        $historyOffset + $historyPerPage,
        $historyCount
    );
require dirname(__DIR__,2) . '/Views/registration/ownership_transfer.php';
