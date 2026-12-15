<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>إعادة الإرسال للمخبر | نظام إدارة الخيول</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= BASE_URL ?>/samples/css/resend.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/includes/components/horse-search/search.css">
 <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">

</head>

<body>
<?php require $sidebarFile; ?>
<div class="samples-content">

<div class="app-layout">



<main class="resend-page">

<header class="page-header">

<div>
    <!--<span class="page-kicker">دائرة العينات</span>-->
    <h1>إعادة الإرسال للمخبر</h1>
    <!--<p>اختيار الحالات التي تم تغيير عينة الأب أو الأم لها، تجميعها في إرسالية واحدة، ثم طباعتها وإرسالها للمختبر.</p>-->
</div>

<div class="header-actions">
    <a href="<?= BASE_URL ?>/samples/excluded" class="header-btn secondary">العينات المستبعدة</a>
    <a href="<?= BASE_URL ?>/samples/results" class="header-btn primary">نتائج المختبر</a>
</div>

</header>


<section class="statistics">

<article class="stat-card">
    <span>قيد إعادة الاختبار</span>
    <strong><?= (int)($stats['pending_total'] ?? 0) ?></strong>
</article>

<article class="stat-card father">
    <span>تغيير عينة الأب</span>
    <strong><?= (int)($stats['father_total'] ?? 0) ?></strong>
</article>

<article class="stat-card mother">
    <span>تغيير عينة الأم</span>
    <strong><?= (int)($stats['mother_total'] ?? 0) ?></strong>
</article>

<article class="stat-card new">
    <span>لم ترسل بعد</span>
    <strong><?= (int)($stats['never_sent'] ?? 0) ?></strong>
</article>

</section>


<section class="filters-card">

<h2>البحث والفلترة</h2>

<form method="GET" class="filters-grid">

<?php require (dirname(__DIR__,3) . '/samples') . '/../includes/components/horse-search/view.php'; ?>

<div class="filter-field">
    <label>الطرف المعاد اختباره</label>
    <select name="parent_type">
        <option value="">الكل</option>
        <option value="FATHER" <?= $parentFilter === 'FATHER' ? 'selected' : '' ?>>الأب</option>
        <option value="MOTHER" <?= $parentFilter === 'MOTHER' ? 'selected' : '' ?>>الأم</option>
    </select>
</div>

<label class="checkbox-wrap">
    <input
        type="checkbox"
        name="not_sent"
        value="1"
        <?= $onlyNotSent ? 'checked' : '' ?>
    >
    لم يتم إرسالها سابقاً فقط
</label>

<div class="filter-actions">
    <button type="submit" class="filter-button">تطبيق</button>
    <a href="<?= BASE_URL ?>/samples/resend" class="reset-button">مسح</a>
</div>

</form>

</section>


<div class="selection-bar">

<div class="selection-info">
    تم تحديد <strong id="selectedCount">0</strong> عينة
</div>

<div class="selection-actions">
    <button type="button" class="clear-btn" id="clearSelection">إلغاء التحديد</button>
    <button type="button" class="batch-btn" id="createBatchBtn" disabled>إنشاء إرسالية للمخبر</button>
</div>

</div>


<section class="table-card">

<div class="table-toolbar">
    <div>
        <h2>الحالات الجاهزة لإعادة الإرسال</h2>
        <small><?= count($rows) ?> سجل</small>
    </div>
</div>

<?php if (!$rows): ?>

<div class="empty">لا توجد حالات قيد إعادة الاختبار مطابقة للفلاتر الحالية.</div>

<?php else: ?>

<div class="table-wrapper">

<table class="resend-table">

<thead>
<tr>
    <th>
        <input type="checkbox" id="selectAll">
    </th>
    <th>الخيل</th>
    <th>عينة الخيل</th>
    <th>الطرف</th>
    <th>العينة السابقة ← الجديدة</th>
    <th>الأب/الأم السابق</th>
    <th>الأب/الأم الجديد</th>
    <th>رقم الطرد</th>
    <th>عدد الإرسالات</th>
    <th>إجراء</th>
</tr>
</thead>

<tbody>

<?php foreach ($rows as $row): ?>

<tr data-row-id="<?= (int)$row['replacement_id'] ?>">

<td>
    <input
        type="checkbox"
        class="row-check"
        value="<?= (int)$row['replacement_id'] ?>"
    >
</td>


<td class="horse-name">
    <strong><?= e($row['arabic_name']) ?></strong>
    <span><?= e($row['english_name']) ?></span>
</td>

<td><?= e($row['horse_sample_number']) ?: '—' ?></td>

<td>
    <span class="parent-pill">
        <?= parentText($row['parent_type']) ?>
    </span>
</td>

<td class="change-cell">
    <span class="old"><?= e($row['old_sample_number']) ?: '—' ?></span>
    <span class="arrow">←</span>
    <span class="new"><?= e($row['new_sample_number']) ?></span>
</td>

<td><?= e($row['old_parent_name']) ?: '—' ?></td>

<td><?= e($row['new_parent_name']) ?: '—' ?></td>

<!--<td><?= $row['gender'] === 'M' ? 'ذكر' : 'أنثى' ?></td>-->

<td><?= e($row['parcel_number']) ?></td>


<td>
    <?php if ((int)$row['resend_count'] === 0): ?>
        <span class="sent-pill never">لم يرسل</span>
    <?php else: ?>
        <span class="sent-pill sent">
            <?= (int)$row['resend_count'] ?> مرة
        </span>
    <?php endif; ?>
</td>

<td>
    <button
        type="button"
        class="row-print"
        data-id="<?= (int)$row['replacement_id'] ?>"
    >
        تحديد وطباعة
    </button>
</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?php endif; ?>

</section>


<section class="history-card">

<div class="history-head">
    <h2>سجل إرساليات المختبر</h2>
    <p>كل إرسالية تحتفظ برقم مستقل وبالعينات التي كانت ضمنها وقت الإنشاء.</p>
</div>

<div class="history-wrapper">

<table class="history-table">

<thead>
<tr>
    <th>#</th>
    <th>اسم الخيل</th>
    <th>رقم العينة</th>
    <th>رقم المخبر</th>
    <th>عدد العينات</th>
    <th>أنشأها</th>
    <th>التاريخ</th>
    <th>طباعة</th>
</tr>
</thead>

<tbody>

<?php if (!$batches): ?>

<tr>
    <td colspan="8" class="sample-inline-1">لا توجد إرساليات سابقة.</td>
</tr>

<?php else: ?>

<?php foreach ($batches as $batch): ?>

<tr>
    <td><?= (int)$batch['id'] ?></td>

    <td>
        <?= e($batch['horse_names']) ?: '—' ?>
    </td>

    <td>
        <?= e($batch['sample_numbers']) ?: '—' ?>
    </td>

    <td>
        <?= e($batch['lab_numbers']) ?: '—' ?>
    </td>

    <td><?= (int)$batch['items_count'] ?></td>
    <td><?= e($batch['created_by_name']) ?: '—' ?></td>
    <td><?= e($batch['created_at']) ?></td>
    <td>
        <a
            class="print-batch-link"
           href="<?= BASE_URL ?>/samples/print_resend_batch?batch_id=<?= (int)$batch['id'] ?>"
            target="_blank"
        >
            طباعة
        </a>
    </td>
</tr>

<?php endforeach; ?>

<?php endif; ?>

</tbody>
</table>

</div>

</section>

</main>

</div>


<!-- CREATE BATCH MODAL -->

<div class="modal" id="batchModal">

<div class="modal-box">

<div class="modal-header">
    <h3>إنشاء إرسالية للمخبر</h3>
    <button type="button" class="modal-close" id="modalClose">×</button>
</div>

<form id="batchForm">

<div class="modal-body">

<input type="hidden" name="action" value="create_resend_batch">
<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

<div id="selectedInputs"></div>

<div class="batch-summary">
    سيتم إنشاء إرسالية تحتوي على
    <strong id="modalSelectedCount">0</strong>
    عينة.
</div>

<div class="modal-field">
    <label>اسم المختبر</label>
    <input
        type="text"
        name="lab_name"
        maxlength="200"
        placeholder="اسم المختبر - اختياري"
    >
</div>

<div class="modal-field">
    <label>ملاحظات الإرسالية</label>
    <textarea
        name="batch_notes"
        maxlength="2000"
        placeholder="ملاحظات عامة على هذه الإرسالية - اختياري"
    ></textarea>
</div>

</div>

<div class="modal-footer">
    <button type="button" class="modal-cancel" id="modalCancel">إلغاء</button>
    <button type="submit" class="modal-save" id="modalSave">إنشاء وطباعة</button>
</div>

</form>

</div>
</div>


<div class="toast" id="toast"></div>


</div>
<script src="<?= BASE_URL ?>/samples/js/resend.js"></script>

</body>
</html>
