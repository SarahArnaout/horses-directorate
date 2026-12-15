<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>إدخال خيل جديد - التسجيل</title>
<link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/horses/css/create.css">
</head>
<body>
    <div class="app-layout">
        <?php require $sidebarFile; ?>
        <main class="main-content horse-create-page">
            <header class="page-header">
                <div>
            
                    <h1>إدخال خيل جديد</h1>
    
                </div>
                <a class="secondary-btn" href="<?= BASE_URL ?>/dashboard">العودة</a>
            </header>
            <?php if ($message): ?>
                <div class="form-alert <?= htmlspecialchars($messageType,ENT_QUOTES,'UTF-8') ?>">
                    <?= htmlspecialchars($message,ENT_QUOTES,'UTF-8') ?>
                </div>
            <?php endif; ?>
            <form id="horseCreateForm" class="horse-form" action="<?= BASE_URL ?>/horses/store" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'],ENT_QUOTES,'UTF-8') ?>">
                <section class="form-section">
                    <div class="section-title">
                        <span>01</span>
                        <div>
                            <h2>المعلومات الأساسية</h2>
               
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="field">
                            <label>اسم الخيل بالعربي <b>*</b>
                            </label>
                            <input id="arabic_name" name="arabic_name" required maxlength="150" value="<?= oldValue($old,'arabic_name') ?>">
                            <!--<small id="arabicNameWarning" class="name-warning"></small>-->
                        </div>
                        <div class="field">
                            <label>اسم الخيل بالإنكليزي</label>
                            <div class="input-with-counter">
                                <input id="english_name_preview" name="english_name" class="auto-name" dir="ltr" value="<?= oldValue($old,'english_name') ?>">
                                <span id="englishNameCounter">0/17</span>
                            </div>
                            <!--<small id="englishNameWarning" class="name-warning">تنبيه: الاسم الإنكليزي تجاوز 17 محرفاً.</small>-->
                            <!--<small>يمكن تعديل الاسم الإنكليزي يدوياً، وتجاوز 17 محرفاً مسموح مع تنبيه فقط.</small>-->
                    
                        </div>
                        <div class="field">
                            <label>تاريخ الميلاد <b>*</b>
                            </label>
                            <input id="birth_date" name="birth_date" type="date" required value="<?= oldValue($old,'birth_date') ?>">
                        </div>
                        <div class="field">
                            <label>الجنس <b>*</b>
                            </label>
                            <select name="gender" required>
                                <option value="">اختر</option>
                                <option value="M" <?= (($old['gender']??'')==='M')?'selected':'' ?>>M - ذكر</option>
                                <option value="F" <?= (($old['gender']??'')==='F')?'selected':'' ?>>F - أنثى</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>اللون <b>*</b>
                            </label>
                            <select name="color" required>
                                <option value="">اختر اللون</option>
                                <?php foreach(['أحمر','أشقر','أزرق','أدهم'] as $c): ?>
                                    <option value="<?= $c ?>" <?= (($old['color']??'')===$c)?'selected':'' ?>><?= $c ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label>المحافظة <b>*</b>
                            </label>
                            <select name="governorate_id" required>
                                <option value="">اختر المحافظة</option>
                                <?php foreach($governorates as $g): ?>
                                    <option value="<?= (int)$g['id'] ?>" <?= ((string)($old['governorate_id']??'')===(string)$g['id'])?'selected':'' ?>>
                                        <?= htmlspecialchars($g['name_ar'],ENT_QUOTES,'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label>المالك <b>*</b>
                            </label>
                            <select name="owner_id" id="owner_id" required>
                                <option value="">اختر المالك</option>
                                <?php foreach($owners as $o): ?>
                                    <option value="<?= (int)$o['id'] ?>" <?= ((string)($old['owner_id']??'')===(string)$o['id'])?'selected':'' ?>>
                                        <?= htmlspecialchars($o['arabic_name'] . ($o['english_name'] ? ' - ' . $o['english_name'] : ''),ENT_QUOTES,'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            
                        </div>
                        <div class="field">
                            <label>المربط / الإسطبل <b>*</b></label>
                            <select name="stable_id" id="stable_id" required disabled>
                                <option value="">اختر المالك أولاً</option>
                            </select>
                            <small id="stableHelp">
                                تظهر هنا الإسطبلات التابعة للمالك المحدد.
                            </small>
                        </div>
                        <div class="field">
                            <label>تصنيف الخيل <b>*</b>
                            </label>
                            <select name="origin_type" required>
                                <option value="">اختر</option>
                                <option value="ARABIC_NATIONAL" <?= (($old['origin_type']??'ARABIC_NATIONAL')==='ARABIC_NATIONAL')?'selected':'' ?>>عربي وطني</option>
                                <option value="ARABIC_WAHO" <?= (($old['origin_type']??'')==='ARABIC_WAHO')?'selected':'' ?>>عربي واهو</option>
                                <option value="FOREIGN" <?= (($old['origin_type']??'')==='FOREIGN')?'selected':'' ?>>أجنبي</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>المولد (يُجلب من الأم)</label>
                            <input id="inheritedBreeder" class="auto-name" readonly value="—">
                        </div>
                        <div class="field">
                            <label>الرسن (يُجلب من الأم)</label>
                            <input id="inheritedHalter" class="auto-name" readonly value="—">
                        </div>
                    </div>
                    <!--<div class="pending-note">رقم عينة الخيل ورقم الطرد لا يتم إدخالهما هنا؛ يظهر الخيل بعد الحفظ مباشرة في قائمة «الخيول الجديدة» لدى دائرة العينات.</div>-->
                </section>
                <section class="form-section">
                    <div class="section-title">
                        <span>02</span>
                        <div>
                            <h2>الأب والأم والنسب</h2>
                   
                        </div>
                    </div>
                    <div class="parents-grid">
                        <?php foreach(['father'=>['الأب','M'],'mother'=>['الأم','F']] as $key=>$meta): ?>
                            <div class="parent-card">
                                <h3>بيانات <?= $meta[0] ?>
                                </h3>
                                <div class="parent-mode">
                                    <label>
                                        <input type="radio" name="<?= $key ?>_reference_type" value="TATTOO" <?= (($old[$key.'_reference_type']??'TATTOO')==='TATTOO')?'checked':'' ?>> تم الوشم</label>
                                        <label>
                                            <input type="radio" name="<?= $key ?>_reference_type" value="SAMPLE" <?= (($old[$key.'_reference_type']??'')==='SAMPLE')?'checked':'' ?>> غير موشوم</label>
                                        </div>
                                        <div class="field tattoo-field" data-parent="<?= $key ?>">
                                            <label>رقم وشم <?= $meta[0] ?>
                                            </label>
                                            <div class="lookup-input">
                                                <input id="<?= $key ?>_tattoo_number" name="<?= $key ?>_tattoo_number" value="<?= oldValue($old,$key.'_tattoo_number') ?>">
                                                <button type="button" class="lookup-btn tattoo-lookup" data-parent="<?= $key ?>">جلب</button>
                                            </div>
                                            <small id="<?= $key ?>LookupMessage" class="lookup-message">
                                            </small>
                                        </div>
                                        <div class="field sample-field" data-parent="<?= $key ?>">
                                            <label>رقم عينة <?= $meta[0] ?></label>
                                            <div class="lookup-input">
                                                <input
                                                    id="<?= $key ?>_sample_number"
                                                    name="<?= $key ?>_sample_number"
                                                    value="<?= oldValue($old,$key.'_sample_number') ?>"
                                                    maxlength="50"
                                                    autocomplete="off"
                                                >
                                                <button type="button" class="lookup-btn sample-lookup" data-parent="<?= $key ?>">جلب</button>
                                            </div>
                                            <small id="<?= $key ?>SampleLookupMessage" class="lookup-message"></small>
                                        </div>
                                        <input type="hidden" id="<?= $key ?>_horse_id" name="<?= $key ?>_horse_id" value="<?= oldValue($old,$key.'_horse_id') ?>">
                                        <div class="parent-details">
                                            <div>
                                                <span>الاسم العربي</span>
                                                <strong id="<?= $key ?>ArabicName">—</strong>
                                            </div>
                                            <div>
                                                <span>الاسم الإنكليزي</span>
                                                <strong id="<?= $key ?>EnglishName">—</strong>
                                            </div>
                                            <div>
                                                <span>رقم الوشم</span>
                                                <strong id="<?= $key ?>Tattoo">—</strong>
                                            </div>
                                            <div>
                                                <span>رقم العينة</span>
                                                <strong id="<?= $key ?>SampleNumber">—</strong>
                                            </div>
                                            <div>
                                                <span>رقم المخبر</span>
                                                <strong id="<?= $key ?>LabNumber">—</strong>
                                            </div>
                                            <div>
                                                <span>تاريخ الميلاد</span>
                                                <strong id="<?= $key ?>BirthDate">—</strong>
                                            </div>
                                            <div>
                                                <span>المالك</span>
                                                <strong id="<?= $key ?>Owner">—</strong>
                                            </div>
                                            <div>
                                                <span>اللون</span>
                                                <strong id="<?= $key ?>Color">—</strong>
                                            </div>
                                            <div>
                                                <span>المحافظة</span>
                                                <strong id="<?= $key ?>Governorate">—</strong>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </section>
                        <section class="form-section">
                            <div class="section-title">
                                <span>03</span>
                                <div>
                                    <h2>صور الخيل</h2>
                                    <p>الصورة الرئيسية وصورة إضافية واحدة على الأقل.</p>
                                </div>
                            </div>
                            <div class="image-upload-section">
                                <div class="image-section-header">
                                    <div>
                                        <h3>رسمة الخيل  </h3>
                                    </div>
                                    <span class="required-badge">إجباري</span>
                                </div>
                                <label for="horse_image_status_0" class="multi-upload-box">
                                    <input type="file" id="horse_image_status_0" name="horse_image_status_0" accept=".jpg,.jpeg,.png,.webp" required>
                                    <div class="multi-upload-content">
                                        <div class="upload-plus">+</div>
                                        <strong>اختيار  رسمة الخيل </strong>
                                    </div>
                                </label>
                                <div id="status0Preview" class="single-image-preview">
                                </div>
                            </div>
                            <div class="image-upload-section second-images-section">
                                <div class="image-section-header">
                                    <div>
                                        <h3> الصور الفوتوغرافية للجواد </h3>
                                    </div>
                                    <span class="required-badge">صورة واحدة إجباري</span>
                                </div>
                                <label for="horse_images_status_1" class="multi-upload-box">
                                    <input type="file" id="horse_images_status_1" name="horse_images_status_1[]" accept=".jpg,.jpeg,.png,.webp" multiple required>
                                    <div class="multi-upload-content">
                                        <div class="upload-plus">+</div>
                                        <strong>اختيار الصور الإضافية</strong>
                                    </div>
                                </label>
                                <div class="images-upload-info">
                                    <div id="status1Counter" class="images-counter invalid">0 / 5 صور</div>
                                </div>
                                <div class="images-preview-grid" id="status1Preview">
                                </div>
                            </div>
                        </section>
                        <section class="form-section">
                            <div class="section-title">
                                <span>04</span>
                                <div>
                                    <h2>ملاحظات</h2>
                                    <p>اختياري.</p>
                                </div>
                            </div>
                            <div class="field">
                                <textarea name="notes" rows="4" maxlength="2000">
                                    <?= oldValue($old,'notes') ?>
                                </textarea>
                            </div>
                        </section>
                        <div class="sticky-actions">
                            <div id="validationSummary" class="validation-summary">الحقول التي تحمل * إلزامية.</div>
                            <div class="action-buttons">
                                <a class="secondary-btn" href="<?= BASE_URL ?>/dashboard">إلغاء</a>
                                <button class="primary-btn" type="submit">حفظ وإرسال للعينات</button>
                            </div>
                        </div>
                    </form>
                </main>
            </div>
            <div id="horseAppConfig" hidden
    data-base-url="<?= htmlspecialchars((string) BASE_URL, ENT_QUOTES, 'UTF-8') ?>"
    data-existing-horse-names="<?= htmlspecialchars(json_encode($existingHorseNames, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8') ?>"
    data-old-stable-id="<?= htmlspecialchars((string)($old['stable_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    data-owner-stables-url="<?= htmlspecialchars(BASE_URL . '/api/owner_stables.php?owner_id=', ENT_QUOTES, 'UTF-8') ?>"></div>
<script src="<?= BASE_URL ?>/horses/js/create.js"></script>

</body>
    </html>
