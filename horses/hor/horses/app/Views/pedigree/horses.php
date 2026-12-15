<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>دائرة الأنساب</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/pedigree/css/horses.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/includes/components/horse-search/search.css">
</head>
<body>
    <div class="app-layout">
        <?php require $sidebarFile; ?>

        <div class="pedigree-content">
<main class="page">

            <header class="head">
                <h1>دائرة الأنساب - معلومات الخيول</h1>
            </header>

<?php if ($message): ?>
<div class="alert <?= e($messageType) ?>"><?= e($message) ?></div>
<?php endif; ?>

    <section class="filters">
        <form method="GET">

            <?php require (dirname(__DIR__,3) . '/pedigree') . '/../includes/components/horse-search/view.php'; ?>

<button class="btn primary" type="submit">بحث</button>

            <a class="reset-btn" href="<?= BASE_URL ?>/pedigree/horses">مسح</a>

        </form>
    </section>

    <section class="card">
        <div class="card-head">
            <strong>جميع الخيول</strong>
            <small><?= $total ?> خيل</small>
        </div>

        <?php if (!$horses): ?>
        <div class="ped-inline-1">لا توجد نتائج.</div>
        <?php else: ?>

        <div class="wrap">
            <table>
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>رقم الوشم</th>
                        <th>المولد</th>
                        <th>الرسن</th>
                        <th>الجنس</th>
                        <th>اللون</th>
                        <th>تاريخ الميلاد</th>
                        <th>تعديل</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($horses as $horse): ?>
                    <tr>
                        <td class="name"><strong><?= e($horse['arabic_name']) ?></strong><span><?= e($horse['english_name']) ?></span></td>
                        <td><?= e($horse['tattoo_number']) ?: '—' ?></td>
                        <td><?= e($horse['breeder_name']) ?: '—' ?></td>
                        <td><?= e($horse['halter_name']) ?: '—' ?></td>
                        <td><?= $horse['gender'] === 'M' ? 'ذكر' : 'أنثى' ?></td>
                        <td><?= e($horse['color']) ?></td>
                        <td><?= e($horse['birth_date']) ?></td>
                        <td>
                            <button type="button" class="edit-btn" data-horse='<?= e(json_encode($horse, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_APOS | JSON_HEX_QUOT)) ?>'>تعديل</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <nav class="pagination">
        <a class="page-link <?= $page <= 1 ? 'disabled' : '' ?>" href="<?= $page > 1 ? e(pageUrl($page - 1)) : '#' ?>">السابق</a>
        <?php for ($i = max(1,$page-2); $i <= min($totalPages,$page+2); $i++): ?>
        <a class="page-link <?= $i === $page ? 'active' : '' ?>" href="<?= e(pageUrl($i)) ?>"><?= $i ?></a>
        <?php endfor; ?>
        <a class="page-link <?= $page >= $totalPages ? 'disabled' : '' ?>" href="<?= $page < $totalPages ? e(pageUrl($page + 1)) : '#' ?>">التالي</a>
    </nav>

<?php endif; ?>
</section>
</main>


<div class="modal" id="editModal">
<div class="box">
<div class="modal-head">
<h3>تعديل معلومات الخيل</h3>
<button type="button" class="close" id="closeModal">×</button>
</div>

<div class="modal-body">
<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
<input type="hidden" name="action" value="update_horse">
<input type="hidden" name="horse_id" id="editHorseId">

<div class="form-grid">

<div class="field">
<label>رقم الوشم</label>
<input id="editTattooNumber" readonly>
</div>

<div class="field">
<label>الاسم العربي *</label>
<input name="arabic_name" id="editArabicName" required>
</div>

<div class="field">
<label>الاسم الإنكليزي *</label>
<input name="english_name" id="editEnglishName" maxlength="17" required>
</div>

<div class="field">
<label>المولد</label>
<select name="breeder_id" id="editBreeder">
<option value="">بدون مولد</option>
<?php foreach ($breeders as $b): ?>
<option value="<?= (int)$b['id'] ?>"><?= e($b['arabic_name']) ?></option>
<?php endforeach; ?>
</select>
</div>

<div class="field">
<label>الرسن</label>
<select name="halter_id" id="editHalter">
<option value="">بدون رسن</option>
<?php foreach ($halters as $h): ?>
<option value="<?= (int)$h['id'] ?>"><?= e($h['arabic_name']) ?></option>
<?php endforeach; ?>
</select>
</div>

<div class="field">
<label>الجنس *</label>
<select name="gender" id="editGender" required>
<option value="M">ذكر</option>
<option value="F">أنثى</option>
</select>
</div>

<div class="field">
<label>اللون *</label>
<input name="color" id="editColor" required>
</div>

<div class="field">
<label>مواليد الخيل *</label>
<input type="date" name="birth_date" id="editBirthDate" required>
</div>

<div class="field">
<label>صورة الخيل الأولى</label>
<input type="file" name="horse_image_1" accept="image/jpeg,image/png,image/webp">
<small class="upload-note">JPG / PNG / WEBP — حتى 5MB</small>
</div>

<div class="field">
<label>صورة الخيل الثانية</label>
<input type="file" name="horse_image_2" accept="image/jpeg,image/png,image/webp">
<small class="upload-note">JPG / PNG / WEBP — حتى 5MB</small>
</div>

</div>

<div class="actions">
<button class="btn primary" type="submit">حفظ التعديلات</button>
</div>
</form>
</div>
</div>
</div>

</div>
</div>

<script src="<?= BASE_URL ?>/pedigree/js/horses.js"></script>

</body>
</html>
