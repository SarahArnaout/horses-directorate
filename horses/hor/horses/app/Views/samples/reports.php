<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width,initial-scale=1"
>

<title>الطباعة والتقارير</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
>

<link rel="stylesheet" href="<?= BASE_URL ?>/samples/css/reports.css">

<link rel="stylesheet" href="<?= BASE_URL ?>/includes/components/horse-search/search.css">
</head>

<body>
<?php require $sidebarFile; ?>
<div class="samples-content">

<div class="app-layout">



<main class="reports-page">

<header class="page-header">

<div>
    <!--<span class="page-kicker">دائرة العينات</span>-->
    <h1>الطباعة والتقارير</h1>
    <!--<p>إنشاء تقارير الخيول والعينات ونتائج المختبر وحالات الوشم مع الفلترة والطباعة والتصدير إلى Excel.</p>-->
</div>

<div class="header-actions">

    <button
        type="button"
        class="action-btn primary"
        id="printReportBtn"
    >
        طباعة التقرير
    </button>

    <a href="<?= e($exportUrl) ?>" class="action-btn excel">
        تصدير Excel
    </a>

</div>

</header>


<!-- REPORT TYPES -->

<section class="report-types">

<a
    href="?<?= http_build_query(array_merge($_GET, ['report_type'=>'horses', 'export'=>null, 'page'=>1])) ?>"
    class="report-type <?= $reportType === 'horses' ? 'active' : '' ?>"
>
    <strong>تقرير الخيول</strong>
    <span>المعلومات الأساسية والنسب والمالك</span>
</a>

<a
    href="?<?= http_build_query(array_merge($_GET, ['report_type'=>'samples', 'export'=>null, 'page'=>1])) ?>"
    class="report-type <?= $reportType === 'samples' ? 'active' : '' ?>"
>
    <strong>تقرير العينات</strong>
    <span>أرقام العينات وبيانات الأب والأم</span>
</a>

<a
    href="?<?= http_build_query(array_merge($_GET, ['report_type'=>'lab_results', 'export'=>null, 'page'=>1])) ?>"
    class="report-type <?= $reportType === 'lab_results' ? 'active' : '' ?>"
>
    <strong>نتائج المختبر</strong>
    <span>رقم المختبر والنتائج</span>
</a>

<a
    href="?<?= http_build_query(array_merge($_GET, ['report_type'=>'tattoo', 'export'=>null, 'page'=>1])) ?>"
    class="report-type <?= $reportType === 'tattoo' ? 'active' : '' ?>"
>
    <strong>حالات الوشم</strong>
    <span>قيد الوشم وتم الوشم وغير موشوم</span>
</a>

</section>


<!-- STATISTICS -->

<section class="statistics">

<article class="stat-card">
    <span>عدد السجلات</span>
    <strong><?= $totalFiltered ?></strong>
</article>

<article class="stat-card">
    <span>ذكور</span>
    <strong><?= $males ?></strong>
</article>

<article class="stat-card">
    <span>إناث</span>
    <strong><?= $females ?></strong>
</article>

<article class="stat-card">
    <span><?= $reportType === 'tattoo' ? 'قيد الوشم' : 'مطابق للطرفين' ?></span>
    <strong><?= $reportType === 'tattoo' ? $pendingTattoo : $matched ?></strong>
</article>

</section>


<!-- FILTERS -->

<section class="filters-card">

<h2>فلترة التقرير</h2>

<form method="GET" class="filters-grid" id="reportFilterForm">

<input type="hidden" name="report_type" value="<?= e($reportType) ?>">

<?php require (dirname(__DIR__,3) . '/samples') . '/../includes/components/horse-search/view.php'; ?>

<div class="filter-actions">

<button
    type="submit"
    class="action-btn primary"
>
    إنشاء التقرير
</button>

<a
    href="<?= BASE_URL ?>/samples/reports?report_type=<?= e($reportType) ?>"
    class="action-btn"
>
    مسح
</a>

</div>

</form>

</section>


<div class="print-only print-meta">

<h1><?= e($reportTitle) ?></h1>

<p>
    تاريخ الطباعة:
    <?= date('Y-m-d H:i') ?>
</p>

<p>
    عدد السجلات:
    <?= $totalFiltered ?>
</p>

</div>


<!-- REPORT -->

<section class="report-card">

<div class="report-head">

<div>
    <h2><?= e($reportTitle) ?></h2>
    <small><?= $totalFiltered ?> سجل</small>
</div>

</div>


<?php if (!$rows): ?>

<div class="empty">
    لا توجد نتائج مطابقة للفلاتر الحالية.
</div>

<?php else: ?>

<div class="table-wrapper">

<table class="report-table">

<thead>
<tr>
    <!--<th>#</th>-->
    <th>الخيل</th>
    <th>رقم الوشم</th>
    <th>رقم الطرد</th>
    <!--<th>الجنس</th>-->
    <!--<th>الميلاد</th>-->
    <th>اللون</th>
    <!--<th>التصنيف</th>-->
    <!--<th>النوع</th>-->
    <!--<th>المحافظة</th>-->
    <th>المالك</th>
    <!--<th>المولد</th>-->
    <th class="view-column">عرض</th>
</tr>
</thead>

<tbody>

<?php foreach ($rows as $row): ?>

<tr>

    <!--<td>-->
    <!--    <?= (int)$row['id'] ?>-->
    <!--</td>-->

    <td class="horse-name">

        <strong>
            <?= e($row['arabic_name']) ?>
        </strong>

        <span>
            <?= e($row['english_name']) ?: '—' ?>
        </span>

    </td>

    <td>
        <?= e($row['tattoo_number']) ?: '—' ?>
    </td>

    <td>
        <?= e($row['parcel_number']) ?: '—' ?>
    </td>

    <!--<td>-->
    <!--    <?= $row['gender'] === 'M' ? 'ذكر' : 'أنثى' ?>-->
    <!--</td>-->

    <!--<td>-->
    <!--    <?= e($row['birth_date']) ?: '—' ?>-->
    <!--</td>-->

    <td>
        <?= e($row['color']) ?: '—' ?>
    </td>

    <!--<td>-->
    <!--    <?= e(originTypeText($row['origin_type'])) ?>-->
    <!--</td>-->

    <!--<td>-->
    <!--    <?= e($row['horse_type']) ?: '—' ?>-->
    <!--</td>-->

    <!--<td>-->
    <!--    <?= e($row['governorate_name']) ?: '—' ?>-->
    <!--</td>-->

    <td>
        <?= e($row['owner_name']) ?: '—' ?>
    </td>

    <!--<td>-->
    <!--    <?= e($row['breeder_name']) ?: '—' ?>-->
    <!--</td>-->

    <td class="view-column">

        <button
            type="button"
            class="view-btn"
            data-horse='<?= e(json_encode(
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
        عرض
        <?= $fromRow ?>
        -
        <?= $toRow ?>
        من أصل
        <?= $totalFiltered ?>
        سجل
    </div>


    <nav class="pagination">

        <a
            href="<?= $page > 1 ? e(pageUrl($page - 1)) : '#' ?>"
            class="page-link <?= $page <= 1 ? 'disabled' : '' ?>"
        >
            السابق
        </a>


        <?php
        $startPage =
            max(
                1,
                $page - 2
            );

        $endPage =
            min(
                $totalPages,
                $page + 2
            );
        ?>


        <?php if ($startPage > 1): ?>

            <a
                href="<?= e(pageUrl(1)) ?>"
                class="page-link"
            >
                1
            </a>

            <?php if ($startPage > 2): ?>

                <span class="page-link disabled">
                    ...
                </span>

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

                <span class="page-link disabled">
                    ...
                </span>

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


<!-- =========================================================
     HORSE DETAILS MODAL
========================================================= -->

<div
    class="horse-modal"
    id="horseModal"
>

<div class="horse-modal-box">

<div class="horse-modal-head">

    <h3 id="horseModalTitle">
        معلومات الخيل
    </h3>

    <button
        type="button"
        class="horse-modal-close"
        id="horseModalClose"
    >
        ×
    </button>

</div>

<div class="horse-modal-body">

    <div
        class="details-grid"
        id="horseDetailsGrid"
    ></div>

</div>

</div>

</div>


</div>
<script src="<?= BASE_URL ?>/samples/js/reports.js"></script>

</body>

</html>
