<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($batch['batch_code']) ?> | إعادة إرسالية للمخبر</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/samples/css/resend-print.css">
 <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
</head>
<body>

<div class="no-print">
    <button data-print-page>طباعة</button>
    <a href="<?= BASE_URL ?>/samples/resend">العودة</a>
</div>

<div class="print-sheet">

<div class="print-head">
    <div>
        <h1>نموذج إعادة إرسال عينات إلى المختبر</h1>
        <p>تاريخ الإرسالية: <?= e($batch['created_at']) ?></p>
        <p>المختبر: <?= e($batch['lab_name']) ?: '________________' ?></p>
        <p>أنشأها: <?= e($batch['created_by_name']) ?: '—' ?></p>
    </div>

    <div class="code">
        <?= e($batch['batch_code']) ?>
    </div>
</div>

<?php if (!empty($batch['notes'])): ?>
<p><strong>ملاحظات الإرسالية:</strong> <?= e($batch['notes']) ?></p>
<?php endif; ?>

<table>
<thead>
<tr>
    <th>#</th>
    <th>اسم الخيل العربي</th>
    <th>اسم الخيل الإنكليزي</th>
    <th>عينة الخيل</th>
    <th>الطرف المعاد</th>
    <th>العينة السابقة</th>
    <th>العينة الجديدة</th>
    <th>الجنس</th>
    <th>تاريخ الميلاد</th>
    <th>رقم الوشم</th>
</tr>
</thead>
<tbody>
<?php foreach ($printItems as $index => $item): ?>
<tr>
    <td><?= $index + 1 ?></td>
    <td><?= e($item['arabic_name']) ?></td>
    <td><?= e($item['english_name']) ?></td>
    <td><?= e($item['horse_sample_number']) ?></td>
    <td><?= parentText($item['parent_type']) ?></td>
    <td><?= e($item['old_sample_number']) ?: '—' ?></td>
    <td><?= e($item['new_sample_number']) ?></td>
    <td><?= $item['gender'] === 'M' ? 'M' : 'F' ?></td>
    <td><?= e($item['birth_date']) ?></td>
    <td><?= e($item['tattoo_number']) ?: '—' ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<div class="signatures">
    <!--<div class="signature">توقيع دائرة العينات</div>-->
    <div class="signature">توقيع المختبر</div>
</div>

</div>

<script src="<?= BASE_URL ?>/samples/js/resend-print.js"></script>

</body>
</html>
