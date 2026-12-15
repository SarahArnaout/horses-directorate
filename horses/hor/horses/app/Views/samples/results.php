<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>نتائج المختبر</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= BASE_URL ?>/samples/css/results.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/includes/components/horse-search/search.css">
</head>

<body>
<?php require $sidebarFile; ?>
<div class="samples-content">
<div class="app-layout">



<main class="lab-page">

<header class="page-header">
    <div>
        <!--<span class="page-kicker">دائرة العينات</span>-->
        <h1>نتائج المختبر</h1>
        <!--<p>إدخال رقم المختبر، تحديث نتيجة العينة، ومتابعة العينات المطابقة والمستبعدة.</p>-->
    </div>

    <div class="header-actions">
        <a href="<?= BASE_URL ?>/horses/index" class="header-btn secondary">الخيول والعينات</a>
        <a href="<?= e($exportUrl) ?>" class="header-btn excel-btn">تصدير Excel</a>
        <a href="<?= BASE_URL ?>/samples/excluded" class="header-btn primary">العينات المستبعدة</a>
    </div>
</header>

<section class="statistics">
    <article class="stat-card"><span>إجمالي العينات</span><strong><?= (int)($stats['total'] ?? 0) ?></strong></article>
    <article class="stat-card warning"><span>قيد الاختبار</span><strong><?= (int)($stats['under_test'] ?? 0) ?></strong></article>
    <article class="stat-card success"><span>مطابق للطرفين</span><strong><?= (int)($stats['matched'] ?? 0) ?></strong></article>
    <article class="stat-card danger"><span>العينات المستبعدة</span><strong><?= (int)($stats['excluded'] ?? 0) ?></strong></article>
</section>

<section class="filters-card">
<h2>البحث والفلترة</h2>

<form method="GET" class="filters-grid">

<?php require (dirname(__DIR__,3) . '/samples') . '/../includes/components/horse-search/view.php'; ?>

<div class="filter-actions">
    <button type="submit" class="filter-button">تطبيق</button>
    <a href="<?= BASE_URL ?>/samples/results" class="reset-button">مسح</a>
</div>

</form>
</section>

<section class="table-card">

<div class="table-toolbar">
    <div>
        <h2>سجل نتائج المختبر</h2>
        <small>عرض <?= $fromRow ?> - <?= $toRow ?> من أصل <?= $totalFiltered ?> سجل</small>
    </div>
</div>

<?php if (!$rows): ?>

<div class="empty">لا توجد عينات مطابقة للفلاتر الحالية.</div>

<?php else: ?>

<div class="table-wrapper">
<table class="lab-table">

<thead>
<tr>
    <th>#</th>
    <th>الخيل</th>
    <th>العينة</th>
    <th>رقم المختبر + النتيجة</th>
    <th>PDF</th>
    <th>حالة الوشم</th>
    <th>عرض</th>
    <!--<th>إجراء</th>-->
</tr>
</thead>

<tbody>

<?php foreach ($rows as $row): ?>

<tr>

<td><?= (int)$row['sample_id'] ?><?php if(!empty($row['pending_lab_review'])): ?><br><small>بانتظار مراجعة النتيجة</small><?php endif; ?></td>

<td class="horse-name">
    <strong><?= e($row['arabic_name']) ?></strong>
    <span><?= e($row['english_name']) ?: '—' ?></span>
</td>

<td><?= e($row['sample_number']) ?: '—' ?></td>

<td>
    <form class="inline-lab-form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update_result">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="sample_id" value="<?= (int)$row['sample_id'] ?>">
        <input type="hidden" name="notes" value="<?= e($row['sample_notes']) ?>">
        <input type="text" name="lab_number" maxlength="100" value="<?= e($row['lab_number']) ?>" placeholder="رقم المختبر">
        <select name="laboratory_result" required>
            <?php foreach ([
                'UNDER_TEST'=>'قيد الاختبار',
                'BOTH_PARENTS_MATCH'=>'مطابق للطرفين',
                'MOTHER_EXCLUDED'=>'مستبعد الأم',
                'FATHER_EXCLUDED'=>'مستبعد الأب',
                'BOTH_PARENTS_EXCLUDED'=>'مستبعد الطرفين'
            ] as $rv=>$rt): ?>
                <option value="<?= $rv ?>" <?= $row['laboratory_result']===$rv?'selected':'' ?>><?= $rt ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="inline-save">حفظ</button>
    </form>
</td>

<td>
    <form class="inline-lab-form pdf-form sample-inline-1" method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update_result">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="sample_id" value="<?= (int)$row['sample_id'] ?>">
        <input type="hidden" name="lab_number" value="<?= e($row['lab_number']) ?>">
        <input type="hidden" name="laboratory_result" value="<?= e($row['laboratory_result']) ?>">
        <input type="hidden" name="notes" value="<?= e($row['sample_notes']) ?>">
        <div class="pdf-tools">
            <label class="pdf-label">رفع PDF
                <input type="file" name="lab_result_pdf" accept="application/pdf,.pdf" class="pdf-input">
            </label>
            <span class="pdf-name">لم يتم اختيار ملف</span>
            <button type="submit" class="inline-save">حفظ PDF</button>
            <?php if (!empty($row['lab_result_pdf'])): ?>
                <a class="pdf-link" href="<?= e(BASE_URL . '/document?path=' . rawurlencode($row['lab_result_pdf'])) ?>" target="_blank" rel="noopener">عرض PDF</a>
                <label class="pdf-remove"><input type="checkbox" name="remove_pdf" value="1"> حذف الحالي</label>
            <?php endif; ?>
        </div>
    </form>
</td>

<td>
    <span class="badge <?= tattooStatusClass($row['tattoo_status']) ?>">
        <?= tattooStatusText($row['tattoo_status']) ?>
    </span>
</td>

<td>
    <button
        type="button"
        class="view-btn"
        data-row='<?= e(json_encode(
            $row,
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_HEX_APOS
            | JSON_HEX_QUOT
        )) ?>'
    >
        عرض
    </button>
</td>


</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>


<div class="pagination-wrap">

    <div class="pagination-info">
        الصفحة <?= $page ?> من <?= $totalPages ?>
    </div>

    <nav class="pagination">

        <a
            href="<?= $page > 1 ? e(pageUrl($page - 1)) : '#' ?>"
            class="page-link <?= $page <= 1 ? 'disabled' : '' ?>"
        >
            السابق
        </a>

        <?php
        $startPage = max(1, $page - 2);
        $endPage = min($totalPages, $page + 2);
        ?>

        <?php if ($startPage > 1): ?>
            <a href="<?= e(pageUrl(1)) ?>" class="page-link">1</a>
            <?php if ($startPage > 2): ?>
                <span class="page-link disabled">...</span>
            <?php endif; ?>
        <?php endif; ?>

        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
            <a
                href="<?= e(pageUrl($i)) ?>"
                class="page-link <?= $i === $page ? 'active' : '' ?>"
            >
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($endPage < $totalPages): ?>
            <?php if ($endPage < $totalPages - 1): ?>
                <span class="page-link disabled">...</span>
            <?php endif; ?>

            <a
                href="<?= e(pageUrl($totalPages)) ?>"
                class="page-link"
            >
                <?= $totalPages ?>
            </a>
        <?php endif; ?>

        <a
            href="<?= $page < $totalPages ? e(pageUrl($page + 1)) : '#' ?>"
            class="page-link <?= $page >= $totalPages ? 'disabled' : '' ?>"
        >
            التالي
        </a>

    </nav>

</div>

<?php endif; ?>

</section>

</main>
</div>

<div class="modal details-modal" id="detailsModal">

<div class="modal-box">

<div class="modal-header">
    <h3 id="detailsTitle">تفاصيل العينة والخيل</h3>
    <button type="button" class="modal-close" id="detailsClose">×</button>
</div>

<div class="modal-body">
    <div class="details-grid" id="detailsGrid"></div>
</div>

</div>

</div>


<div class="modal" id="resultModal">
<div class="modal-box">

<div class="modal-header">
    <h3>إدخال نتيجة المختبر</h3>
    <button type="button" class="modal-close" id="modalClose">×</button>
</div>

<form id="resultForm">

<div class="modal-body">

<input type="hidden" name="action" value="update_result">
<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
<input type="hidden" name="sample_id" id="modalSampleId">

<div class="sample-summary">
    <div class="summary-item"><span>الخيل</span><strong id="summaryHorse">—</strong></div>
    <div class="summary-item"><span>رقم العينة</span><strong id="summarySample">—</strong></div>
    <div class="summary-item"><span>الأب</span><strong id="summaryFather">—</strong></div>
    <div class="summary-item"><span>الأم</span><strong id="summaryMother">—</strong></div>
</div>

<div class="modal-fields">

<div class="modal-field">
    <label>رقم المختبر</label>
    <input type="text" name="lab_number" id="modalLabNumber" maxlength="100">
</div>

<div class="modal-field">
    <label>نتيجة المختبر</label>
    <select name="laboratory_result" id="modalResult" required>
        <option value="UNDER_TEST">قيد الاختبار</option>
        <option value="BOTH_PARENTS_MATCH">مطابق للطرفين</option>
        <option value="MOTHER_EXCLUDED">مستبعد الأم</option>
        <option value="FATHER_EXCLUDED">مستبعد الأب</option>
        <option value="BOTH_PARENTS_EXCLUDED">مستبعد الطرفين</option>
    </select>
</div>

<div class="result-warning" id="resultWarning">
    تنبيه: هذه نتيجة استبعاد. راجع بيانات الأب والأم قبل الحفظ.
</div>

<div class="modal-field">
    <label>ملاحظات</label>
    <textarea name="notes" id="modalNotes" maxlength="2000"></textarea>
</div>

</div>
</div>

<div class="modal-footer">
    <button type="button" class="modal-cancel" id="modalCancel">إلغاء</button>
    <button type="submit" class="modal-save" id="modalSave">حفظ النتيجة</button>
</div>

</form>
</div>
</div>

<div class="toast" id="toast"></div>

</div>
<script src="<?= BASE_URL ?>/samples/js/results.js"></script>

</body>
</html>
