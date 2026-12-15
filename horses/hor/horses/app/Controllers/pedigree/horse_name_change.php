<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/pedigree') . '/../includes/auth_check.php';
requireRole([
    'ADMIN',
    'PEDIGREE_DEPARTMENT'
]);

require (dirname(__DIR__,3) . '/pedigree') . '/../db.php';

$activePage = 'horse-name-change';

/* =========================================================
   Helpers
========================================================= */

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

function jsonResponse(
    array $data,
    int $status = 200
): never {
    http_response_code($status);

    header(
        'Content-Type: application/json; charset=UTF-8'
    );

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE
        | JSON_UNESCAPED_SLASHES
    );

    exit;
}

function normalizeName(string $value): string
{
    $value = trim($value);

    return preg_replace(
        '/\s+/u',
        ' ',
        $value
    ) ?? $value;
}

/* =========================================================
   CSRF
========================================================= */

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] =
        bin2hex(
            random_bytes(32)
        );
}

/* =========================================================
   AJAX - البحث السريع برقم الوشم أو رقم العينة
========================================================= */

if (
    isset($_GET['ajax'])
    && $_GET['ajax'] === 'search'
) {

    $q =
        trim(
            (string)($_GET['q'] ?? '')
        );

    if ($q === '') {
        jsonResponse([
            'success' => true,
            'items' => [],
        ]);
    }

    /*
     * نبحث برقم الوشم أو رقم العينة.
     * LIMIT مهم لأن عدد الخيول عندك كبير.
     */
    $stmt = $pdo->prepare("
        SELECT
            h.id,
            h.tattoo_number,
            h.arabic_name,
            h.english_name,
            s.sample_number,
            g.name_ar AS governorate_name

        FROM horses h

        LEFT JOIN samples s
            ON s.id = h.current_sample_id

        LEFT JOIN governorates g
            ON g.id = h.governorate_id

        WHERE
            (
                h.tattoo_number LIKE :tattoo_q
                OR s.sample_number LIKE :sample_q
            )

        ORDER BY
            CASE
                WHEN h.tattoo_number = :tattoo_exact
                  OR s.sample_number = :sample_exact
                THEN 0
                ELSE 1
            END,
            CAST(h.tattoo_number AS UNSIGNED) ASC,
            h.id ASC

        LIMIT 20
    ");

    $stmt->execute([
        ':tattoo_q' => $q . '%',
        ':sample_q' => $q . '%',
        ':tattoo_exact' => $q,
        ':sample_exact' => $q,
    ]);

    jsonResponse([
        'success' => true,
        'items' => $stmt->fetchAll(
            PDO::FETCH_ASSOC
        ),
    ]);
}

/* =========================================================
   المحافظات
========================================================= */

$governorates =
    $pdo
        ->query("
            SELECT
                id,
                name_ar,
                name_en
            FROM governorates
            ORDER BY name_ar ASC
        ")
        ->fetchAll(
            PDO::FETCH_ASSOC
        );

/* =========================================================
   اختيار الخيل
========================================================= */

$horseId =
    (int)(
        $_GET['horse_id']
        ?? $_POST['horse_id']
        ?? 0
    );

$horse = null;
$printedBooks = [];
$isPrinted = false;

if ($horseId > 0) {

    $horseStmt =
        $pdo->prepare("
            SELECT
                h.id,
                h.arabic_name,
                h.english_name,
                h.tattoo_number,
                h.governorate_id,
                s.sample_number,
                s.lab_number,

                g.name_ar AS governorate_name_ar,
                g.name_en AS governorate_name_en

            FROM horses h

            LEFT JOIN samples s
                ON s.id = h.current_sample_id

            LEFT JOIN governorates g
                ON g.id = h.governorate_id

            WHERE h.id = ?

            LIMIT 1
        ");

    $horseStmt->execute([
        $horseId
    ]);

    $horse =
        $horseStmt->fetch(
            PDO::FETCH_ASSOC
        ) ?: null;

    if ($horse) {

        /*
         * إذا دخل الخيل أي نسخة كتاب أنساب:
         * يمنع تعديل الاسم نهائياً.
         */
        $printedStmt =
            $pdo->prepare("
                SELECT
                    id,
                    book_version,
                    printed_at
                FROM pedigree_book_printed_horses
                WHERE horse_id = ?
                ORDER BY printed_at DESC, id DESC
            ");

        $printedStmt->execute([
            $horseId
        ]);

        $printedBooks =
            $printedStmt->fetchAll(
                PDO::FETCH_ASSOC
            );

        $isPrinted =
            !empty(
                $printedBooks
            );
    }
}

/* =========================================================
   حفظ تغيير الاسم
========================================================= */

$message = null;
$messageType = 'success';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['save_name_change'])
) {

    try {

        if (
            empty($_SESSION['csrf_token'])
            || !hash_equals(
                (string)$_SESSION['csrf_token'],
                (string)(
                    $_POST['csrf_token']
                    ?? ''
                )
            )
        ) {
            throw new RuntimeException(
                'انتهت صلاحية الجلسة. أعد تحميل الصفحة.'
            );
        }

        $horseId =
            (int)(
                $_POST['horse_id']
                ?? 0
            );

        if ($horseId <= 0) {
            throw new RuntimeException(
                'لم يتم اختيار الخيل.'
            );
        }

        /*
         * نعيد قراءة الخيل داخل الحفظ.
         */
        $currentStmt =
            $pdo->prepare("
                SELECT
                    id,
                    arabic_name,
                    english_name,
                    tattoo_number,
                    governorate_id
                FROM horses
                WHERE id = ?
                LIMIT 1
            ");

        $currentStmt->execute([
            $horseId
        ]);

        $currentHorse =
            $currentStmt->fetch(
                PDO::FETCH_ASSOC
            );

        if (!$currentHorse) {
            throw new RuntimeException(
                'الخيل غير موجود.'
            );
        }

        /*
         * أهم شرط:
         * إذا طبع في كتاب الأنساب
         * نوقف العملية قبل أي تعديل.
         */
        $printedCheck =
            $pdo->prepare("
                SELECT
                    book_version
                FROM pedigree_book_printed_horses
                WHERE horse_id = ?
                ORDER BY printed_at DESC, id DESC
                LIMIT 1
            ");

        $printedCheck->execute([
            $horseId
        ]);

        $printedBookVersion =
            $printedCheck->fetchColumn();

        if ($printedBookVersion !== false) {

            throw new RuntimeException(
                'لا يمكن تعديل اسم هذا الخيل لأنه دخل كتاب الأنساب - نسخة: '
                . (string)$printedBookVersion
            );
        }

        $newArabicName =
            normalizeName(
                (string)(
                    $_POST[
                        'new_arabic_name'
                    ]
                    ?? ''
                )
            );

        $newEnglishName =
            normalizeName(
                (string)(
                    $_POST[
                        'new_english_name'
                    ]
                    ?? ''
                )
            );

        $newGovernorateId =
            (int)(
                $_POST[
                    'new_governorate_id'
                ]
                ?? 0
            );

        $requestDate =
            trim(
                (string)(
                    $_POST[
                        'request_date'
                    ]
                    ?? ''
                )
            );

        $receiptNumber =
            trim(
                (string)(
                    $_POST[
                        'receipt_number'
                    ]
                    ?? ''
                )
            );

        $officialBookNumber =
            trim(
                (string)(
                    $_POST[
                        'official_book_number'
                    ]
                    ?? ''
                )
            );

        $notes =
            trim(
                (string)(
                    $_POST['notes']
                    ?? ''
                )
            );

        if ($newArabicName === '') {
            throw new RuntimeException(
                'الاسم العربي مطلوب.'
            );
        }

        if ($newEnglishName === '') {
            throw new RuntimeException(
                'الاسم الإنكليزي مطلوب.'
            );
        }

        if (
            mb_strlen(
                $newArabicName
            ) > 150
        ) {
            throw new RuntimeException(
                'الاسم العربي يجب ألا يتجاوز 150 حرفاً.'
            );
        }
        if (mb_strlen($newEnglishName) > 150) {
            throw new RuntimeException('الاسم الإنكليزي يجب ألا يتجاوز 150 حرفاً.');
        }
if ($newGovernorateId <= 0) {
            throw new RuntimeException(
                'يرجى اختيار المحافظة.'
            );
        }

        if ($requestDate === '') {
            throw new RuntimeException(
                'تاريخ تقديم الطلب مطلوب.'
            );
        }

        if ($receiptNumber === '') {
            throw new RuntimeException(
                'رقم الإيصال مطلوب.'
            );
        }

        if ($officialBookNumber === '') {
            throw new RuntimeException(
                'رقم الكتاب مطلوب.'
            );
        }

        /*
         * التحقق من أن المحافظة موجودة.
         */
        $govCheck =
            $pdo->prepare("
                SELECT id
                FROM governorates
                WHERE id = ?
                LIMIT 1
            ");

        $govCheck->execute([
            $newGovernorateId
        ]);

        if (!$govCheck->fetchColumn()) {
            throw new RuntimeException(
                'المحافظة المحددة غير صحيحة.'
            );
        }

        /*
         * منع التكرار قبل UPDATE.
         * هذا بالإضافة إلى UNIQUE الموجود أصلاً
         * في جدول horses.
         */
        $duplicateStmt =
            $pdo->prepare("
                SELECT
                    id,
                    arabic_name,
                    english_name,
                    tattoo_number
                FROM horses

                WHERE
                    id <> :horse_id
                    AND (
                        arabic_name = :arabic_name
                        OR english_name = :english_name
                    )

                LIMIT 1
            ");

        $duplicateStmt->execute([
            ':horse_id' =>
                $horseId,

            ':arabic_name' =>
                $newArabicName,

            ':english_name' =>
                $newEnglishName,
        ]);

        $duplicate =
            $duplicateStmt->fetch(
                PDO::FETCH_ASSOC
            );

        if ($duplicate) {

            if (
                strcasecmp(
                    (string)$duplicate[
                        'english_name'
                    ],
                    $newEnglishName
                ) === 0
            ) {
                throw new RuntimeException(
                    'الاسم الإنكليزي مستخدم مسبقاً لخيل آخر. التكرار ممنوع نهائياً.'
                );
            }

            throw new RuntimeException(
                'الاسم العربي مستخدم مسبقاً لخيل آخر. التكرار ممنوع نهائياً.'
            );
        }

        /*
         * إذا لم يتغير شيء في الاسم والمحافظة.
         */
        if (
            $newArabicName
                ===
                (string)$currentHorse[
                    'arabic_name'
                ]
            &&
            $newEnglishName
                ===
                (string)$currentHorse[
                    'english_name'
                ]
            &&
            $newGovernorateId
                ===
                (int)$currentHorse[
                    'governorate_id'
                ]
        ) {
            throw new RuntimeException(
                'لم يتم إجراء أي تغيير على بيانات الخيل.'
            );
        }

        $pdo->beginTransaction();

        /*
         * تحديث بيانات الخيل.
         * رقم الوشم لا يدخل بالـ UPDATE نهائياً.
         */
        $updateStmt =
            $pdo->prepare("
                UPDATE horses

                SET
                    arabic_name = :arabic_name,
                    english_name = :english_name,
                    governorate_id = :governorate_id,
                    updated_by = :updated_by

                WHERE id = :horse_id
                LIMIT 1
            ");

        try {

            $updateStmt->execute([
                ':arabic_name' =>
                    $newArabicName,

                ':english_name' =>
                    $newEnglishName,

                ':governorate_id' =>
                    $newGovernorateId,

                ':updated_by' =>
                    $currentUser['id']
                    ?? null,

                ':horse_id' =>
                    $horseId,
            ]);

        } catch (PDOException $ex) {

            /*
             * حماية إضافية من UNIQUE.
             */
            if (
                $ex->getCode()
                === '23000'
            ) {
                throw new RuntimeException(
                    'تعذر الحفظ: الاسم العربي أو الإنكليزي مستخدم مسبقاً لخيل آخر.'
                );
            }

            throw $ex;
        }

        /*
         * سجل طلب تغيير الاسم.
         */
        $changeStmt =
            $pdo->prepare("
                INSERT INTO horse_name_changes
                (
                    horse_id,
                    tattoo_number,

                    old_arabic_name,
                    new_arabic_name,

                    old_english_name,
                    new_english_name,

                    old_governorate_id,
                    new_governorate_id,

                    request_date,
                    receipt_number,
                    official_book_number,
                    notes,

                    created_by
                )
                VALUES
                (
                    :horse_id,
                    :tattoo_number,

                    :old_arabic_name,
                    :new_arabic_name,

                    :old_english_name,
                    :new_english_name,

                    :old_governorate_id,
                    :new_governorate_id,

                    :request_date,
                    :receipt_number,
                    :official_book_number,
                    :notes,

                    :created_by
                )
            ");

        $changeStmt->execute([
            ':horse_id' =>
                $horseId,

            ':tattoo_number' =>
                (string)$currentHorse[
                    'tattoo_number'
                ],

            ':old_arabic_name' =>
                (string)$currentHorse[
                    'arabic_name'
                ],

            ':new_arabic_name' =>
                $newArabicName,

            ':old_english_name' =>
                (string)$currentHorse[
                    'english_name'
                ],

            ':new_english_name' =>
                $newEnglishName,

            ':old_governorate_id' =>
                (int)$currentHorse[
                    'governorate_id'
                ],

            ':new_governorate_id' =>
                $newGovernorateId,

            ':request_date' =>
                $requestDate,

            ':receipt_number' =>
                $receiptNumber,

            ':official_book_number' =>
                $officialBookNumber,

            ':notes' =>
                $notes !== ''
                    ? $notes
                    : null,

            ':created_by' =>
                $currentUser['id']
                ?? null,
        ]);

        /*
         * Audit log إذا كان الجدول موجوداً.
         */
        try {

            $auditStmt =
                $pdo->prepare("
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
                        :user_id,
                        'HORSE_NAME_CHANGE',
                        'HORSE',
                        :entity_id,
                        :horse_id,
                        :old_values,
                        :new_values,
                        :ip_address,
                        :user_agent
                    )
                ");

            $auditStmt->execute([
                ':user_id' =>
                    $currentUser['id']
                    ?? null,

                ':entity_id' =>
                    $horseId,

                ':horse_id' =>
                    $horseId,

                ':old_values' =>
                    json_encode(
                        [
                            'arabic_name' =>
                                $currentHorse[
                                    'arabic_name'
                                ],

                            'english_name' =>
                                $currentHorse[
                                    'english_name'
                                ],

                            'governorate_id' =>
                                $currentHorse[
                                    'governorate_id'
                                ],
                        ],
                        JSON_UNESCAPED_UNICODE
                    ),

                ':new_values' =>
                    json_encode(
                        [
                            'arabic_name' =>
                                $newArabicName,

                            'english_name' =>
                                $newEnglishName,

                            'governorate_id' =>
                                $newGovernorateId,

                            'request_date' =>
                                $requestDate,

                            'receipt_number' =>
                                $receiptNumber,

                            'official_book_number' =>
                                $officialBookNumber,

                            'notes' =>
                                $notes,
                        ],
                        JSON_UNESCAPED_UNICODE
                    ),

                ':ip_address' =>
                    $_SERVER[
                        'REMOTE_ADDR'
                    ]
                    ?? null,

                ':user_agent' =>
                    substr(
                        (string)(
                            $_SERVER[
                                'HTTP_USER_AGENT'
                            ]
                            ?? ''
                        ),
                        0,
                        500
                    ),
            ]);

        } catch (Throwable $auditError) {
            /*
             * لا نوقف العملية بسبب audit
             * إذا كان هناك اختلاف بسيط في الجدول.
             */
        }

        $pdo->commit();

        $_SESSION[
            'horse_name_change_message'
        ] =
            'تم تغيير بيانات الخيل وحفظ طلب تغيير الاسم بنجاح.';

        header(
            'Location: '
            . BASE_URL
            . '/pedigree/horse_name_change.php?horse_id='
            . $horseId
        );

        exit;

    } catch (Throwable $ex) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $message =
            ($ex instanceof PDOException ? 'تعذر إتمام العملية.' : $ex->getMessage());

        $messageType =
            'error';
    }
}

/* =========================================================
   Flash message
========================================================= */

if (
    isset(
        $_SESSION[
            'horse_name_change_message'
        ]
    )
) {
    $message =
        (string)
        $_SESSION[
            'horse_name_change_message'
        ];

    $messageType =
        'success';

    unset(
        $_SESSION[
            'horse_name_change_message'
        ]
    );
}

/*
 * بعد POST فاشل نعيد تحميل بيانات الخيل
 * حتى تبقى البطاقة صحيحة.
 */
if ($horseId > 0) {

    $horseStmt =
        $pdo->prepare("
            SELECT
                h.id,
                h.arabic_name,
                h.english_name,
                h.tattoo_number,
                h.governorate_id,
                s.sample_number,
                s.lab_number,

                g.name_ar AS governorate_name_ar,
                g.name_en AS governorate_name_en

            FROM horses h

            LEFT JOIN samples s
                ON s.id = h.current_sample_id

            LEFT JOIN governorates g
                ON g.id = h.governorate_id

            WHERE h.id = ?

            LIMIT 1
        ");

    $horseStmt->execute([
        $horseId
    ]);

    $horse =
        $horseStmt->fetch(
            PDO::FETCH_ASSOC
        ) ?: null;

    if ($horse) {

        $printedStmt =
            $pdo->prepare("
                SELECT
                    book_version,
                    printed_at
                FROM pedigree_book_printed_horses
                WHERE horse_id = ?
                ORDER BY printed_at DESC, id DESC
            ");

        $printedStmt->execute([
            $horseId
        ]);

        $printedBooks =
            $printedStmt->fetchAll(
                PDO::FETCH_ASSOC
            );

        $isPrinted =
            !empty(
                $printedBooks
            );
    }
}

require dirname(__DIR__,2) . '/Views/pedigree/horse_name_change.php';
