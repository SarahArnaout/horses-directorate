<?php

declare(strict_types=1);

require (dirname(__DIR__,3) . '/horses') . '/../includes/auth_check.php';

requireRole(['ADMIN', 'REGISTRATION_DEPARTMENT']);

require (dirname(__DIR__,3) . '/horses') . '/../db.php';
require (dirname(__DIR__,3) . '/horses') . '/../includes/horse_helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/horses/create');
    exit;
}

function formFail(string $m, array $old = []): never {
    $_SESSION['horse_form_message'] = $m;
    $_SESSION['horse_form_message_type'] = 'error';
    $_SESSION['horse_form_old'] = $old;

    header('Location: ' . BASE_URL . '/horses/create');
    exit;
}

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals(
        $_SESSION['csrf_token'],
        (string) ($_POST['csrf_token'] ?? '')
    )
)
    formFail('انتهت صلاحية الجلسة. أعد تحميل الصفحة.');

$d = [];

foreach ([
    'arabic_name',
    'english_name',
    'birth_date',
    'gender',
    'color',
    'governorate_id',
    'owner_id',
    'stable_id',
    'origin_type',
    'father_reference_type',
    'mother_reference_type',
    'father_tattoo_number',
    'mother_tattoo_number',
    'father_sample_number',
    'mother_sample_number',
    'father_horse_id',
    'mother_horse_id',
    'notes'
] as $k)
    $d[$k] = trim((string) ($_POST[$k] ?? ''));

foreach ([
    'arabic_name',
    'birth_date',
    'gender',
    'color',
    'governorate_id',
    'owner_id',
    'stable_id',
    'origin_type',
    'father_reference_type',
    'mother_reference_type'
] as $k)
    if ($d[$k] === '')
        formFail('يرجى تعبئة جميع الحقول الإلزامية.', $d);

if (
    !in_array($d['gender'], ['M', 'F'], true) ||
    !in_array($d['color'], ['أحمر', 'أشقر', 'أزرق', 'أدهم'], true) ||
    !in_array(
        $d['origin_type'],
        ['ARABIC_NATIONAL', 'ARABIC_WAHO', 'FOREIGN'],
        true
    )
)
    formFail('إحدى القيم المدخلة غير صحيحة.', $d);

foreach (['father_reference_type', 'mother_reference_type'] as $k)
    if (!in_array($d[$k], ['TATTOO', 'SAMPLE'], true))
        formFail('طريقة تعريف الأب أو الأم غير صحيحة.', $d);

$birth = DateTimeImmutable::createFromFormat(
    'Y-m-d',
    $d['birth_date']
);

if (
    !$birth ||
    $birth->format('Y-m-d') !== $d['birth_date'] ||
    $birth > new DateTimeImmutable('today')
)
    formFail('تاريخ الميلاد غير صحيح.', $d);

function normalizeArabicHorseName(string $value): string {
    $value = trim($value);

    $value = str_replace(['أ', 'إ', 'آ', 'ٱ'], 'ا', $value);
    $value = str_replace('ى', 'ي', $value);
    $value = str_replace('ة', 'ه', $value);
    $value = str_replace(['ؤ', 'ئ'], 'ء', $value);

    $value = preg_replace(
        '/[\x{064B}-\x{065F}\x{0670}\x{0640}]/u',
        '',
        $value
    ) ?? $value;

    $value = preg_replace(
        '/[^\x{0621}-\x{063A}\x{0641}-\x{064A}0-9]+/u',
        '',
        $value
    ) ?? $value;

    return mb_strtolower($value, 'UTF-8');
}

$normalizedArabicName = normalizeArabicHorseName($d['arabic_name']);

$nameRows = $pdo->query(
    "SELECT id, arabic_name FROM horses WHERE arabic_name IS NOT NULL AND arabic_name <> ''"
)->fetchAll(PDO::FETCH_ASSOC);

foreach ($nameRows as $nameRow) {
    if (
        normalizeArabicHorseName((string) $nameRow['arabic_name']) ===
        $normalizedArabicName
    ) {
        formFail(
            'اسم الخيل موجود مسبقاً أو مشابه لاسم موجود (مع مراعاة الهمزات و ي/ى و ه/ة). لا يسمح بتكرار الاسم.',
            $d
        );
    }
}

$englishName = trim($d['english_name']);

if ($englishName === '') {
    $englishName = horseArabicToEnglish($d['arabic_name']);
}

if (mb_strlen($englishName, 'UTF-8') > 150) {
    formFail('الاسم الإنكليزي طويل جداً.', $d);
}

$enCheck = $pdo->prepare(
    'SELECT id FROM horses WHERE LOWER(english_name)=LOWER(?) LIMIT 1'
);

$enCheck->execute([$englishName]);

if ($enCheck->fetchColumn()) {
    formFail('الاسم الإنكليزي موجود مسبقاً.', $d);
}

function resolveParent(
    PDO $pdo,
    string $type,
    string $tattoo,
    string $sampleNumber,
    string $postedId,
    string $parentLabel
): ?array {

    $expected = $postedId !== '' ? (int) $postedId : 0;

    if ($type === 'TATTOO') {

        if ($tattoo === '')
            throw new RuntimeException(
                "رقم وشم {$parentLabel} مطلوب عند اختيار تم الوشم."
            );

        $s = $pdo->prepare("
            SELECT h.id,h.gender,h.current_owner_id,h.halter_id,h.breeder_id,h.tattoo_status,
                   s.sample_number,s.lab_number
            FROM horses h
            LEFT JOIN samples s ON s.id=h.current_sample_id
            WHERE TRIM(h.tattoo_number)=TRIM(?)
            LIMIT 1
        ");

        $s->execute([$tattoo]);

        $p = $s->fetch(PDO::FETCH_ASSOC);

        if (!$p)
            throw new RuntimeException(
                "لم يتم العثور على {$parentLabel} برقم الوشم المدخل."
            );

    } elseif ($type === 'SAMPLE') {

        if ($sampleNumber === '')
            throw new RuntimeException(
                "رقم عينة {$parentLabel} مطلوب عند اختيار غير موشوم."
            );

        $s = $pdo->prepare("
            SELECT h.id,h.gender,h.current_owner_id,h.halter_id,h.breeder_id,h.tattoo_status,
                   s.sample_number,s.lab_number
            FROM samples s
            INNER JOIN horses h ON h.id=s.horse_id
            WHERE TRIM(s.sample_number)=TRIM(?)
            LIMIT 1
        ");

        $s->execute([$sampleNumber]);

        $p = $s->fetch(PDO::FETCH_ASSOC);

        if (!$p)
            throw new RuntimeException(
                "لم يتم العثور على {$parentLabel} مرتبط برقم العينة المدخل."
            );

    } else {

        throw new RuntimeException(
            'طريقة تعريف الأب أو الأم غير صحيحة.'
        );
    }

    if ($expected && $expected !== (int) $p['id'])
        throw new RuntimeException(
            "بيانات {$parentLabel} تغيرت، أعد عملية الجلب."
        );

    return $p;
}

try {

    $father = resolveParent(
        $pdo,
        $d['father_reference_type'],
        $d['father_tattoo_number'],
        $d['father_sample_number'],
        $d['father_horse_id'],
        'الأب'
    );

    $mother = resolveParent(
        $pdo,
        $d['mother_reference_type'],
        $d['mother_tattoo_number'],
        $d['mother_sample_number'],
        $d['mother_horse_id'],
        'الأم'
    );

} catch (RuntimeException $e) {

    formFail($e instanceof PDOException ? 'تعذر إتمام العملية. حاول لاحقاً.' : $e->getMessage(), $d);
}

if ($father && $father['gender'] !== 'M')
    formFail('الخيل المحدد كأب ليس ذكراً.', $d);

if ($mother && $mother['gender'] !== 'F')
    formFail('الخيل المحدد كأم ليس أنثى.', $d);

if (
    $father &&
    $mother &&
    (int) $father['id'] === (int) $mother['id']
)
    formFail('لا يمكن أن يكون الأب والأم نفس الخيل.', $d);

if ($mother) {

    $q = $pdo->prepare(
        "SELECT arabic_name,birth_date FROM horses WHERE mother_horse_id=? AND birth_date BETWEEN DATE_SUB(?,INTERVAL 11 MONTH) AND DATE_ADD(?,INTERVAL 11 MONTH) LIMIT 1"
    );

    $q->execute([
        (int) $mother['id'],
        $d['birth_date'],
        $d['birth_date']
    ]);

    if ($near = $q->fetch(PDO::FETCH_ASSOC))
        formFail(
            'لا يمكن الحفظ: يوجد مولود آخر لنفس الأم بفاصل أقل من 11 شهراً (' .
            $near['arabic_name'] .
            ' - ' .
            $near['birth_date'] .
            ').',
            $d
        );
}

$ownerId = (int) $d['owner_id'];

$ownerCheck = $pdo->prepare(
    'SELECT id FROM owners WHERE id=? LIMIT 1'
);

$ownerCheck->execute([$ownerId]);

if (!$ownerCheck->fetchColumn())
    formFail('المالك المحدد غير موجود.', $d);

$stableId = (int) $d['stable_id'];

$stableCheck = $pdo->prepare(
    'SELECT id FROM owner_stables WHERE id=? AND owner_id=? LIMIT 1'
);

$stableCheck->execute([
    $stableId,
    $ownerId
]);

if (!$stableCheck->fetchColumn())
    formFail(
        'المربط / الإسطبل المحدد لا يتبع للمالك المختار.',
        $d
    );

$halterId = $mother && $mother['halter_id']
    ? (int) $mother['halter_id']
    : null;

$breederId = $mother && $mother['breeder_id']
    ? (int) $mother['breeder_id']
    : null;

function checkedImage(array $f, string $label): array {

    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK)
        throw new RuntimeException("يرجى رفع {$label}.");

    if (($f['size'] ?? 0) > 5 * 1024 * 1024)
        throw new RuntimeException("حجم {$label} أكبر من 5MB.");

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed[$mime]) || !\Horses\Services\DocumentService::validImage($f, $allowed[$mime]))
        throw new RuntimeException("صيغة {$label} غير مسموحة.");

    return [
        'tmp' => $f['tmp_name'],
        'ext' => $allowed[$mime]
    ];
}

try {

    $main = checkedImage(
        $_FILES['horse_image_status_0'] ?? [],
        'الصورة الرئيسية'
    );

    $extra = [];

    $files = $_FILES['horse_images_status_1'] ?? null;

    if (
        !$files ||
        !isset($files['name']) ||
        !is_array($files['name'])
    )
        throw new RuntimeException(
            'يرجى رفع صورة إضافية واحدة على الأقل.'
        );

    for ($i = 0; $i < count($files['name']); $i++) {

        if (trim((string) $files['name'][$i]) === '')
            continue;

        $extra[] = checkedImage(
            [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i] ?? '',
                'tmp_name' => $files['tmp_name'][$i] ?? '',
                'error' => $files['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size' => $files['size'][$i] ?? 0
            ],
            'الصورة الإضافية رقم ' . ($i + 1)
        );
    }

    if (count($extra) < 1)
        throw new RuntimeException(
            'يرجى رفع صورة إضافية واحدة على الأقل.'
        );

    if (count($extra) > 5)
        throw new RuntimeException(
            'يمكن رفع 5 صور إضافية كحد أقصى.'
        );

} catch (RuntimeException $e) {

    formFail($e instanceof PDOException ? 'تعذر إتمام العملية. حاول لاحقاً.' : $e->getMessage(), $d);
}

$uploadRoot = dirname((dirname(__DIR__,3) . '/horses')) . '/uploads/horses';

if (
    !is_dir($uploadRoot) &&
    !mkdir($uploadRoot, 0755, true)
)
    formFail('تعذر إنشاء مجلد الصور.', $d);

$moved = [];

try {

    $pdo->beginTransaction();
    $repo = new \Horses\Models\HorseRepository($pdo);
    $graph=$repo->graph(true);
    \Horses\Services\PedigreeIntegrity::validate($graph,0,['gender'=>$d['gender'],'birth_date'=>$d['birth_date'],'father_horse_id'=>$father?(int)$father['id']:null,'mother_horse_id'=>$mother?(int)$mother['id']:null]);
    \Horses\Services\PedigreeIntegrity::assertMotherInterval($pdo,0,$mother?(int)$mother['id']:0,$d['birth_date']);
    $repo->assertStableOwner($stableId,$ownerId);
    // Re-read maternal attributes under the graph lock.
    if($mother){$mr=$graph[(int)$mother['id']];$halterId=$mr['halter_id']?(int)$mr['halter_id']:null;$breederId=$mr['breeder_id']?(int)$mr['breeder_id']:null;}


    $stmt = $pdo->prepare(
        "INSERT INTO horses(parcel_number,arabic_name,english_name,gender,birth_date,color,governorate_id,halter_id,current_owner_id,stable_id,breeder_id,father_horse_id,mother_horse_id,father_sample_number,mother_sample_number,horse_type,origin_type,tattoo_status,registration_status,father_reference_type,mother_reference_type,notes,created_by,updated_by) VALUES(NULL,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'NOT_TATTOOED','WAITING_SAMPLE',?,?,?,?,?)"
    );

    $fatherSampleNumber = $father && !empty($father['sample_number'])
        ? (string) $father['sample_number']
        : null;

    $motherSampleNumber = $mother && !empty($mother['sample_number'])
        ? (string) $mother['sample_number']
        : null;

    $stmt->execute([
        $d['arabic_name'],
        $englishName,
        $d['gender'],
        $d['birth_date'],
        $d['color'],
        (int) $d['governorate_id'],
        $halterId,
        $ownerId,
        $stableId,
        $breederId,
        $father ? (int) $father['id'] : null,
        $mother ? (int) $mother['id'] : null,
        $fatherSampleNumber,
        $motherSampleNumber,
        null,
        $d['origin_type'],
        $d['father_reference_type'],
        $d['mother_reference_type'],
        $d['notes'] !== '' ? $d['notes'] : null,
        $currentUser['id'],
        $currentUser['id']
    ]);

    $horseId = (int) $pdo->lastInsertId();

    $ins = $pdo->prepare(
        'INSERT INTO horse_images(horse_id,image_url,status,created_by) VALUES(?,?,?,?)'
    );

    $save = function (array $img, int $status) use (
        $uploadRoot,
        $horseId,
        $ins,
        &$moved,
        $currentUser
    ) {

        $fn = 'horse_' .
            $horseId .
            '_' .
            $status .
            '_' .
            bin2hex(random_bytes(8)) .
            '.' .
            $img['ext'];

        $dest = $uploadRoot . '/' . $fn;

        if (!move_uploaded_file($img['tmp'], $dest))
            throw new RuntimeException('تعذر حفظ صورة الخيل.');

        $moved[] = $dest;

        $ins->execute([
            $horseId,
            'uploads/horses/' . $fn,
            $status,
            $currentUser['id']
        ]);
    };

    $save($main, 0);

    foreach ($extra as $img)
        $save($img, 1);

    $pdo->prepare(
        "INSERT INTO audit_logs(user_id,action,entity_type,entity_id,horse_id,new_values,ip_address,user_agent) VALUES(?,'CREATE_WAITING_SAMPLE','HORSE',?,?,?,?,?)"
    )->execute([
        $currentUser['id'],
        $horseId,
        $horseId,
        json_encode(
            [
                'arabic_name' => $d['arabic_name'],
                'english_name' => $englishName,
                'registration_status' => 'WAITING_SAMPLE',
                'father_reference_type' => $d['father_reference_type'],
                'mother_reference_type' => $d['mother_reference_type']
            ],
            JSON_UNESCAPED_UNICODE
        ),
        $_SERVER['REMOTE_ADDR'] ?? null,
        substr(
            (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''),
            0,
            500
        )
    ]);

    $pdo->commit();

    $_SESSION['horse_form_message'] = 'تم تسجيل الخيل وإرساله إلى دائرة العينات لاستكمال رقم العينة ورقم الطرد.';

    $_SESSION['horse_form_message_type'] = 'success';

    header('Location: ' . BASE_URL . '/horses/create');
    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction())
        $pdo->rollBack();

    foreach ($moved as $f)
        if (is_file($f))
            @unlink($f);

    formFail(
        ($e instanceof RuntimeException&&!($e instanceof PDOException)?$e->getMessage():'تعذر حفظ الخيل. تحقق من البيانات.'),
        $d
    );
}
