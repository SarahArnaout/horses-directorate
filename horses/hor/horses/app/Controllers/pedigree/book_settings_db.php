<?php
declare(strict_types=1);

require (dirname(__DIR__,3) . '/pedigree') . '/../includes/auth_check.php';
requireRole(['ADMIN', 'PEDIGREE_DEPARTMENT']);
require (dirname(__DIR__,3) . '/pedigree') . '/../db.php';

$activePage = 'pedigree-setting';

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] =
        bin2hex(random_bytes(32));
}

$defaultSettings = [
    'edition_title' => 'الإصدار الرابع والعشرون',
    'edition_year' => '٢٠٢٦',
    'introduction_title' => 'المقدمة',
    'introduction_text' => '',
    'publication_note' => "تحافظ وزارة الزراعة في الجمهورية العربية السورية\nعلى كتاب الأنساب هذا وعلى أصالة الخيول المدرجة\nفيه وفق نظام وقواعد المنظمة العالمية للجواد العربي",

    'edition_title_en' => 'Twenty-Fourth Edition',
    'edition_year_en' => '2026',
    'introduction_title_en' => 'Introduction',
    'introduction_text_en' => '',
    'publication_note_en' => "The Ministry of Agriculture in the Syrian Arab Republic preserves this Stud Book and the authenticity of the horses registered in it in accordance with the rules and regulations of the World Arabian Horse Organization.",
    'introduction_image' => null,
];

$settings = $defaultSettings;

$stmt = $pdo->query("
    SELECT *
    FROM pedigree_book_settings
    WHERE id = 1
    LIMIT 1
");

$dbSettings =
    $stmt->fetch(PDO::FETCH_ASSOC);

if ($dbSettings) {
    $settings = array_merge(
        $defaultSettings,
        $dbSettings
    );
}

$message =
    $_SESSION['book_settings_message']
    ?? null;

$messageType =
    $_SESSION['book_settings_message_type']
    ?? 'success';

unset(
    $_SESSION['book_settings_message'],
    $_SESSION['book_settings_message_type']
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'],(string)($_POST['csrf_token'] ?? ''))) {
            throw new RuntimeException(
                'انتهت صلاحية الجلسة. أعد تحميل الصفحة.');
        }
        $editionTitle =
            trim( (string)($_POST['edition_title'] ?? ''));
        $editionYear =
            trim((string)($_POST['edition_year'] ?? ''));
        $introductionTitle =trim((string)($_POST['introduction_title'] ?? ''));
        $introductionText =trim((string)($_POST['introduction_text'] ?? ''));
        $publicationNote =trim((string)($_POST['publication_note'] ?? ''));
        $editionTitleEn =trim((string)($_POST['edition_title_en'] ?? ''));
        $editionYearEn =trim( (string)($_POST['edition_year_en'] ?? ''));
        $introductionTitleEn =trim((string)($_POST['introduction_title_en'] ?? '') );
        $introductionTextEn =trim((string)($_POST['introduction_text_en'] ?? ''));
        $publicationNoteEn =trim( (string)($_POST['publication_note_en'] ?? '') );
        if (
            $editionTitle === ''
            || $editionYear === ''
            || $introductionTitle === ''
            || $introductionText === ''
            || $publicationNote === ''
            || $editionTitleEn === ''
            || $editionYearEn === ''
            || $introductionTitleEn === ''
            || $introductionTextEn === ''
            || $publicationNoteEn === ''
        ) {
            throw new RuntimeException(
                'يرجى تعبئة جميع الحقول المطلوبة.'
            );
        }
        $introductionImage =
            trim((string)( $settings['introduction_image']?? ''));
        // Keep historical files; only change the database reference after validation.
        if (isset($_POST['remove_introduction_image'])) {
            $introductionImage = '';
        }
        /* رفع صورة جديدة */
        if (
            isset($_FILES['introduction_image'])
            && is_array(
                $_FILES['introduction_image'])
            && (
                $_FILES['introduction_image']['error']
                ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES['introduction_image'];

            if (
                ($file['error'] ?? UPLOAD_ERR_NO_FILE)
                !== UPLOAD_ERR_OK
            ) {
                throw new RuntimeException(
                    'حدث خطأ أثناء رفع صورة المقدمة.'
                );
            }
            if (
                (int)($file['size'] ?? 0)> 8 * 1024 * 1024) {
                throw new RuntimeException(
                    'حجم صورة المقدمة يجب ألا يتجاوز 8MB.'
                );
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime =$finfo->file((string)$file['tmp_name']);
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];
            if (!isset($allowedTypes[$mime]) || !\Horses\Services\DocumentService::validImage($file, $allowedTypes[$mime])) {
                throw new RuntimeException(
                    'صيغة صورة المقدمة غير مدعومة. استخدم JPG أو PNG أو WEBP.'
                );
            }
            $uploadDir =
                dirname((dirname(__DIR__,3) . '/pedigree'))
                . '/uploads/pedigree_book';

            if (
                !is_dir($uploadDir)&& !mkdir($uploadDir,0775,true)
                && !is_dir($uploadDir)
            ) {
                throw new RuntimeException(
                    'تعذر إنشاء مجلد صور كتاب الأنساب.'
                );
            }

            $extension =$allowedTypes[$mime];
            $fileName ='introduction_'
            . date('Ymd_His')
            .'_' 
            . bin2hex(random_bytes(4))
            . '.'
            . $extension;

            $targetFile =
                $uploadDir
                . '/'
                . $fileName;

            if (!move_uploaded_file((string)$file['tmp_name'],$targetFile)
            ) {
                throw new RuntimeException(
                    'تعذر حفظ صورة المقدمة على السيرفر.'
                );
            }

            $introductionImage =
                'uploads/pedigree_book/'
                . $fileName;
        }

        $saveStmt = $pdo->prepare("
            INSERT INTO pedigree_book_settings
            (
                id,
                edition_title,
                edition_year,
                introduction_title,
                introduction_text,
                publication_note,
                edition_title_en,
                edition_year_en,
                introduction_title_en,
                introduction_text_en,
                publication_note_en,
                introduction_image,
                updated_by
            )
            VALUES
            ( 1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                edition_title = VALUES(edition_title),
                edition_year = VALUES(edition_year),
                introduction_title = VALUES(introduction_title),
                introduction_text = VALUES(introduction_text),
                publication_note = VALUES(publication_note),
                edition_title_en = VALUES(edition_title_en),
                edition_year_en = VALUES(edition_year_en),
                introduction_title_en = VALUES(introduction_title_en),
                introduction_text_en = VALUES(introduction_text_en),
                publication_note_en = VALUES(publication_note_en),
                introduction_image = VALUES(introduction_image),
                updated_by = VALUES(updated_by),
                updated_at = CURRENT_TIMESTAMP
        ");

        $saveStmt->execute([
            $editionTitle,
            $editionYear,
            $introductionTitle,
            $introductionText,
            $publicationNote,

            $editionTitleEn,
            $editionYearEn,
            $introductionTitleEn,
            $introductionTextEn,
            $publicationNoteEn,

            $introductionImage !== ''
                ? $introductionImage
                : null,
            $currentUser['id'] ?? null,
        ]);

        $_SESSION['book_settings_message'] =
            'تم حفظ إعدادات الكتاب بنجاح.';

        $_SESSION['book_settings_message_type'] =
            'success';

    } catch (Throwable $ex) {

        $_SESSION['book_settings_message'] =
            $ex instanceof RuntimeException && !$ex instanceof PDOException ? $ex->getMessage() : 'تعذر حفظ إعدادات الكتاب.';

        $_SESSION['book_settings_message_type'] =
            'error';
    }

    header(
        'Location: '
        . BASE_URL
        . '/pedigree/book_settings_db.php'
    );

    exit;
}

require dirname(__DIR__,2) . '/Views/pedigree/book_settings_db.php';
