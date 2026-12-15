<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
         <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>كتاب تغييرات أسماء الخيول</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="icon" type="image/jpeg" href="/photo/logo.jpeg">
<link rel="stylesheet" href="<?= BASE_URL ?>/pedigree/css/name_change_book.css">
</head>
<body>
<div class="app-layout">

<?php require $sidebarFile; ?>

<div class="pedigree-content">
<main class="page">
    <header class="page-head no-print">
        <div>
            <h1>كتاب تغييرات أسماء الخيول</h1>
            <p>البحث بنطاق أرقام العينات أو نطاق أرقام الوشم وإظهار الاسم قبل وبعد التغيير.</p>
        </div>
    </header>

    <section class="card no-print">
        <div class="card-head"><h2>البحث</h2></div>
        <div class="card-body">
            <form method="get" autocomplete="off">
                <div class="search-grid">
                    <div class="group-title">نطاق رقم العينة</div>
                    <div class="group-title">نطاق رقم الوشم</div>

                    <div class="field">
                        <label>رقم العينة من</label>
                        <input type="text" name="sample_from" value="<?= e($sampleFrom) ?>" placeholder="من">
                    </div>
                    <div class="field">
                        <label>رقم العينة إلى</label>
                        <input type="text" name="sample_to" value="<?= e($sampleTo) ?>" placeholder="إلى">
                    </div>
                    <div class="field">
                        <label>رقم الوشم من</label>
                        <input type="text" name="tattoo_from" value="<?= e($tattooFrom) ?>" placeholder="من">
                    </div>
                    <div class="field">
                        <label>رقم الوشم إلى</label>
                        <input type="text" name="tattoo_to" value="<?= e($tattooTo) ?>" placeholder="إلى">
                    </div>
                </div>

                <div class="actions">
                    <a class="btn btn-secondary" href="<?= e(BASE_URL) ?>/pedigree/name_change_book.php">مسح</a>
                    <?php if ($rows): ?>
                        <a
                            class="btn btn-secondary"
                            target="_blank"
                            href="<?= e(BASE_URL) ?>/pedigree/print_name_change_book.php?<?= e(http_build_query([
                                'sample_from' => $sampleFrom,
                                'sample_to' => $sampleTo,
                                'tattoo_from' => $tattooFrom,
                                'tattoo_to' => $tattooTo
                            ])) ?>"
                        >طباعة / حفظ PDF</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary">بحث</button>
                </div>
            </form>
        </div>
    </section>

    <?php if ($error !== ''): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($searched && $error === ''): ?>
    <section class="card">
        <div class="card-head">
            <h2>الخيول التي تم تغيير أسمائها</h2>
        </div>
        <div class="card-body">
            <?php if ($rows): ?>
                <div class="result-count no-print">عدد النتائج: <?= count($rows) ?></div>
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>م</th>
                            <th>رقم العينة</th>
                            <th>رقم الوشم</th>
                            <th>الاسم العربي قبل</th>
                            <th>الاسم العربي بعد</th>
                            <th>الاسم الإنكليزي قبل</th>
                            <th>الاسم الإنكليزي بعد</th>
                            <th>تاريخ التغيير</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $i => $r): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= e((string)($r['sample_number'] ?: '—')) ?></td>
                                <td><?= e((string)($r['tattoo_number'] ?: '—')) ?></td>
                                <td><?= e((string)($r['old_arabic_name'] ?: '—')) ?></td>
                                <td><?= e((string)($r['new_arabic_name'] ?: '—')) ?></td>
                                <td class="en"><?= e((string)($r['old_english_name'] ?: '—')) ?></td>
                                <td class="en"><?= e((string)($r['new_english_name'] ?: '—')) ?></td>
                                <td><?= e((string)($r['request_date'] ?: substr((string)$r['created_at'],0,10))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty">لا توجد تغييرات أسماء ضمن النطاق المحدد.</div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
</main>
</div>
</div>
</body>
</html>
