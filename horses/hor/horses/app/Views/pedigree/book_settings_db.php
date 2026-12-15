<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title> إعدادات كتاب الأنساب</title>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= BASE_URL ?>/pedigree/css/book_settings_db.css">

</head>

<body>

<div class="app-layout">

<?php require $sidebarFile; ?>

<div class="pedigree-content">
<main class="page">

    <header class="head">

        <div>
            <h1>إعدادات كتاب الأنساب</h1>
        </div>

        <a href="<?= BASE_URL ?>/pedigree/pedigree" class="back">
          رجوع إلى الأنساب
        </a>

    </header>


    <?php if ($message): ?>

        <div class="alert <?= e($messageType) ?>">
            <?= e($message) ?>
        </div>

    <?php endif; ?>


    <section class="card">

        <div class="card-head">
            <h2>بيانات الكتاب</h2>
        </div>

        <div class="body">

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <div class="settings-columns">
<!-- ===================== ARABIC ===================== -->
                <section class="language-box ar">
                    <div class="language-title">
                        <h3>إعدادات النسخة العربية</h3>
                        <span class="language-badge">AR</span>
                    </div>
                    <div class="grid">
                        <div class="field">
                            <label>اسم / رقم الإصدار</label>
                                <input type="text" name="edition_title" value="<?= e((string)$settings['edition_title']) ?>"required>
                        </div>
                        <div class="field">
                            <label>سنة الإصدار</label>
                            <input type="text" name="edition_year" value="<?= e((string)$settings['edition_year']) ?>" required>
                        </div>
                        <div class="field full">
                            <label>الكتابة الموجودة أعلى الصفحة الخامسة</label>
                                <textarea name="publication_note" required ><?= e((string)$settings['publication_note']) ?></textarea>

                            <div class="help">
                                 كل سطر جديد يظهر كسطر جديد في الصفحة الخامسة.
                            </div>
                        </div>
                        <div class="field full">
                            <label>عنوان المقدمة</label>
                            <input type="text" name="introduction_title" value="<?= e((string)$settings['introduction_title']) ?>" required>
                        </div>

                        <div class="field full">
                            <label>نص المقدمة</label>
                            <textarea class="introduction" name="introduction_text" required><?= e((string)$settings['introduction_text']) ?></textarea>
                        </div>
                    </div>
                </section>

<!-- ===================== ENGLISH ===================== -->
                <section class="language-box en">
                    <div class="language-title">
                        <h3>English Book Settings</h3>
                        <span class="language-badge">EN</span>
                    </div>
                    <div class="grid">
                        <div class="field">
                            <label>Edition Title / Number</label>
                            <input type="text" name="edition_title_en" value="<?= e((string)$settings['edition_title_en']) ?>"required>
                        </div>
                        <div class="field">
                            <label>Edition Year</label>
                            <input type="text" name="edition_year_en" value="<?= e((string)$settings['edition_year_en']) ?>" required>
                        </div>
                        <div class="field full">
                            <label>Page 5 Top Text</label>
                            <textarea name="publication_note_en" required ><?= e((string)$settings['publication_note_en']) ?></textarea>
                            <div class="help">
                                 Each new line will appear as a separate line on page 5.
                            </div>
                        </div>
                        <div class="field full">
                            <label>Introduction Title</label>
                            <input type="text" name="introduction_title_en" value="<?= e((string)$settings['introduction_title_en']) ?>" required>
                        </div>
                        <div class="field full">
                            <label>Introduction Text</label>
                            <textarea class="introduction" name="introduction_text_en"required><?= e((string)$settings['introduction_text_en']) ?></textarea>
                        </div>

                    </div>

                </section>

            </div>
<!-- ===================== SHARED IMAGE ===================== -->
            <section class="shared-box">
                <div class="language-title">
                    <h3>صورة المقدمة المشتركة</h3>
                    <span class="language-badge">AR / EN</span>
                </div>
                <div class="field">
                    <label>صورة المقدمة</label>
                    <input type="file" name="introduction_image" accept="image/jpeg,image/png,image/webp">
                    <div class="help">
                         تستخدم الصورة نفسها في النسخة العربية والإنكليزية. رفع صورة جديدة يستبدل الصورة القديمة تلقائياً. الحد الأعلى   8MB.
                    </div>
                    <?php $currentImage =trim( (string)($settings['introduction_image']?? ''));?>
                    <?php if ($currentImage !== ''): ?>
                    <div class="current-image">
                        <img src="<?= BASE_URL ?>/<?= e(ltrim($currentImage, '/')) ?>" alt="صورة المقدمة">
                        <label class="remove-image">
                            <input type="checkbox" name="remove_introduction_image" value="1">
                            <span>حذف صورة المقدمة الحالية</span>
                        </label>
                    </div>
                    <?php endif; ?>
                </div>
            </section>
            <div class="actions">
                <button type="submit" class="save">
                    حفظ إعدادات الكتاب          
                </button>
            </div>
        </form>
        </div>
    </section>
</main>
</div>
</div>
</body>
</html>