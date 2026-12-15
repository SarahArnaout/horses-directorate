<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/samples') . '/../includes/auth_check.php';
requireRole(['ADMIN','SAMPLES_DEPARTMENT']);
require (dirname(__DIR__,3) . '/samples') . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/samples/pending_new_horses.php');
    exit;
}

function fail(string $message, int $horseId): never
{
    $_SESSION['pending_sample_message'] = $message;
    $_SESSION['pending_sample_message_type'] = 'error';
    header('Location: ' . BASE_URL . '/samples/pending_new_horses.php?horse_id=' . $horseId);
    exit;
}

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))
) {
    fail('انتهت صلاحية الجلسة.', (int)($_POST['horse_id'] ?? 0));
}

$horseId = (int)($_POST['horse_id'] ?? 0);
$sampleNumber = trim((string)($_POST['sample_number'] ?? ''));
$parcelNumber = trim((string)($_POST['parcel_number'] ?? ''));
$englishName = trim((string)($_POST['english_name'] ?? ''));
$horseType = trim((string)($_POST['horse_type'] ?? ''));

if ($horseId < 1 || $sampleNumber === '' || $parcelNumber === '' || $englishName === '' || !in_array($horseType, ['A','B','C'], true)) {
    fail('الاسم الإنكليزي ورقم العينة ورقم الطرد والنوع A/B/C مطلوبة.', $horseId);
}

try {
    $pdo->beginTransaction();
    $graph=(new \Horses\Models\HorseRepository($pdo))->graph(true);

    $stmt = $pdo->prepare("
        SELECT *
        FROM horses
        WHERE id = ?
          AND registration_status = 'WAITING_SAMPLE'
          AND current_sample_id IS NULL
        FOR UPDATE
    ");
    $stmt->execute([$horseId]);
    $horse = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$horse) {
        throw new RuntimeException('هذا الخيل لم يعد بانتظار العينة.');
    }

    $stmt = $pdo->prepare('SELECT id FROM horses WHERE english_name = ? AND id <> ? LIMIT 1');
    $stmt->execute([$englishName, $horseId]);
    if ($stmt->fetchColumn()) {
        throw new RuntimeException('الاسم الإنكليزي مستخدم لخيل آخر.');
    }

    $stmt = $pdo->prepare('SELECT id FROM samples WHERE sample_number = ? LIMIT 1');
    $stmt->execute([$sampleNumber]);
    if ($stmt->fetchColumn()) {
        throw new RuntimeException('رقم العينة مستخدم مسبقاً.');
    }

    $fatherId = $horse['father_horse_id'] ? (int)$horse['father_horse_id'] : null;
    $motherId = $horse['mother_horse_id'] ? (int)$horse['mother_horse_id'] : null;
    $fatherSample = $horse['father_sample_number'];
    $motherSample = $horse['mother_sample_number'];

    if (!$fatherId || !$motherId) {
        throw new RuntimeException('يجب ربط الأب والأم قبل إكمال التسجيل.');
    }

    $q=$pdo->prepare("SELECT status FROM approval_requests WHERE horse_id=? AND action_code='CREATE_WAITING_SAMPLE' ORDER BY id DESC LIMIT 1");$q->execute([$horseId]);$approval=$q->fetchColumn();
    if($approval!==false&&$approval!=='APPROVED')throw new RuntimeException('طلب تسجيل الخيل لم يعتمد بعد.');
    \Horses\Services\PedigreeIntegrity::validate($graph,$horseId,[]);
    if($graph[$fatherId]['birth_date'] >= $horse['birth_date'] || $graph[$motherId]['birth_date'] >= $horse['birth_date'])throw new RuntimeException('تاريخ ميلاد أحد الأبوين لا يسبق ميلاد الخيل. يرجى مراجعة السجل قبل استكمال التسجيل.');
    if ($fatherId === $motherId) {
        throw new RuntimeException('لا يمكن أن يكون الأب والأم نفس الخيل.');
    }

    $stmt = $pdo->prepare("
        SELECT arabic_name, birth_date
        FROM horses
        WHERE mother_horse_id = ?
          AND id <> ?
          AND birth_date BETWEEN DATE_SUB(?, INTERVAL 11 MONTH)
                             AND DATE_ADD(?, INTERVAL 11 MONTH)
        LIMIT 1
    ");
    $stmt->execute([$motherId, $horseId, $horse['birth_date'], $horse['birth_date']]);
    if ($near = $stmt->fetch(PDO::FETCH_ASSOC)) {
        throw new RuntimeException(
            'يوجد مولود آخر لنفس الأم بفاصل أقل من 11 شهراً (' .
            $near['arabic_name'] . ' - ' . $near['birth_date'] . ').'
        );
    }

    /*
     * المالك يحدده قسم التسجيل ويبقى كما هو.
     * من الأم نرث فقط الرسن والمولد.
     */
    $stmt = $pdo->prepare('SELECT halter_id, breeder_id FROM horses WHERE id = ?');
    $stmt->execute([$motherId]);
    $motherData = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    $ownerId = !empty($horse['current_owner_id']) ? (int)$horse['current_owner_id'] : null;
    $halterId = !empty($motherData['halter_id']) ? (int)$motherData['halter_id'] : null;
    $breederId = !empty($motherData['breeder_id']) ? (int)$motherData['breeder_id'] : null;

    $stmt = $pdo->prepare("
        INSERT INTO samples(
            horse_id,
            sample_number,
            laboratory_result,
            direct_laboratory_result,
            created_by,
            updated_by
        ) VALUES (?, ?, 'UNDER_TEST', 'UNDER_TEST', ?, ?)
    ");
    $stmt->execute([$horseId, $sampleNumber, $currentUser['id'], $currentUser['id']]);
    $sampleId = (int)$pdo->lastInsertId();

    $stmt = $pdo->prepare("
        UPDATE horses
        SET current_sample_id = ?,
            parcel_number = ?,
            english_name = ?,
            horse_type = ?,
            father_horse_id = ?,
            mother_horse_id = ?,
            father_sample_number = ?,
            mother_sample_number = ?,
            current_owner_id = COALESCE(?, current_owner_id),
            halter_id = COALESCE(?, halter_id),
            breeder_id = COALESCE(?, breeder_id),
            registration_status = 'SAMPLE_REGISTERED',
            updated_by = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $sampleId,
        $parcelNumber,
        $englishName,
        $horseType,
        $fatherId,
        $motherId,
        $fatherSample ?: null,
        $motherSample ?: null,
        $ownerId,
        $halterId,
        $breederId,
        $currentUser['id'],
        $horseId
    ]);

    if ($ownerId) {
        $stmt = $pdo->prepare('SELECT id FROM horse_ownership_history WHERE horse_id = ? AND ownership_end_date IS NULL LIMIT 1');
        $stmt->execute([$horseId]);
        if (!$stmt->fetchColumn()) {
            $pdo->prepare("
                INSERT INTO horse_ownership_history(
                    horse_id,
                    owner_id,
                    sample_number_snapshot,
                    ownership_date,
                    created_by
                ) VALUES (?, ?, ?, ?, ?)
            ")->execute([$horseId, $ownerId, $sampleNumber, $horse['birth_date'], $currentUser['id']]);
        }
    }

    if ($breederId) {
        $stmt = $pdo->prepare('SELECT id FROM horse_breeders WHERE breeder_id = ? AND horse_id = ? LIMIT 1');
        $stmt->execute([$breederId, $horseId]);
        if (!$stmt->fetchColumn()) {
            $pdo->prepare("
                INSERT INTO horse_breeders(
                    breeder_id,
                    horse_id,
                    sample_number_snapshot,
                    created_by
                ) VALUES (?, ?, ?, ?)
            ")->execute([$breederId, $horseId, $sampleNumber, $currentUser['id']]);
        }
    }

    $pdo->prepare("
        INSERT INTO audit_logs(
            user_id,
            action,
            entity_type,
            entity_id,
            horse_id,
            new_values,
            ip_address,
            user_agent
        ) VALUES (?, 'COMPLETE_SAMPLE_REGISTRATION', 'HORSE', ?, ?, ?, ?, ?)
    ")->execute([
        $currentUser['id'],
        $horseId,
        $horseId,
        json_encode([
            'sample_number'=>$sampleNumber,
            'parcel_number'=>$parcelNumber,
            'english_name'=>$englishName,
            'horse_type'=>$horseType,
            'father_horse_id'=>$fatherId,
            'mother_horse_id'=>$motherId,
            'inherited_owner_id'=>$ownerId,
            'inherited_halter_id'=>$halterId,
            'inherited_breeder_id'=>$breederId,
            'registration_status'=>'SAMPLE_REGISTERED'
        ], JSON_UNESCAPED_UNICODE),
        $_SERVER['REMOTE_ADDR'] ?? null,
        substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500)
    ]);

    $pdo->commit();

    $_SESSION['pending_sample_message'] = 'تم حفظ الاسم الإنكليزي ورقم العينة ورقم الطرد واستكمال بيانات الخيل، وتم جلب المولد والرسن من الأم مع إبقاء المالك المحدد من التسجيل.';
    $_SESSION['pending_sample_message_type'] = 'success';
    header('Location: ' . BASE_URL . '/samples/pending_new_horses.php');
    exit;

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fail($e instanceof RuntimeException&&!($e instanceof PDOException)?$e->getMessage():'تعذر استكمال تسجيل العينة.', $horseId);
}
