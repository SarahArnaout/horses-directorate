<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>الخيول الجديدة - العينات</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="<?= BASE_URL ?>/samples/css/pending_new_horses.css">
     <link rel="icon" type="image/jpeg" href="/photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="/photo/logo.jpeg">
    
  
</head>
<body>
<?php require $sidebarFile; ?>
<div class="samples-content">
    

    <main class="main">
        <div class="head">
            <h1>الخيول الجديدة بانتظار العينة</h1>
            
        </div>

        <?php if ($message): ?>
            <div class="alert"><?= e($message) ?></div>
        <?php endif; ?>

        <div class="grid">
            <section class="card list">
                <h3>قائمة الانتظار (<?= count($pending) ?>)</h3>

                <?php if (!$pending): ?>
                    <div class="empty">لا توجد خيول جديدة بانتظار العينة.</div>
                <?php endif; ?>

                <?php foreach ($pending as $pendingHorse): ?>
                    <a
                        class="<?= $horseId === (int) $pendingHorse['id'] ? 'active' : '' ?>"
                        href="?horse_id=<?= (int) $pendingHorse['id'] ?>"
                    >
                        <strong><?= e($pendingHorse['arabic_name']) ?></strong>
                        <span>
                            <?= e($pendingHorse['english_name']) ?> ·
                            <?= e($pendingHorse['birth_date']) ?> ·
                            <?= e($pendingHorse['governorate_name']) ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </section>

            <section class="card">
                <?php if (!$horse): ?>
                    <div class="empty">اختر خيلاً من القائمة لعرض بياناته.</div>
                <?php else: ?>
                    <h2 class="sample-inline-1">
                        <?= e($horse['arabic_name']) ?>
                        <span class="badge">بانتظار العينة</span>
                    </h2>

                    <div class="details">
                        <div>
                            <small>الاسم الإنكليزي</small>
                            <strong dir="ltr"><?= e($horse['english_name']) ?></strong>
                        </div>

                        <div>
                            <small>الجنس</small>
                            <strong><?= e($horse['gender']) ?></strong>
                        </div>

                        <div>
                            <small>تاريخ الميلاد</small>
                            <strong><?= e($horse['birth_date']) ?></strong>
                        </div>

                        <div>
                            <small>اللون</small>
                            <strong><?= e($horse['color']) ?></strong>
                        </div>

                        <div>
                            <small>المحافظة</small>
                            <strong><?= e($horse['governorate_name']) ?></strong>
                        </div>

                        <div>
                            <small>المولد</small>
                            <strong><?= e($horse['breeder_name'] ?: '—') ?></strong>
                        </div>
                    </div>

                    <form
                        method="post"
                        action="<?= BASE_URL ?>/samples/complete_new_horse"
                        id="sampleForm"
                    >
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e($_SESSION['csrf_token']) ?>"
                        >

                        <input
                            type="hidden"
                            name="horse_id"
                            value="<?= (int) $horse['id'] ?>"
                        >

                        <div class="form-grid">
                            <div class="field">
                                <label>رقم عينة الخيل *</label>
                                <input
                                    name="sample_number"
                                    required
                                    maxlength="50"
                                >
                            </div>

                            <div class="field">
                                <label>رقم الطرد *</label>
                                <input
                                    name="parcel_number"
                                    required
                                    maxlength="50"
                                >
                            </div>

                            <div class="field">
                                <label>الاسم العربي</label>
                                <input
                                    class="readonly"
                                    readonly
                                    value="<?= e($horse['arabic_name']) ?>"
                                >
                            </div>

                            <div class="field">
                                <label>الاسم الإنكليزي *</label>
                                <input
                                    name="english_name"
                                    required
                                    dir="ltr"
                                    id="pendingEnglishName"
                                    value="<?= e($horse['english_name']) ?>"
                                >
                                <div class="msg">
                                    يمكن لدائرة العينات تعديل الاسم الإنكليزي. <span id="pendingEnglishWarning"></span>
                                </div>
                            </div>
                            <div class="field">
                                <label>النوع A / B / C *</label>
                                <select name="horse_type" required>
                                    <option value="">اختر النوع</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                </select>
                            </div>
                        </div>

                        <?php foreach (['father' => ['الأب', 'M'], 'mother' => ['الأم', 'F']] as $key => $meta): ?>
                            <div class="parent-box">
                                <h3><?= e($meta[0]) ?></h3>
                                <div class="parent-data">
                                    <strong><?= e($horse[$key . '_name'] ?: '—') ?></strong><br>
                                    طريقة التعريف:
                                    <?= $horse[$key . '_reference_type'] === 'TATTOO' ? 'رقم الوشم' : 'رقم العينة' ?> ·
                                    رقم الوشم: <?= e($horse[$key . '_tattoo'] ?: '—') ?> ·
                                    رقم العينة: <?= e($horse[$key . '_current_sample_number'] ?: ($horse[$key . '_sample_number'] ?: '—')) ?> ·
                                    رقم المخبر: <?= e($horse[$key . '_lab_number'] ?: '—') ?>
                                    <?php if ($key === 'mother'): ?>
                                        <br>المولد من الأم: <?= e($horse['mother_breeder_name'] ?: '—') ?> ·
                                        الرسن من الأم: <?= e($horse['mother_halter_name'] ?: '—') ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <button class="submit" type="submit">
                            حفظ العينة واستكمال التسجيل
                        </button>
                    </form>
                <?php endif; ?>
            </section>
        </div>
    </main>

    </div>
<script src="<?= BASE_URL ?>/samples/js/pending_new_horses.js" data-base-url="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>"></script>
</body>
</html>
