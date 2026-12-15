<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>العينات المستبعدة | نظام إدارة الخيول</title>
 <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= BASE_URL ?>/samples/css/excluded.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/includes/components/horse-search/search.css">
</head>

<body>
<?php require $sidebarFile; ?>
<div class="samples-content">

<div class="app-layout">



<main class="excluded-page">

<header class="page-header">
    <div>
        <h1>العينات المستبعدة</h1>
        <!--<p>إدارة حالات استبعاد الأب أو الأم أو الطرفين وتغيير عينة النسب مع الاحتفاظ بالسجل السابق.</p>-->
    </div>

    <div class="header-actions">
        <a href="<?= BASE_URL ?>/samples/results" class="header-btn secondary">نتائج المختبر</a>
        <a href="<?= BASE_URL ?>/samples/resend" class="header-btn primary">إعادة الإرسال للمخبر</a>
    </div>
</header>

<!--<div class="logic-note">-->
<!--    عند استبدال عينة الأب أو الأم، لا يتم حذف رقم العينة السابقة. يتم حفظها في سجل-->
<!--    <strong>sample_replacements</strong>، ثم تحديث رقم العينة الحالي في جدول الخيول وتحويل نتيجة العينة إلى-->
<!--    <strong>قيد الاختبار</strong> بانتظار نتيجة المختبر الجديدة.-->
<!--</div>-->

<section class="statistics">
    <article class="stat-card"><span>إجمالي المستبعدين</span><strong><?= (int)($stats['total'] ?? 0) ?></strong></article>
    <article class="stat-card mother"><span>مستبعد الأم</span><strong><?= (int)($stats['mother_excluded'] ?? 0) ?></strong></article>
    <article class="stat-card father"><span>مستبعد الأب</span><strong><?= (int)($stats['father_excluded'] ?? 0) ?></strong></article>
    <article class="stat-card both"><span>مستبعد الطرفين</span><strong><?= (int)($stats['both_excluded'] ?? 0) ?></strong></article>
</section>

<section class="filters-card">
<h2>البحث والفلترة</h2>

<form method="GET" class="filters-grid">

<?php require (dirname(__DIR__,3) . '/samples') . '/../includes/components/horse-search/view.php'; ?>

<div class="filter-actions">
    <button type="submit" class="filter-button">تطبيق</button>
    <a href="<?= BASE_URL ?>/samples/excluded" class="reset-button">مسح</a>
</div>

</form>
</section>

<?php if (!$rows): ?>

<div class="empty">لا توجد عينات مستبعدة مطابقة للفلاتر الحالية.</div>

<?php else: ?>

<section class="excluded-list">

<?php foreach ($rows as $row): ?>

<?php
    $fatherProblem = in_array(
        $row['laboratory_result'],
        ['FATHER_EXCLUDED', 'BOTH_PARENTS_EXCLUDED'],
        true
    );

    $motherProblem = in_array(
        $row['laboratory_result'],
        ['MOTHER_EXCLUDED', 'BOTH_PARENTS_EXCLUDED'],
        true
    );
?>

<article class="excluded-card">

<div class="excluded-card-head">

    <div class="horse-title">
        <strong><?= e($row['arabic_name']) ?></strong>
        <span><?= e($row['english_name']) ?> — العينة: <?= e($row['sample_number']) ?></span>
    </div>

    <span class="result-badge <?= resultClass($row['laboratory_result']) ?>">
        <?= resultText($row['laboratory_result']) ?>
    </span>

</div>

<div class="excluded-card-body">

<div class="basic-grid">

    <div class="info-box">
        <span>رقم الطرد</span>
        <strong><?= e($row['parcel_number']) ?></strong>
    </div>

    <div class="info-box">
        <span>الجنس</span>
        <strong><?= $row['gender'] === 'M' ? 'ذكر' : 'أنثى' ?></strong>
    </div>

    <div class="info-box">
        <span>تاريخ الميلاد</span>
        <strong><?= e($row['birth_date']) ?></strong>
    </div>

    <div class="info-box">
        <span>المحافظة</span>
        <strong><?= e($row['governorate_name']) ?: '—' ?></strong>
    </div>

    <div class="info-box">
        <span>رقم المختبر</span>
        <strong><?= e($row['lab_number']) ?: '—' ?></strong>
    </div>

    <div class="info-box">
        <span>رقم الوشم</span>
        <strong><?= e($row['tattoo_number']) ?: '—' ?></strong>
    </div>

</div>

<div class="parents-area">

    <div class="parent-box <?= !$fatherProblem ? 'disabled' : '' ?>">

        <div class="parent-box-head">
            <h3>الأب</h3>
            <span class="parent-state <?= $fatherProblem ? 'problem' : '' ?>">
                <?= $fatherProblem ? 'يحتاج تعديل' : 'لا توجد مشكلة' ?>
            </span>
        </div>

        <div class="parent-grid">

            <div class="parent-detail">
                <span>الاسم العربي</span>
                <strong><?= e($row['father_name_ar']) ?: '—' ?></strong>
            </div>

            <div class="parent-detail">
                <span>الاسم الإنكليزي</span>
                <strong><?= e($row['father_name_en']) ?: '—' ?></strong>
            </div>

            <div class="parent-detail">
                <span>رقم العينة الحالي</span>
                <strong><?= e($row['father_sample_number']) ?: '—' ?></strong>
            </div>

            <div class="parent-detail">
                <span>رقم الوشم</span>
                <strong><?= e($row['father_tattoo']) ?: '—' ?></strong>
            </div>

        </div>

        <div class="parent-actions">

            <button
                type="button"
                class="replace-btn"
                <?= !$fatherProblem ? 'disabled' : '' ?>
                data-horse-id="<?= (int)$row['horse_id'] ?>"
                data-horse-name="<?= e($row['arabic_name']) ?>"
                data-parent-type="father"
                data-parent-label="الأب"
                data-old-sample="<?= e($row['father_sample_number']) ?>"
                data-old-parent="<?= e($row['father_name_ar']) ?>"
            >
                تغيير عينة الأب
            </button>

            <?php if ($fatherProblem): ?>
                <button
                    type="button"
                    class="print-btn"
                    data-print-horse
                >
                    طباعة الإرسالية
                </button>
            <?php endif; ?>

        </div>

    </div>


    <div class="parent-box <?= !$motherProblem ? 'disabled' : '' ?>">

        <div class="parent-box-head">
            <h3>الأم</h3>
            <span class="parent-state <?= $motherProblem ? 'problem' : '' ?>">
                <?= $motherProblem ? 'يحتاج تعديل' : 'لا توجد مشكلة' ?>
            </span>
        </div>

        <div class="parent-grid">

            <div class="parent-detail">
                <span>الاسم العربي</span>
                <strong><?= e($row['mother_name_ar']) ?: '—' ?></strong>
            </div>

            <div class="parent-detail">
                <span>الاسم الإنكليزي</span>
                <strong><?= e($row['mother_name_en']) ?: '—' ?></strong>
            </div>

            <div class="parent-detail">
                <span>رقم العينة الحالي</span>
                <strong><?= e($row['mother_sample_number']) ?: '—' ?></strong>
            </div>

            <div class="parent-detail">
                <span>رقم الوشم</span>
                <strong><?= e($row['mother_tattoo']) ?: '—' ?></strong>
            </div>

        </div>

        <div class="parent-actions">

            <button
                type="button"
                class="replace-btn"
                <?= !$motherProblem ? 'disabled' : '' ?>
                data-horse-id="<?= (int)$row['horse_id'] ?>"
                data-horse-name="<?= e($row['arabic_name']) ?>"
                data-parent-type="mother"
                data-parent-label="الأم"
                data-old-sample="<?= e($row['mother_sample_number']) ?>"
                data-old-parent="<?= e($row['mother_name_ar']) ?>"
            >
                تغيير عينة الأم
            </button>

            <?php if ($motherProblem): ?>
                <button
                    type="button"
                    class="print-btn"
                    data-print-horse
                >
                    طباعة الإرسالية
                </button>
            <?php endif; ?>

        </div>

    </div>

</div>

</div>
</article>

<?php endforeach; ?>

</section>

<?php endif; ?>


<section class="history-card">

<div class="history-head">
    <h2>آخر تغييرات عينات النسب</h2>
    <p>هذا السجل يحتفظ بالعينة السابقة والجديدة ولا يتم حذف التاريخ القديم.</p>
</div>

<div class="history-wrapper">

<table class="history-table">

<thead>
<tr>
    <th>#</th>
    <th>الخيل</th>
    <th>الطرف</th>
    <th>العينة السابقة</th>
    <th>العينة الجديدة</th>
    <th>الحالة</th>
    <th>المستخدم</th>
    <th>التاريخ</th>
</tr>
</thead>

<tbody>

<?php if (!$replacements): ?>

<tr>
    <td colspan="8" class="sample-inline-1">لا يوجد سجل تغييرات حتى الآن.</td>
</tr>

<?php else: ?>

<?php foreach ($replacements as $replacement): ?>

<tr>
    <td><?= (int)$replacement['id'] ?></td>
    <td><?= e($replacement['horse_name']) ?></td>
    <td><?= $replacement['parent_type'] === 'FATHER' ? 'الأب' : 'الأم' ?></td>
    <td><?= e($replacement['old_sample_number']) ?: '—' ?></td>
    <td><?= e($replacement['new_sample_number']) ?></td>
    <td><span class="status-pill">قيد المختبر</span></td>
    <td><?= e($replacement['user_name']) ?: '—' ?></td>
    <td><?= e($replacement['created_at']) ?></td>
</tr>

<?php endforeach; ?>

<?php endif; ?>

</tbody>
</table>

</div>
</section>

</main>
</div>


<!-- REPLACE MODAL -->
<div class="modal" id="replaceModal">

<div class="modal-box">

<div class="modal-header">
    <h3>تغيير عينة <span id="modalParentLabel"></span></h3>
    <button type="button" class="modal-close" id="modalClose">×</button>
</div>

<form id="replaceForm">

<div class="modal-body">

<input type="hidden" name="action" value="replace_parent_sample">
<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
<input type="hidden" name="horse_id" id="modalHorseId">
<input type="hidden" name="parent_type" id="modalParentType">

<div class="modal-summary" id="modalSummary">—</div>

<div class="change-line">

    <div class="change-box">
        <label>رقم العينة السابقة</label>
        <input type="text" id="modalOldSample" readonly>
    </div>

    <div class="change-arrow">←</div>

    <div class="change-box">
        <label>رقم العينة الجديدة</label>
        <input
            type="text"
            name="new_sample_number"
            id="modalNewSample"
            required
            autocomplete="off"
            placeholder="أدخل رقم العينة"
        >
        <div class="lookup-status" id="lookupStatus"></div>
    </div>

</div>

<div class="new-parent-preview" id="newParentPreview"></div>

<div class="modal-field">
    <label>سبب التغيير / ملاحظات</label>
    <textarea
        name="reason"
        id="modalReason"
        maxlength="2000"
        placeholder="مثال: إعادة اختيار الأب بسبب استبعاد العينة السابقة"
    ></textarea>
</div>

</div>

<div class="modal-footer">
    <button type="button" class="modal-cancel" id="modalCancel">إلغاء</button>
    <button type="submit" class="modal-save" id="modalSave">حفظ العينة الجديدة</button>
</div>

</form>
</div>
</div>

<div class="toast" id="toast"></div>

</div>
<script src="<?= BASE_URL ?>/samples/js/excluded.js" data-base-url="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>"></script>

</body>
</html>
