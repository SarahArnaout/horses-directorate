<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/pedigree') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'PEDIGREE_DEPARTMENT']);
require (dirname(__DIR__,3) . '/pedigree') . '/../db.php';

$activePage = 'pedigree-structure';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function genderText(?string $gender): string
{
    return $gender === 'M'
        ? 'ذكر'
        : ($gender === 'F' ? 'أنثى' : '—');
}

function relationLabel(string $path): string
{
    if ($path === '') {
        return 'الخيل الحالي';
    }

    $map = [
        'F' => 'الأب',
        'M' => 'الأم',
        'FF' => 'جد الأب',
        'FM' => 'جدة الأب',
        'MF' => 'جد الأم',
        'MM' => 'جدة الأم',
    ];

    if (isset($map[$path])) {
        return $map[$path];
    }

    $parts = [];

    foreach (str_split($path) as $index => $part) {
        if ($index === 0) {
            $parts[] = $part === 'F' ? 'الأب' : 'الأم';
        } else {
            $parts[] = $part === 'F' ? 'أب' : 'أم';
        }
    }

    return implode(' ← ', $parts);
}

function redirectBackWithMessage(
    string $message,
    string $type = 'success'
): never {

    $_SESSION['pedigree_structure_message'] = $message;
    $_SESSION['pedigree_structure_message_type'] = $type;

    $query = [];

    $tattooFrom = trim((string)($_POST['return_tattoo_from'] ?? ''));
    $tattooTo = trim((string)($_POST['return_tattoo_to'] ?? ''));
    $generation = (int)($_POST['return_generation'] ?? 2);
    $page = (int)($_POST['return_page'] ?? 1);

    if ($tattooFrom !== '') {
        $query['tattoo_from'] = $tattooFrom;
    }

    if ($tattooTo !== '') {
        $query['tattoo_to'] = $tattooTo;
    }

    $query['generation'] = max(1, min(5, $generation));
    $query['page'] = max(1, $page);

    header(
        'Location: '
        . BASE_URL
        . '/pedigree/pedigree.php?'
        . http_build_query($query)
    );

    exit;
}

function checkHorseDuplicates(
    PDO $pdo,
    string $arabicName,
    string $englishName,
    ?string $tattooNumber,
    ?int $excludeHorseId = null
): void {

    $sql = "
        SELECT
            id,
            arabic_name,
            english_name,
            tattoo_number
        FROM horses
        WHERE (
            arabic_name = ?
            OR english_name = ?
    ";

    $params = [
        $arabicName,
        $englishName
    ];

    if ($tattooNumber !== null && $tattooNumber !== '') {
        $sql .= " OR tattoo_number = ? ";
        $params[] = $tattooNumber;
    }

    $sql .= ")";

    if ($excludeHorseId !== null) {
        $sql .= " AND id <> ? ";
        $params[] = $excludeHorseId;
    }

    $sql .= " LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $duplicate = $stmt->fetch();

    if (!$duplicate) {
        return;
    }

    if ($duplicate['arabic_name'] === $arabicName) {
        throw new RuntimeException('الاسم العربي مستخدم لخيل آخر.');
    }

    if ($duplicate['english_name'] === $englishName) {
        throw new RuntimeException('الاسم الإنكليزي مستخدم لخيل آخر.');
    }

    if (
        $tattooNumber !== null
        && $tattooNumber !== ''
        && $duplicate['tattoo_number'] === $tattooNumber
    ) {
        throw new RuntimeException('رقم الوشم مستخدم لخيل آخر.');
    }
}

/* =========================================================
   CSRF + MESSAGE
========================================================= */

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message =
    $_SESSION['pedigree_structure_message']
    ?? null;

$messageType =
    $_SESSION['pedigree_structure_message_type']
    ?? 'success';

unset(
    $_SESSION['pedigree_structure_message'],
    $_SESSION['pedigree_structure_message_type']
);

/* =========================================================
   FORM LISTS
========================================================= */

$breeders = $pdo->query("
    SELECT
        id,
        arabic_name
    FROM breeders
    ORDER BY arabic_name
")->fetchAll();

$halters = $pdo->query("
    SELECT
        id,
        arabic_name
    FROM halters
    ORDER BY arabic_name
")->fetchAll();

$governorates = $pdo->query("
    SELECT
        id,
        name_ar
    FROM governorates
    ORDER BY id
")->fetchAll();

/* =========================================================
   CURRENT PEDIGREE BOOK VERSION
========================================================= */

$bookSettingsStmt = $pdo->query("
    SELECT edition_title, edition_year
    FROM pedigree_book_settings
    WHERE id = 1
    LIMIT 1
");

$bookSettings = $bookSettingsStmt->fetch(PDO::FETCH_ASSOC) ?: [];

$bookEditionTitle = trim((string)($bookSettings['edition_title'] ?? ''));
$bookEditionYear  = trim((string)($bookSettings['edition_year'] ?? ''));

$bookVersion = trim(
    $bookEditionTitle
    . ($bookEditionYear !== '' ? ' - ' . $bookEditionYear : '')
);

if ($bookVersion === '') {
    $bookVersion = 'كتاب الأنساب';
}

/* =========================================================
   APPROVE / LOCK HORSES IN PEDIGREE BOOK
========================================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'approve_pedigree_book_range'
) {
    try {
        if (
            empty($_SESSION['csrf_token'])
            || !hash_equals(
                $_SESSION['csrf_token'],
                (string)($_POST['csrf_token'] ?? '')
            )
        ) {
            throw new RuntimeException('انتهت صلاحية الجلسة. أعد تحميل الصفحة.');
        }

        $approveTattooFrom = trim((string)($_POST['tattoo_from'] ?? ''));
        $approveTattooTo   = trim((string)($_POST['tattoo_to'] ?? ''));
        $approveGeneration = max(1, min(5, (int)($_POST['generation'] ?? 2)));
        $approvePage       = max(1, (int)($_POST['page'] ?? 1));

        if ($approveTattooFrom === '' || $approveTattooTo === '') {
            throw new RuntimeException('يجب تحديد رقم الوشم من وإلى قبل اعتماد الكتاب.');
        }

        if (!ctype_digit($approveTattooFrom) || !ctype_digit($approveTattooTo)) {
            throw new RuntimeException('أرقام الوشم من وإلى يجب أن تكون أرقاماً صحيحة.');
        }

        $fromNumber = (int)$approveTattooFrom;
        $toNumber   = (int)$approveTattooTo;

        if ($fromNumber > $toNumber) {
            throw new RuntimeException('رقم الوشم من يجب أن يكون أصغر من أو يساوي رقم الوشم إلى.');
        }

        $rangeCountStmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM horses h
            WHERE h.tattoo_number REGEXP '^[0-9]+$'
              AND CAST(h.tattoo_number AS UNSIGNED) BETWEEN ? AND ?
        ");
        $rangeCountStmt->execute([$fromNumber, $toNumber]);
        $horsesInRange = (int)$rangeCountStmt->fetchColumn();

        if ($horsesInRange < 1) {
            throw new RuntimeException('لا توجد خيول ضمن مجال أرقام الوشم المحدد.');
        }

        $pdo->beginTransaction();
        $insertStmt = $pdo->prepare("
            INSERT INTO pedigree_book_printed_horses
            (
                horse_id,
                tattoo_number,
                book_version,
                arabic_name_snapshot,
                english_name_snapshot,
                governorate_id_snapshot,
                printed_by
            )
            SELECT
                h.id,
                h.tattoo_number,
                :book_version,
                h.arabic_name,
                h.english_name,
                h.governorate_id,
                :printed_by
            FROM horses h
            WHERE h.tattoo_number REGEXP '^[0-9]+$'
              AND CAST(h.tattoo_number AS UNSIGNED) BETWEEN :tattoo_from AND :tattoo_to
              AND NOT EXISTS (
                    SELECT 1
                    FROM pedigree_book_printed_horses pbh
                    WHERE pbh.horse_id = h.id
                      AND pbh.book_version = :book_version_check
              )
        ");

        $insertStmt->execute([
            ':book_version' => $bookVersion,
            ':printed_by' => $currentUser['id'] ?? null,
            ':tattoo_from' => $fromNumber,
            ':tattoo_to' => $toNumber,
            ':book_version_check' => $bookVersion,
        ]);

        $newlyApproved = $insertStmt->rowCount();

        $approvedCountStmt = $pdo->prepare("
            SELECT COUNT(DISTINCT pbh.horse_id)
            FROM pedigree_book_printed_horses pbh
            WHERE pbh.book_version = ?
              AND pbh.tattoo_number REGEXP '^[0-9]+$'
              AND CAST(pbh.tattoo_number AS UNSIGNED) BETWEEN ? AND ?
        ");
        $approvedCountStmt->execute([$bookVersion, $fromNumber, $toNumber]);
        $approvedTotal = (int)$approvedCountStmt->fetchColumn();

        $auditStmt = $pdo->prepare("
            INSERT INTO audit_logs
            (user_id, action, entity_type, entity_id, horse_id, old_values, new_values, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $auditStmt->execute([
            $currentUser['id'] ?? null,
            'APPROVE_PEDIGREE_BOOK_RANGE',
            'PEDIGREE_BOOK',
            null,
            null,
            null,
            json_encode([
                'book_version' => $bookVersion,
                'tattoo_from' => $fromNumber,
                'tattoo_to' => $toNumber,
                'horses_in_range' => $horsesInRange,
                'newly_approved' => $newlyApproved,
                'approved_total' => $approvedTotal,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500),
        ]);

        $pdo->commit();

        $_SESSION['pedigree_structure_message'] = $newlyApproved > 0
            ? 'تم اعتماد ' . number_format($newlyApproved) . ' خيل في نسخة كتاب الأنساب الحالية، وأصبح تغيير أسمائها ممنوعاً.'
            : 'جميع الخيول ضمن هذا المجال معتمدة مسبقاً في نسخة كتاب الأنساب الحالية.';
        $_SESSION['pedigree_structure_message_type'] = 'success';

        header(
            'Location: ' . BASE_URL . '/pedigree/pedigree.php?' . http_build_query([
                'tattoo_from' => $approveTattooFrom,
                'tattoo_to' => $approveTattooTo,
                'generation' => $approveGeneration,
                'page' => $approvePage,
            ])
        );
        exit;

    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['pedigree_structure_message'] = ($ex instanceof PDOException ? 'تعذر إتمام العملية.' : $ex->getMessage());
        $_SESSION['pedigree_structure_message_type'] = 'error';

        header(
            'Location: ' . BASE_URL . '/pedigree/pedigree.php?' . http_build_query([
                'tattoo_from' => $_POST['tattoo_from'] ?? '',
                'tattoo_to' => $_POST['tattoo_to'] ?? '',
                'generation' => max(1, min(5, (int)($_POST['generation'] ?? 2))),
                'page' => max(1, (int)($_POST['page'] ?? 1)),
            ])
        );
        exit;
    }
}


/* =========================================================
   UPDATE EXISTING HORSE
========================================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'update_ancestor'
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

        $arabicName =
            trim((string)($_POST['arabic_name'] ?? ''));

        $englishName =
            trim((string)($_POST['english_name'] ?? ''));

        $tattooNumber =
            trim((string)($_POST['tattoo_number'] ?? ''));

        $parcelNumber =
            trim((string)($_POST['parcel_number'] ?? ''));

        $breederId =
            (int)($_POST['breeder_id'] ?? 0);

        $halterId =
            (int)($_POST['halter_id'] ?? 0);

        $gender =
            trim((string)($_POST['gender'] ?? ''));

        $color =
            trim((string)($_POST['color'] ?? ''));

        $birthDate =
            trim((string)($_POST['birth_date'] ?? ''));

        $governorateId =
            (int)($_POST['governorate_id'] ?? 0);

        $horseType =
            trim((string)($_POST['horse_type'] ?? ''));

        if ($horseId < 1) {
            throw new RuntimeException('الخيل المحدد غير صالح.');
        }

        if (
            $arabicName === ''
            || $englishName === ''
            || $parcelNumber === ''
            || $gender === ''
            || $color === ''
            || $birthDate === ''
            || $governorateId < 1
            || $horseType === ''
        ) {
            throw new RuntimeException(
                'يرجى تعبئة جميع الحقول المطلوبة.'
            );
        }

        if (
            !in_array(
                $gender,
                ['M', 'F'],
                true
            )
        ) {
            throw new RuntimeException('الجنس غير صحيح.');
        }

        if (
            !in_array(
                $horseType,
                ['A', 'B', 'C'],
                true
            )
        ) {
            throw new RuntimeException('نوع الخيل غير صحيح.');
        }

        if (mb_strlen($englishName) > 17) {
            throw new RuntimeException(
                'الاسم الإنكليزي لا يمكن أن يتجاوز 17 محرفاً.'
            );
        }

        $oldStmt = $pdo->prepare("
            SELECT
                id,
                parcel_number,
                arabic_name,
                english_name,
                tattoo_number,
                breeder_id,
                halter_id,
                gender,
                color,
                birth_date,
                governorate_id,
                horse_type
            FROM horses
            WHERE id = ?
            LIMIT 1
        ");

        $oldStmt->execute([$horseId]);

        $oldHorse = $oldStmt->fetch();

        if (!$oldHorse) {
            throw new RuntimeException('الخيل غير موجود.');
        }

        checkHorseDuplicates(
            $pdo,
            $arabicName,
            $englishName,
            $tattooNumber !== '' ? $tattooNumber : null,
            $horseId
        );

        $newValues = [
            'parcel_number' => $parcelNumber,
            'arabic_name' => $arabicName,
            'english_name' => $englishName,
            'tattoo_number' => $tattooNumber !== '' ? $tattooNumber : null,
            'breeder_id' => $breederId > 0 ? $breederId : null,
            'halter_id' => $halterId > 0 ? $halterId : null,
            'gender' => $gender,
            'color' => $color,
            'birth_date' => $birthDate,
            'governorate_id' => $governorateId,
            'horse_type' => $horseType,
        ];

        $pdo->beginTransaction();
        \Horses\Services\PedigreeIntegrity::guardProfile($pdo,$horseId,$newValues);

        $updateStmt = $pdo->prepare("
            UPDATE horses
            SET
                parcel_number = ?,
                arabic_name = ?,
                english_name = ?,
                tattoo_number = ?,
                breeder_id = ?,
                halter_id = ?,
                gender = ?,
                color = ?,
                birth_date = ?,
                governorate_id = ?,
                horse_type = ?,
                updated_by = ?
            WHERE id = ?
        ");

        $updateStmt->execute([
            $newValues['parcel_number'],
            $newValues['arabic_name'],
            $newValues['english_name'],
            $newValues['tattoo_number'],
            $newValues['breeder_id'],
            $newValues['halter_id'],
            $newValues['gender'],
            $newValues['color'],
            $newValues['birth_date'],
            $newValues['governorate_id'],
            $newValues['horse_type'],
            $currentUser['id'] ?? null,
            $horseId
        ]);

        $auditStmt = $pdo->prepare("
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
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $auditStmt->execute([
            $currentUser['id'] ?? null,
            'UPDATE_PEDIGREE_ANCESTOR',
            'HORSE',
            $horseId,
            $horseId,
            json_encode(
                $oldHorse,
                JSON_UNESCAPED_UNICODE
                | JSON_UNESCAPED_SLASHES
            ),
            json_encode(
                $newValues,
                JSON_UNESCAPED_UNICODE
                | JSON_UNESCAPED_SLASHES
            ),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr(
                (string)($_SERVER['HTTP_USER_AGENT'] ?? ''),
                0,
                500
            )
        ]);

        $pdo->commit();

        redirectBackWithMessage(
            'تم تعديل بيانات الخيل ضمن شجرة الأنساب بنجاح.'
        );

    } catch (Throwable $ex) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        redirectBackWithMessage(
            ($ex instanceof PDOException ? 'تعذر إتمام العملية.' : $ex->getMessage()),
            'error'
        );
    }
}

/* =========================================================
   CREATE MISSING ANCESTOR AND LINK IT
========================================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'create_missing_ancestor'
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

        $childHorseId =
            (int)($_POST['child_horse_id'] ?? 0);

        $parentType =
            trim((string)($_POST['parent_type'] ?? ''));

        $arabicName =
            trim((string)($_POST['arabic_name'] ?? ''));

        $englishName =
            trim((string)($_POST['english_name'] ?? ''));

        $tattooNumber =
            trim((string)($_POST['tattoo_number'] ?? ''));

        $parcelNumber =
            trim((string)($_POST['parcel_number'] ?? ''));

        $breederId =
            (int)($_POST['breeder_id'] ?? 0);

        $halterId =
            (int)($_POST['halter_id'] ?? 0);

        $color =
            trim((string)($_POST['color'] ?? ''));

        $birthDate =
            trim((string)($_POST['birth_date'] ?? ''));

        $governorateId =
            (int)($_POST['governorate_id'] ?? 0);

        $horseType =
            trim((string)($_POST['horse_type'] ?? ''));

        if ($childHorseId < 1) {
            throw new RuntimeException(
                'الخيل الابن المحدد غير صالح.'
            );
        }

        if (
            !in_array(
                $parentType,
                ['F', 'M'],
                true
            )
        ) {
            throw new RuntimeException(
                'نوع القرابة غير صحيح.'
            );
        }

        if (
            $arabicName === ''
            || $englishName === ''
            || $parcelNumber === ''
            || $color === ''
            || $birthDate === ''
            || $governorateId < 1
            || $horseType === ''
        ) {
            throw new RuntimeException(
                'يرجى تعبئة جميع الحقول المطلوبة للخيل الجديد.'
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

        if (mb_strlen($englishName) > 17) {
            throw new RuntimeException(
                'الاسم الإنكليزي لا يمكن أن يتجاوز 17 محرفاً.'
            );
        }

        $gender =
            $parentType === 'F'
                ? 'M'
                : 'F';

        $childStmt = $pdo->prepare("
            SELECT
                id,
                arabic_name,
                father_horse_id,
                mother_horse_id
            FROM horses
            WHERE id = ?
            LIMIT 1
        ");

        $childStmt->execute([
            $childHorseId
        ]);

        $child = $childStmt->fetch();

        if (!$child) {
            throw new RuntimeException(
                'الخيل الابن غير موجود.'
            );
        }

        if (
            $parentType === 'F'
            && !empty($child['father_horse_id'])
        ) {
            throw new RuntimeException(
                'الأب مسجل مسبقاً لهذا الخيل.'
            );
        }

        if (
            $parentType === 'M'
            && !empty($child['mother_horse_id'])
        ) {
            throw new RuntimeException(
                'الأم مسجلة مسبقاً لهذا الخيل.'
            );
        }

        checkHorseDuplicates(
            $pdo,
            $arabicName,
            $englishName,
            $tattooNumber !== '' ? $tattooNumber : null
        );

        $pdo->beginTransaction();

        $graph=(new \Horses\Models\HorseRepository($pdo))->graph(true);
        $childLocked=$graph[$childHorseId]??null;
        if(!$childLocked||!\Horses\Services\PedigreeIntegrity::validDate($birthDate)||$birthDate>=$childLocked['birth_date'])throw new RuntimeException('تاريخ ميلاد الأصل يجب أن يسبق ميلاد المولود.');
        \Horses\Services\PedigreeIntegrity::order($graph);
        $insertStmt = $pdo->prepare("
            INSERT INTO horses
            (
                parcel_number,
                arabic_name,
                english_name,
                gender,
                birth_date,
                color,
                governorate_id,
                halter_id,
                breeder_id,
                tattoo_number,
                horse_type,
                created_by,
                updated_by
            )
            VALUES
            (
                ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?
            )
        ");

        $insertStmt->execute([
            $parcelNumber,
            $arabicName,
            $englishName,
            $gender,
            $birthDate,
            $color,
            $governorateId,
            $halterId > 0 ? $halterId : null,
            $breederId > 0 ? $breederId : null,
            $tattooNumber !== '' ? $tattooNumber : null,
            $horseType,
            $currentUser['id'] ?? null,
            $currentUser['id'] ?? null
        ]);

        $newHorseId =
            (int)$pdo->lastInsertId();

        if ($parentType === 'F') {

            $linkStmt = $pdo->prepare("
                UPDATE horses
                SET
                    father_horse_id = ?,
                    updated_by = ?
                WHERE id = ?
                  AND father_horse_id IS NULL
            ");

        } else {

            $linkStmt = $pdo->prepare("
                UPDATE horses
                SET
                    mother_horse_id = ?,
                    updated_by = ?
                WHERE id = ?
                  AND mother_horse_id IS NULL
            ");
        }

        $linkStmt->execute([
            $newHorseId,
            $currentUser['id'] ?? null,
            $childHorseId
        ]);

        if ($linkStmt->rowCount() !== 1) {
            throw new RuntimeException(
                'تعذر ربط الخيل الجديد في شجرة النسب.'
            );
        }

        require_once (dirname(__DIR__,3) . '/pedigree') . '/../includes/parentage.php';
        recalculateHorseAndDescendants($pdo,$childHorseId,(int)$currentUser['id']);

        $auditStmt = $pdo->prepare("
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
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $auditStmt->execute([
            $currentUser['id'] ?? null,
            'CREATE_PEDIGREE_ANCESTOR',
            'HORSE',
            $newHorseId,
            $newHorseId,
            null,
            json_encode(
                [
                    'new_horse_id' => $newHorseId,
                    'arabic_name' => $arabicName,
                    'english_name' => $englishName,
                    'tattoo_number' => $tattooNumber !== '' ? $tattooNumber : null,
                    'parcel_number' => $parcelNumber,
                    'gender' => $gender,
                    'birth_date' => $birthDate,
                    'color' => $color,
                    'governorate_id' => $governorateId,
                    'horse_type' => $horseType,
                    'breeder_id' => $breederId > 0 ? $breederId : null,
                    'halter_id' => $halterId > 0 ? $halterId : null,
                    'linked_to_child_id' => $childHorseId,
                    'relation' => $parentType === 'F'
                        ? 'FATHER'
                        : 'MOTHER',
                ],
                JSON_UNESCAPED_UNICODE
                | JSON_UNESCAPED_SLASHES
            ),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr(
                (string)($_SERVER['HTTP_USER_AGENT'] ?? ''),
                0,
                500
            )
        ]);

        $pdo->commit();

        redirectBackWithMessage(
            $parentType === 'F'
                ? 'تمت إضافة الأب الناقص وربطه في شجرة النسب.'
                : 'تمت إضافة الأم الناقصة وربطها في شجرة النسب.'
        );

    } catch (Throwable $ex) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        redirectBackWithMessage(
            ($ex instanceof PDOException ? 'تعذر إتمام العملية.' : $ex->getMessage()),
            'error'
        );
    }
}

/* =========================================================
   FILTERS
========================================================= */

$tattooFrom =
    trim((string)($_GET['tattoo_from'] ?? ''));

$tattooTo =
    trim((string)($_GET['tattoo_to'] ?? ''));

$generation =
    (int)($_GET['generation'] ?? 2);

if ($generation < 1) {
    $generation = 1;
}

if ($generation > 5) {
    $generation = 5;
}

$hasSearch =
    $tattooFrom !== ''
    || $tattooTo !== '';

$where = [];
$params = [];

if ($tattooFrom !== '') {

    $where[] = "
        h.tattoo_number REGEXP '^[0-9]+$'
        AND CAST(h.tattoo_number AS UNSIGNED) >= ?
    ";

    $params[] =
        (int)$tattooFrom;
}

if ($tattooTo !== '') {

    $where[] = "
        h.tattoo_number REGEXP '^[0-9]+$'
        AND CAST(h.tattoo_number AS UNSIGNED) <= ?
    ";

    $params[] =
        (int)$tattooTo;
}

$whereSql =
    $where
        ? ' WHERE ' . implode(' AND ', $where)
        : '';

/* =========================================================
   PAGINATION + LOAD TREE
========================================================= */

$perPage = 10;

$page =
    max(
        1,
        (int)($_GET['page'] ?? 1)
    );

$total = 0;
$totalPages = 1;
$offset = 0;
$rootHorses = [];
$horseMap = [];

if ($hasSearch) {

    $countStmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM horses h
        $whereSql
    ");

    $countStmt->execute(
        $params
    );

    $total =
        (int)$countStmt->fetchColumn();

    $totalPages =
        max(
            1,
            (int)ceil(
                $total / $perPage
            )
        );

    if ($page > $totalPages) {
        $page = $totalPages;
    }

    $offset =
        ($page - 1)
        * $perPage;

    $stmt = $pdo->prepare("
        SELECT
            h.id,
            h.parcel_number,
            h.arabic_name,
            h.english_name,
            h.tattoo_number,
            h.gender,
            h.birth_date,
            h.color,
            h.governorate_id,
            h.breeder_id,
            h.halter_id,
            h.horse_type,
            h.father_horse_id,
            h.mother_horse_id,

            b.arabic_name AS breeder_name,
            ha.arabic_name AS halter_name,
            g.name_ar AS governorate_name

        FROM horses h

        LEFT JOIN breeders b
            ON b.id = h.breeder_id

        LEFT JOIN halters ha
            ON ha.id = h.halter_id

        LEFT JOIN governorates g
            ON g.id = h.governorate_id

        $whereSql

        ORDER BY
            CAST(h.tattoo_number AS UNSIGNED),
            h.id

        LIMIT $perPage
        OFFSET $offset
    ");

    $stmt->execute(
        $params
    );

    $rootHorses =
        $stmt->fetchAll();

    foreach (
        $rootHorses
        as $horse
    ) {
        $horseMap[
            (int)$horse['id']
        ] = $horse;
    }

    $currentIds = [];

    foreach (
        $rootHorses
        as $horse
    ) {

        if (
            !empty(
                $horse['father_horse_id']
            )
        ) {
            $currentIds[] =
                (int)$horse[
                    'father_horse_id'
                ];
        }

        if (
            !empty(
                $horse['mother_horse_id']
            )
        ) {
            $currentIds[] =
                (int)$horse[
                    'mother_horse_id'
                ];
        }
    }

    $currentIds =
        array_values(
            array_unique(
                array_filter(
                    $currentIds
                )
            )
        );

    for (
        $level = 1;
        $level <= $generation;
        $level++
    ) {

        if (!$currentIds) {
            break;
        }

        $missingIds =
            array_values(
                array_filter(
                    $currentIds,
                    static fn(int $id): bool =>
                        !isset($horseMap[$id])
                )
            );

        if ($missingIds) {

            $placeholders =
                implode(
                    ',',
                    array_fill(
                        0,
                        count($missingIds),
                        '?'
                    )
                );

            $ancestorStmt =
                $pdo->prepare("
                    SELECT
                        h.id,
                        h.parcel_number,
                        h.arabic_name,
                        h.english_name,
                        h.tattoo_number,
                        h.gender,
                        h.birth_date,
                        h.color,
                        h.governorate_id,
                        h.breeder_id,
                        h.halter_id,
                        h.horse_type,
                        h.father_horse_id,
                        h.mother_horse_id,

                        b.arabic_name AS breeder_name,
                        ha.arabic_name AS halter_name,
                        g.name_ar AS governorate_name

                    FROM horses h

                    LEFT JOIN breeders b
                        ON b.id = h.breeder_id

                    LEFT JOIN halters ha
                        ON ha.id = h.halter_id

                    LEFT JOIN governorates g
                        ON g.id = h.governorate_id

                    WHERE h.id IN ($placeholders)
                ");

            $ancestorStmt->execute(
                $missingIds
            );

            foreach (
                $ancestorStmt->fetchAll()
                as $ancestor
            ) {
                $horseMap[
                    (int)$ancestor['id']
                ] = $ancestor;
            }
        }

        $nextIds = [];

        foreach (
            $currentIds
            as $id
        ) {

            $ancestor =
                $horseMap[$id]
                ?? null;

            if (!$ancestor) {
                continue;
            }

            if (
                !empty(
                    $ancestor['father_horse_id']
                )
            ) {
                $nextIds[] =
                    (int)$ancestor[
                        'father_horse_id'
                    ];
            }

            if (
                !empty(
                    $ancestor['mother_horse_id']
                )
            ) {
                $nextIds[] =
                    (int)$ancestor[
                        'mother_horse_id'
                    ];
            }
        }

        $currentIds =
            array_values(
                array_unique(
                    array_filter(
                        $nextIds
                    )
                )
            );
    }
}

/* =========================================================
   PEDIGREE BOOK APPROVAL STATUS FOR CURRENT RANGE
========================================================= */

$approvedInCurrentBook = 0;
$allRangeApproved = false;

if (
    $hasSearch
    && $tattooFrom !== ''
    && $tattooTo !== ''
    && ctype_digit($tattooFrom)
    && ctype_digit($tattooTo)
) {
    $approvalStatusStmt = $pdo->prepare("
        SELECT COUNT(DISTINCT pbh.horse_id)
        FROM pedigree_book_printed_horses pbh
        WHERE pbh.book_version = ?
          AND pbh.tattoo_number REGEXP '^[0-9]+$'
          AND CAST(pbh.tattoo_number AS UNSIGNED) BETWEEN ? AND ?
    ");
    $approvalStatusStmt->execute([$bookVersion, (int)$tattooFrom, (int)$tattooTo]);
    $approvedInCurrentBook = (int)$approvalStatusStmt->fetchColumn();
    $allRangeApproved = $total > 0 && $approvedInCurrentBook >= $total;
}


/* =========================================================
   BUILD TREE NODES
========================================================= */

function buildPedigree(
    array $root,
    array $horseMap,
    int $maxGeneration
): array {

    $columns = [];

    $columns[0] = [
        [
            'path' => '',
            'horse' => $root,
            'child_horse_id' => null,
            'parent_type' => null,
        ]
    ];

    $previous =
        $columns[0];

    for (
        $level = 1;
        $level <= $maxGeneration;
        $level++
    ) {

        $current = [];

        foreach (
            $previous
            as $node
        ) {

            $horse =
                $node['horse'];

            $father = null;
            $mother = null;

            if (
                $horse
                && !empty(
                    $horse['father_horse_id']
                )
            ) {
                $father =
                    $horseMap[
                        (int)$horse[
                            'father_horse_id'
                        ]
                    ] ?? null;
            }

            if (
                $horse
                && !empty(
                    $horse['mother_horse_id']
                )
            ) {
                $mother =
                    $horseMap[
                        (int)$horse[
                            'mother_horse_id'
                        ]
                    ] ?? null;
            }

            $current[] = [
                'path' =>
                    $node['path'] . 'F',

                'horse' =>
                    $father,

                'child_horse_id' =>
                    $horse
                        ? (int)$horse['id']
                        : null,

                'parent_type' =>
                    'F',
            ];

            $current[] = [
                'path' =>
                    $node['path'] . 'M',

                'horse' =>
                    $mother,

                'child_horse_id' =>
                    $horse
                        ? (int)$horse['id']
                        : null,

                'parent_type' =>
                    'M',
            ];
        }

        $columns[$level] =
            $current;

        $previous =
            $current;
    }

    return $columns;
}

function pageUrl(
    int $targetPage
): string {

    $query =
        $_GET;

    $query['page'] =
        $targetPage;

    return
        BASE_URL
        . '/pedigree/pedigree.php?'
        . http_build_query($query);
}

$fromRow =
    $total > 0
        ? $offset + 1
        : 0;

$toRow =
    min(
        $offset + $perPage,
        $total
    );

require dirname(__DIR__,2) . '/Views/pedigree/pedigree.php';
