<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/horses') . '/../includes/auth_check.php';
requireRole([
    'ADMIN',
    'SAMPLES_DEPARTMENT',
    'REGISTRATION_DEPARTMENT'
]);
require (dirname(__DIR__,3) . '/horses') . '/../db.php';

$activePage = 'profile';

$isRegistrationEditor =
    ($currentUser['role_code'] ?? '') === 'REGISTRATION_DEPARTMENT';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}


function horseImageUrl(?string $path): string
{
    $path = trim((string)$path);

    if ($path === '') {
        return '';
    }

    /* رابط كامل محفوظ في قاعدة البيانات */
    if (preg_match('~^https?://~i', $path)) {
        return $path;
    }

    /*
     * توحيد المسار:
     * uploads/horses/x.jpg
     * /uploads/horses/x.jpg
     * horses/uploads/horses/x.jpg
     */
    $path = str_replace('\\', '/', $path);
    $path = preg_replace('~^/+~', '', $path);

    $base = rtrim((string)BASE_URL, '/');

    return $base . '/' . $path;
}

function resultText(?string $result): string
{
    return match ($result) {
        'BOTH_PARENTS_MATCH' => 'مطابق للطرفين',
        'MOTHER_EXCLUDED' => 'مستبعد الأم',
        'FATHER_EXCLUDED' => 'مستبعد الأب',
        'BOTH_PARENTS_EXCLUDED' => 'مستبعد الطرفين',
        default => 'قيد الاختبار'
    };
}

function resultClass(?string $result): string
{
    return match ($result) {
        'BOTH_PARENTS_MATCH' => 'success',
        'MOTHER_EXCLUDED',
        'FATHER_EXCLUDED',
        'BOTH_PARENTS_EXCLUDED' => 'danger',
        default => 'warning'
    };
}

function tattooText(?string $status): string
{
    return match ($status) {
        'PENDING_TATTOO' => 'قيد الوشم',
        'TATTOOED' => 'تم الوشم',
        default => 'لم يتم الوشم'
    };
}


function originTypeText(?string $type): string
{
    return match ($type) {
        'ARABIC' => 'عربي',
        'ARABIC_NATIONAL' => 'عربي وطني',
        'ARABIC_WAHO' => 'عربي WAHO',
        'FOREIGN' => 'أجنبي',
        default => '—'
    };
}


function importExportTypeText(?string $type): string
{
    return $type === 'IMPORT'
        ? 'استيراد'
        : ($type === 'EXPORT' ? 'تصدير' : '—');
}

function importExportTypeClass(?string $type): string
{
    return $type === 'IMPORT'
        ? 'success'
        : ($type === 'EXPORT' ? 'warning' : 'neutral');
}

function countryText(?string $code): string
{
    $countries = [
        'SY' => 'سوريا',
        'JO' => 'الأردن',
        'LB' => 'لبنان',
        'IQ' => 'العراق',
        'SA' => 'السعودية',
        'AE' => 'الإمارات',
        'QA' => 'قطر',
        'KW' => 'الكويت',
        'BH' => 'البحرين',
        'OM' => 'عمان',
        'EG' => 'مصر',
        'TR' => 'تركيا',
        'DE' => 'ألمانيا',
        'FR' => 'فرنسا',
        'GB' => 'بريطانيا',
        'IT' => 'إيطاليا',
        'ES' => 'إسبانيا',
        'NL' => 'هولندا',
        'BE' => 'بلجيكا',
        'AT' => 'النمسا',
        'CH' => 'سويسرا',
        'SE' => 'السويد',
        'US' => 'الولايات المتحدة',
        'CA' => 'كندا',
        'AU' => 'أستراليا',
    ];

    if ($code === null || $code === '') {
        return '—';
    }

    return $countries[$code] ?? $code;
}

/* =========================================================
   AJAX: UPDATE TATTOO
========================================================= */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'update_tattoo'
) {
    header('Content-Type: application/json; charset=utf-8');

    try {
        if (!$isRegistrationEditor) {
            http_response_code(403);

            echo json_encode([
                'ok' => false,
                'message' => 'إضافة أو تعديل رقم الوشم متاح فقط لدائرة التسجيل.'
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        if (
            empty($_SESSION['csrf_token'])
            || !hash_equals(
                $_SESSION['csrf_token'],
                (string)($_POST['csrf_token'] ?? '')
            )
        ) {
            throw new RuntimeException('انتهت صلاحية الجلسة. أعد تحميل الصفحة.');
        }

        $horseId = (int)($_POST['horse_id'] ?? 0);
        $tattooNumber = trim((string)($_POST['tattoo_number'] ?? ''));

        if ($horseId <= 0) {
            throw new RuntimeException('بيانات الخيل غير صحيحة.');
        }

        if ($tattooNumber === '') {
            throw new RuntimeException('أدخل رقم الوشم.');
        }

        if (mb_strlen($tattooNumber) > 100) {
            throw new RuntimeException('رقم الوشم طويل جداً.');
        }

        $pdo->beginTransaction();
        (new \Horses\Models\HorseRepository($pdo))->graph(true);
        $horseStmt = $pdo->prepare("
            SELECT
                h.id,
                h.tattoo_number,
                h.ueln,
                h.tattoo_status,
                s.laboratory_result,
                s.id AS sample_id
            FROM horses h
            LEFT JOIN samples s ON s.id = h.current_sample_id
            WHERE h.id = ?
            LIMIT 1
        ");
        $horseStmt->execute([$horseId]);
        $oldHorse = $horseStmt->fetch();

        if (!$oldHorse) {
            throw new RuntimeException('الخيل غير موجود.');
        }

        /*
         * الوشم لا يتم إلا بعد مطابقة الأبوين.
         * إذا كان موشوماً سابقاً نسمح بتعديل الرقم فقط حسب الصلاحية الحالية.
         */
        if (
            $oldHorse['tattoo_status'] !== 'TATTOOED'
            && $oldHorse['laboratory_result'] !== 'BOTH_PARENTS_MATCH'
        ) {
            throw new RuntimeException(
                'لا يمكن إدخال رقم الوشم قبل أن تكون نتيجة المختبر مطابقة للطرفين.'
            );
        }

        (new \Horses\Services\ParentReplacementService($pdo))->assertNoPending($horseId);

        // لا تنتقل خطوة نتيجة المخبر إلى الوشم قبل موافقة مدير النظام.
        if ($oldHorse['tattoo_status'] !== 'TATTOOED' && !empty($oldHorse['sample_id'])) {
            $approvalStmt = $pdo->prepare("
                SELECT status FROM approval_requests
                WHERE action_code='UPDATE_LAB_RESULT'
                  AND NOT (status='REJECTED' AND COALESCE(JSON_UNQUOTE(JSON_EXTRACT(new_values,'$._workflow')),'')='staged_lab_v1')
                  AND entity_type='SAMPLE'
                  AND entity_id=?
                ORDER BY id DESC LIMIT 1
            ");
            $approvalStmt->execute([(int)$oldHorse['sample_id']]);
            $approvalStatus = $approvalStmt->fetchColumn();
            if ($approvalStatus !== false && $approvalStatus !== 'APPROVED') {
                throw new RuntimeException('نتيجة المخبر بانتظار موافقة مدير النظام قبل إدخال رقم الوشم.');
            }
        }

        $duplicate = $pdo->prepare("
            SELECT id
            FROM horses
            WHERE tattoo_number = ?
              AND id <> ?
            LIMIT 1
        ");
        $duplicate->execute([
            $tattooNumber,
            $horseId
        ]);

        if ($duplicate->fetch()) {
            throw new RuntimeException('رقم الوشم مستخدم مسبقاً لخيل آخر.');
        }

        /*
         * حسب قاعدة النظام:
         * UELN = 7600010000 + رقم الوشم
         */
        $ueln = '7600010000' . $tattooNumber;

        $duplicateUeln = $pdo->prepare("
            SELECT id
            FROM horses
            WHERE ueln = ?
              AND id <> ?
            LIMIT 1
        ");
        $duplicateUeln->execute([
            $ueln,
            $horseId
        ]);

        if ($duplicateUeln->fetch()) {
            throw new RuntimeException('رقم UELN الناتج مستخدم مسبقاً.');
        }

        $update = $pdo->prepare("
            UPDATE horses
            SET
                tattoo_number = ?,
                ueln = ?,
                tattoo_status = 'TATTOOED',
                updated_by = ?
            WHERE id = ?
        ");

        $update->execute([
            $tattooNumber,
            $ueln,
            $currentUser['id'],
            $horseId
        ]);

        $audit = $pdo->prepare("
            INSERT INTO audit_logs (
                user_id,
                action,
                entity_type,
                entity_id,
                horse_id,
                old_values,
                new_values,
                ip_address,
                user_agent
            )
            VALUES (
                ?,
                'UPDATE_TATTOO',
                'HORSE',
                ?,
                ?,
                ?,
                ?,
                ?,
                ?
            )
        ");

        $audit->execute([
            $currentUser['id'],
            $horseId,
            $horseId,
            json_encode([
                'tattoo_number' => $oldHorse['tattoo_number'],
                'ueln' => $oldHorse['ueln'],
                'tattoo_status' => $oldHorse['tattoo_status']
            ], JSON_UNESCAPED_UNICODE),
            json_encode([
                'tattoo_number' => $tattooNumber,
                'ueln' => $ueln,
                'tattoo_status' => 'TATTOOED'
            ], JSON_UNESCAPED_UNICODE),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500)
        ]);

        $pdo->commit();

        echo json_encode([
            'ok' => true,
            'message' => 'تم حفظ رقم الوشم وتوليد UELN بنجاح.',
            'tattoo_number' => $tattooNumber,
            'ueln' => $ueln,
            'tattoo_status_text' => 'تم الوشم'
        ], JSON_UNESCAPED_UNICODE);

        exit;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        http_response_code(422);

        echo json_encode([
            'ok' => false,
            'message' => ($e instanceof PDOException ? 'تعذر إتمام العملية.' : $e->getMessage())
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}

/* =========================================================
   AJAX: UPDATE HORSE NOTES
========================================================= */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'update_notes'
) {
    header('Content-Type: application/json; charset=utf-8');

    try {
        if (
            empty($_SESSION['csrf_token'])
            || !hash_equals(
                $_SESSION['csrf_token'],
                (string)($_POST['csrf_token'] ?? '')
            )
        ) {
            throw new RuntimeException('انتهت صلاحية الجلسة.');
        }

        $horseId = (int)($_POST['horse_id'] ?? 0);
        $notes = trim((string)($_POST['notes'] ?? ''));

        if ($horseId <= 0) {
            throw new RuntimeException('الخيل غير صحيح.');
        }

        if (mb_strlen($notes) > 5000) {
            throw new RuntimeException('الملاحظات طويلة جداً.');
        }

        $oldStmt = $pdo->prepare("
            SELECT notes
            FROM horses
            WHERE id = ?
            LIMIT 1
        ");
        $oldStmt->execute([$horseId]);
        $oldNotes = $oldStmt->fetchColumn();

        $pdo->beginTransaction();

        $pdo->prepare("
            UPDATE horses
            SET notes = ?, updated_by = ?
            WHERE id = ?
        ")->execute([
            $notes !== '' ? $notes : null,
            $currentUser['id'],
            $horseId
        ]);

        $pdo->prepare("
            INSERT INTO audit_logs (
                user_id,
                action,
                entity_type,
                entity_id,
                horse_id,
                old_values,
                new_values,
                ip_address,
                user_agent
            )
            VALUES (?, 'UPDATE_HORSE_NOTES', 'HORSE', ?, ?, ?, ?, ?, ?)
        ")->execute([
            $currentUser['id'],
            $horseId,
            $horseId,
            json_encode(['notes' => $oldNotes], JSON_UNESCAPED_UNICODE),
            json_encode(['notes' => $notes], JSON_UNESCAPED_UNICODE),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500)
        ]);

        $pdo->commit();

        echo json_encode([
            'ok' => true,
            'message' => 'تم حفظ الملاحظات.'
        ], JSON_UNESCAPED_UNICODE);

        exit;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        http_response_code(422);

        echo json_encode([
            'ok' => false,
            'message' => ($e instanceof PDOException ? 'تعذر إتمام العملية.' : $e->getMessage())
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}

/* =========================================================
   AJAX: UPDATE PROFILE
   التعديل الكامل متاح فقط لدائرة التسجيل
========================================================= */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'update_profile'
) {
    header('Content-Type: application/json; charset=utf-8');

    try {

        if (!$isRegistrationEditor) {
            http_response_code(403);

            echo json_encode([
                'ok' => false,
                'message' => 'لا تملك صلاحية تعديل ذاتية الخيل.'
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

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

        $parcelNumber =
            trim((string)($_POST['parcel_number'] ?? ''));

        $arabicName =
            trim((string)($_POST['arabic_name'] ?? ''));

        $englishName =
            trim((string)($_POST['english_name'] ?? ''));

        $gender =
            trim((string)($_POST['gender'] ?? ''));

        $birthDate =
            trim((string)($_POST['birth_date'] ?? ''));

        $color =
            trim((string)($_POST['color'] ?? ''));

        $governorateId =
            (int)($_POST['governorate_id'] ?? 0);

        $halterId =
            (int)($_POST['halter_id'] ?? 0);

        $ownerId =
            (int)($_POST['current_owner_id'] ?? 0);

        $breederId =
            (int)($_POST['breeder_id'] ?? 0);

        $horseType =
            trim((string)($_POST['horse_type'] ?? ''));

        $originType =
            trim((string)($_POST['origin_type'] ?? ''));

        $fatherSampleNumber =
            trim((string)($_POST['father_sample_number'] ?? ''));

        $motherSampleNumber =
            trim((string)($_POST['mother_sample_number'] ?? ''));

        $notes =
            trim((string)($_POST['notes'] ?? ''));


        if ($horseId <= 0) {
            throw new RuntimeException(
                'بيانات الخيل غير صحيحة.'
            );
        }

        if (
            $parcelNumber === ''
            || $arabicName === ''
            || $englishName === ''
            || $birthDate === ''
            || $color === ''
        ) {
            throw new RuntimeException(
                'يرجى تعبئة جميع الحقول الأساسية المطلوبة.'
            );
        }

        if (
            !in_array(
                $gender,
                ['M', 'F'],
                true
            )
        ) {
            throw new RuntimeException(
                'الجنس غير صحيح.'
            );
        }

        if (
            !in_array(
                $horseType,
                ['A', 'B', 'C'],
                true
            )
        ) {
            throw new RuntimeException(
                'نوع الخيل غير صحيح.'
            );
        }

        if (
            !in_array(
                $originType,
                ['ARABIC', 'ARABIC_NATIONAL', 'ARABIC_WAHO', 'FOREIGN'],
                true
            )
        ) {
            throw new RuntimeException(
                'تصنيف الخيل غير صحيح.'
            );
        }

        if (
            mb_strlen($englishName) > 17
        ) {
            throw new RuntimeException(
                'اسم الخيل بالإنكليزي يجب ألا يتجاوز 17 محرفاً.'
            );
        }

        if (
            mb_strlen($notes) > 5000
        ) {
            throw new RuntimeException(
                'الملاحظات طويلة جداً.'
            );
        }

        /*
         * التحقق من وجود الخيل وجلب القيم القديمة.
         */
        $oldStmt = $pdo->prepare("
            SELECT
                id,
                parcel_number,
                arabic_name,
                english_name,
                gender,
                birth_date,
                color,
                governorate_id,
                halter_id,
                current_owner_id,
                breeder_id,
                father_horse_id,
                mother_horse_id,
                father_sample_number,
                mother_sample_number,
                horse_type,
                origin_type,
                notes
            FROM horses
            WHERE id = ?
            LIMIT 1
        ");

        $oldStmt->execute([
            $horseId
        ]);

        $oldHorse =
            $oldStmt->fetch();

        if (!$oldHorse) {
            throw new RuntimeException(
                'الخيل غير موجود.'
            );
        }

        /*
         * منع تكرار الاسم العربي أو الإنكليزي.
         */
        $duplicateName = $pdo->prepare("
            SELECT id
            FROM horses
            WHERE
                (
                    arabic_name = ?
                    OR english_name = ?
                )
                AND id <> ?
            LIMIT 1
        ");

        $duplicateName->execute([
            $arabicName,
            $englishName,
            $horseId
        ]);

        if ($duplicateName->fetch()) {
            throw new RuntimeException(
                'اسم الخيل العربي أو الإنكليزي مستخدم مسبقاً.'
            );
        }

        /*
         * التحقق من المحافظة.
         */
        $governorateCheck = $pdo->prepare("
            SELECT id
            FROM governorates
            WHERE id = ?
            LIMIT 1
        ");

        $governorateCheck->execute([
            $governorateId
        ]);

        if (!$governorateCheck->fetch()) {
            throw new RuntimeException(
                'المحافظة المحددة غير صحيحة.'
            );
        }

        /*
         * التحقق من العلاقات الاختيارية.
         */
        foreach (
            [
                ['table' => 'halters', 'id' => $halterId, 'label' => 'الرسن'],
                ['table' => 'owners', 'id' => $ownerId, 'label' => 'المالك'],
                ['table' => 'breeders', 'id' => $breederId, 'label' => 'المولد']
            ]
            as $relation
        ) {

            if ($relation['id'] <= 0) {
                continue;
            }

            $relationStmt =
                $pdo->prepare(
                    "SELECT id
                     FROM {$relation['table']}
                     WHERE id = ?
                     LIMIT 1"
                );

            $relationStmt->execute([
                $relation['id']
            ]);

            if (!$relationStmt->fetch()) {
                throw new RuntimeException(
                    $relation['label']
                    . ' المحدد غير موجود.'
                );
            }
        }

        /*
         * جلب الأب من رقم العينة.
         */
        $fatherHorseId = $fatherSampleNumber==='' && empty($oldHorse['father_sample_number']) ? ((int)$oldHorse['father_horse_id']?:null) : null;

        if ($fatherSampleNumber !== '') {

            $fatherStmt = $pdo->prepare("
                SELECT
                    h.id,
                    h.gender
                FROM horses h
                INNER JOIN samples s
                    ON s.horse_id = h.id
                WHERE s.sample_number = ?
                ORDER BY s.id DESC
                LIMIT 1
            ");

            $fatherStmt->execute([
                $fatherSampleNumber
            ]);

            $father =
                $fatherStmt->fetch();

            if (!$father) {
                throw new RuntimeException(
                    'لم يتم العثور على الأب من رقم العينة المدخل.'
                );
            }

            if ((int)$father['id'] === $horseId) {
                throw new RuntimeException(
                    'لا يمكن أن يكون الخيل أباً لنفسه.'
                );
            }

            if ($father['gender'] !== 'M') {
                throw new RuntimeException(
                    'رقم عينة الأب يعود لخيل ليس ذكراً.'
                );
            }

            $fatherHorseId =
                (int)$father['id'];
        }

        /*
         * جلب الأم من رقم العينة.
         */
        $motherHorseId = $motherSampleNumber==='' && empty($oldHorse['mother_sample_number']) ? ((int)$oldHorse['mother_horse_id']?:null) : null;

        if ($motherSampleNumber !== '') {

            $motherStmt = $pdo->prepare("
                SELECT
                    h.id,
                    h.gender
                FROM horses h
                INNER JOIN samples s
                    ON s.horse_id = h.id
                WHERE s.sample_number = ?
                ORDER BY s.id DESC
                LIMIT 1
            ");

            $motherStmt->execute([
                $motherSampleNumber
            ]);

            $mother =
                $motherStmt->fetch();

            if (!$mother) {
                throw new RuntimeException(
                    'لم يتم العثور على الأم من رقم العينة المدخل.'
                );
            }

            if ((int)$mother['id'] === $horseId) {
                throw new RuntimeException(
                    'لا يمكن أن يكون الخيل أماً لنفسه.'
                );
            }

            if ($mother['gender'] !== 'F') {
                throw new RuntimeException(
                    'رقم عينة الأم يعود لخيل ليست أنثى.'
                );
            }

            $motherHorseId =
                (int)$mother['id'];
        }

        if (
            $fatherHorseId !== null
            && $motherHorseId !== null
            && $fatherHorseId === $motherHorseId
        ) {
            throw new RuntimeException(
                'لا يمكن أن يكون الأب والأم نفس الخيل.'
            );
        }

        /*
         * قاعدة 11 شهراً للأم:
         * لا يسمح بوجود مولود آخر لنفس الأم بفارق أقل من 11 شهراً.
         */
        if ($motherHorseId !== null && ((int)$oldHorse['mother_horse_id']!==$motherHorseId || $oldHorse['birth_date']!==$birthDate)) {

            $pregnancyCheck = $pdo->prepare("
                SELECT
                    id,
                    arabic_name,
                    birth_date
                FROM horses
                WHERE mother_horse_id = ?
                  AND id <> ?
                  AND birth_date > DATE_SUB(?, INTERVAL 11 MONTH)
                  AND birth_date < DATE_ADD(?, INTERVAL 11 MONTH)
                ORDER BY birth_date
                LIMIT 1
            ");

            $pregnancyCheck->execute([
                $motherHorseId,
                $horseId,
                $birthDate,
                $birthDate
            ]);

            $conflict =
                $pregnancyCheck->fetch();

            if ($conflict) {
                throw new RuntimeException(
                    'لا يمكن حفظ التعديل: يوجد مولود آخر لنفس الأم بفارق أقل من 11 شهراً ('
                    . $conflict['arabic_name']
                    . ' - '
                    . $conflict['birth_date']
                    . ').'
                );
            }
        }

        $newValues = [
            'parcel_number' => $parcelNumber,
            'arabic_name' => $arabicName,
            'english_name' => $englishName,
            'gender' => $gender,
            'birth_date' => $birthDate,
            'color' => $color,
            'governorate_id' => $governorateId,
            'halter_id' => $halterId > 0 ? $halterId : null,
            'current_owner_id' => $ownerId > 0 ? $ownerId : null,
            'breeder_id' => $breederId > 0 ? $breederId : null,
            'father_horse_id' => $fatherHorseId,
            'mother_horse_id' => $motherHorseId,
            'father_sample_number' =>
                $fatherSampleNumber !== ''
                    ? $fatherSampleNumber
                    : null,
            'mother_sample_number' =>
                $motherSampleNumber !== ''
                    ? $motherSampleNumber
                    : null,
            'horse_type' => $horseType,
            'origin_type' => $originType,
            'notes' =>
                $notes !== ''
                    ? $notes
                    : null
        ];

        $pdo->beginTransaction();
        \Horses\Services\PedigreeIntegrity::guardProfile($pdo,$horseId,$newValues);

        $update = $pdo->prepare("
            UPDATE horses
            SET
                parcel_number = ?,
                arabic_name = ?,
                english_name = ?,
                gender = ?,
                birth_date = ?,
                color = ?,
                governorate_id = ?,
                halter_id = ?,
                current_owner_id = ?,
                breeder_id = ?,
                father_horse_id = ?,
                mother_horse_id = ?,
                father_sample_number = ?,
                mother_sample_number = ?,
                horse_type = ?,
                origin_type = ?,
                notes = ?,
                updated_by = ?
            WHERE id = ?
        ");

        $update->execute([
            $newValues['parcel_number'],
            $newValues['arabic_name'],
            $newValues['english_name'],
            $newValues['gender'],
            $newValues['birth_date'],
            $newValues['color'],
            $newValues['governorate_id'],
            $newValues['halter_id'],
            $newValues['current_owner_id'],
            $newValues['breeder_id'],
            $newValues['father_horse_id'],
            $newValues['mother_horse_id'],
            $newValues['father_sample_number'],
            $newValues['mother_sample_number'],
            $newValues['horse_type'],
            $newValues['origin_type'],
            $newValues['notes'],
            $currentUser['id'],
            $horseId
        ]);

        $audit = $pdo->prepare("
            INSERT INTO audit_logs
            (
                user_id,
                action,
                entity_type,
                entity_id,
                horse_id,
                old_values,
                new_values,
                ip_address,
                user_agent
            )
            VALUES
            (
                ?,
                'UPDATE_HORSE_PROFILE',
                'HORSE',
                ?,
                ?,
                ?,
                ?,
                ?,
                ?
            )
        ");

        $audit->execute([
            $currentUser['id'],
            $horseId,
            $horseId,
            json_encode(
                $oldHorse,
                JSON_UNESCAPED_UNICODE
            ),
            json_encode(
                $newValues,
                JSON_UNESCAPED_UNICODE
            ),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr(
                (string)(
                    $_SERVER['HTTP_USER_AGENT']
                    ?? ''
                ),
                0,
                500
            )
        ]);

        $pdo->commit();

        echo json_encode([
            'ok' => true,
            'message' => 'تم تحديث ذاتية الخيل بنجاح.'
        ], JSON_UNESCAPED_UNICODE);

        exit;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        if (http_response_code() < 400) {
            http_response_code(422);
        }

        echo json_encode([
            'ok' => false,
            'message' => ($e instanceof PDOException ? 'تعذر إتمام العملية.' : $e->getMessage())
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}


/* =========================================================
   SEARCH
========================================================= */
$query = trim((string)($_GET['q'] ?? ''));

$horse = null;
$images = [];
$samples = [];
$ownershipHistory = [];
$replacementHistory = [];
$importExportHistory = [];
$eventHistory = [];
$auditHistory = [];

if ($query !== '') {

    $horseStmt = $pdo->prepare("
        SELECT
            h.*,

            s.id AS sample_id,
            s.sample_number,
            s.lab_number,
            s.laboratory_result,
            s.notes AS sample_notes,
            s.updated_at AS sample_updated_at,

            g.name_ar AS governorate_name,

            ha.arabic_name AS halter_name_ar,
            ha.english_name AS halter_name_en,

            o.arabic_name AS owner_name_ar,
            o.english_name AS owner_name_en,
            o.phone AS owner_phone,

            b.arabic_name AS breeder_name_ar,
            b.english_name AS breeder_name_en,

            father.arabic_name AS father_name_ar,
            father.english_name AS father_name_en,
            father.birth_date AS father_birth_date,
            father.tattoo_number AS father_tattoo,

            mother.arabic_name AS mother_name_ar,
            mother.english_name AS mother_name_en,
            mother.birth_date AS mother_birth_date,
            mother.tattoo_number AS mother_tattoo

        FROM horses h

        LEFT JOIN samples s
            ON s.id = h.current_sample_id

        LEFT JOIN governorates g
            ON g.id = h.governorate_id

        LEFT JOIN halters ha
            ON ha.id = h.halter_id

        LEFT JOIN owners o
            ON o.id = h.current_owner_id

        LEFT JOIN breeders b
            ON b.id = h.breeder_id

        LEFT JOIN horses father
            ON father.id = h.father_horse_id

        LEFT JOIN horses mother
            ON mother.id = h.mother_horse_id

        WHERE
            s.sample_number = ?
            OR h.tattoo_number = ?
            OR h.ueln = ?

        LIMIT 1
    ");

    $horseStmt->execute([
        $query,
        $query,
        $query
    ]);

    $horse = $horseStmt->fetch();

    if ($horse) {
        $horseId = (int)$horse['id'];

        $stmt = $pdo->prepare("
            SELECT *
            FROM horse_images
            WHERE horse_id = ?
            ORDER BY
                CASE
                    WHEN status = 0 THEN 0
                    WHEN status = 1 THEN 1
                    ELSE 2
                END,
                id
        ");
        $stmt->execute([$horseId]);
        $images = $stmt->fetchAll();

        $stmt = $pdo->prepare("
            SELECT
                s.*,
                u.full_name AS updated_by_name
            FROM samples s
            LEFT JOIN users u ON u.id = s.updated_by
            WHERE s.horse_id = ?
            ORDER BY s.id DESC
        ");
        $stmt->execute([$horseId]);
        $samples = $stmt->fetchAll();

        $stmt = $pdo->prepare("
            SELECT
                oh.*,
                o.arabic_name AS owner_name_ar,
                o.english_name AS owner_name_en,
                u.full_name AS created_by_name
            FROM horse_ownership_history oh
            INNER JOIN owners o ON o.id = oh.owner_id
            LEFT JOIN users u ON u.id = oh.created_by
            WHERE oh.horse_id = ?
            ORDER BY oh.ownership_date DESC, oh.id DESC
        ");
        $stmt->execute([$horseId]);
        $ownershipHistory = $stmt->fetchAll();

        /*
         * جدول sample_replacements تم إنشاؤه في مرحلة العينات المستبعدة.
         * نتحقق من وجوده حتى تعمل الذاتية أيضاً قبل إنشائه في بيئة تجريبية.
         */
        $tableExistsStmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM information_schema.tables
            WHERE table_schema = DATABASE()
              AND table_name = 'sample_replacements'
        ");
        $tableExistsStmt->execute();

        if ((int)$tableExistsStmt->fetchColumn() > 0) {
            $stmt = $pdo->prepare("
                SELECT
                    sr.*,
                    old_parent.arabic_name AS old_parent_name,
                    new_parent.arabic_name AS new_parent_name,
                    u.full_name AS created_by_name
                FROM sample_replacements sr
                LEFT JOIN horses old_parent ON old_parent.id = sr.old_parent_horse_id
                LEFT JOIN horses new_parent ON new_parent.id = sr.new_parent_horse_id
                LEFT JOIN users u ON u.id = sr.created_by
                WHERE sr.horse_id = ?
                ORDER BY sr.id DESC
            ");
            $stmt->execute([$horseId]);
            $replacementHistory = $stmt->fetchAll();
        }

        /* =========================================================
           IMPORT / EXPORT HISTORY
           نتحقق من وجود الجداول حتى تبقى الذاتية تعمل
           في حال لم يتم تركيب قسم الاستيراد والتصدير بعد.
        ========================================================= */

        $tableExistsStmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM information_schema.tables
            WHERE table_schema = DATABASE()
              AND table_name IN (
                  'import_export_operations',
                  'import_export_operation_horses',
                  'import_export_parties'
              )
        ");

        $tableExistsStmt->execute();

        if ((int)$tableExistsStmt->fetchColumn() === 3) {

            $stmt = $pdo->prepare("
                SELECT
                    op.id,
                    op.operation_type,
                    op.counterparty_name,
                    op.country_code,
                    op.operation_date,
                    op.notes,
                    op.created_at,

                    p.arabic_name AS party_name_ar,
                    p.english_name AS party_name_en,

                    u.full_name AS created_by_name

                FROM import_export_operation_horses ioh

                INNER JOIN import_export_operations op
                    ON op.id = ioh.operation_id

                LEFT JOIN import_export_parties p
                    ON p.id = op.party_id

                LEFT JOIN users u
                    ON u.id = op.created_by

                WHERE ioh.horse_id = ?

                ORDER BY
                    op.operation_date DESC,
                    op.id DESC
            ");

            $stmt->execute([$horseId]);

            $importExportHistory =
                $stmt->fetchAll();
        }


        /* =========================================================
           EVENTS HISTORY
           نتحقق من وجود الجداول حتى تبقى الذاتية تعمل
           في حال لم يتم تركيب قسم الفعاليات بعد.
        ========================================================= */

        $tableExistsStmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM information_schema.tables
            WHERE table_schema = DATABASE()
              AND table_name IN (
                  'events',
                  'event_horses'
              )
        ");

        $tableExistsStmt->execute();

        if ((int)$tableExistsStmt->fetchColumn() === 2) {

            $stmt = $pdo->prepare("
                SELECT
                    ev.id,
                    ev.arabic_name,
                    ev.english_name,
                    ev.event_type,
                    ev.location,
                    ev.start_date,
                    ev.end_date,
                    ev.notes,
                    ev.created_at,

                    u.full_name AS created_by_name

                FROM event_horses eh

                INNER JOIN events ev
                    ON ev.id = eh.event_id

                LEFT JOIN users u
                    ON u.id = ev.created_by

                WHERE eh.horse_id = ?

                ORDER BY
                    ev.start_date DESC,
                    ev.id DESC
            ");

            $stmt->execute([$horseId]);

            $eventHistory =
                $stmt->fetchAll();
        }


        $stmt = $pdo->prepare("
            SELECT
                a.*,
                u.full_name AS user_name
            FROM audit_logs a
            LEFT JOIN users u ON u.id = a.user_id
            WHERE a.horse_id = ?
            ORDER BY a.id DESC
            LIMIT 30
        ");
        $stmt->execute([$horseId]);
        $auditHistory = $stmt->fetchAll();
    }
}

/* =========================================================
   EDIT PROFILE LISTS
========================================================= */

$editGovernorates = [];
$editOwners = [];
$editBreeders = [];
$editHalters = [];

if ($isRegistrationEditor) {

    $editGovernorates = $pdo
        ->query("
            SELECT id, name_ar, name_en
            FROM governorates
            ORDER BY name_ar
        ")
        ->fetchAll();

    $editOwners = $pdo
        ->query("
            SELECT id, arabic_name, english_name
            FROM owners
            ORDER BY arabic_name
        ")
        ->fetchAll();

    $editBreeders = $pdo
        ->query("
            SELECT id, arabic_name, english_name
            FROM breeders
            ORDER BY arabic_name
        ")
        ->fetchAll();

    $editHalters = $pdo
        ->query("
            SELECT id, arabic_name, english_name
            FROM halters
            ORDER BY arabic_name
        ")
        ->fetchAll();
}

require dirname(__DIR__,2) . '/Views/horses/profile.php';
