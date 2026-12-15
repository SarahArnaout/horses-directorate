<?php declare(strict_types=1); ?>
<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>
      <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width,initial-scale=1"
>

<title>
    سجل الخيول
</title>

<link
    rel="preconnect"
    href="https://fonts.googleapis.com"
>

<link
    rel="preconnect"
    href="https://fonts.gstatic.com"
    crossorigin
>

<link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
>

<link rel="stylesheet" href="<?= BASE_URL ?>/samples/css/all_hores.css">

 <link rel="icon" type="image/jpeg" href="/photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="/photo/logo.jpeg">
    
    
<link rel="stylesheet" href="<?= BASE_URL ?>/includes/components/horse-search/search.css">
</head>

<body>
<?php require $sidebarFile; ?>
<div class="samples-content">

<div class="app-layout">



<main class="horses-page">


<header class="page-header">

    <div>

        <h1>
            معلومات الخيول
        </h1>

    </div>


    <div class="header-actions">

        <a
            href="<?= e($printUrl) ?>"
            class="print-btn"
            target="_blank"
        >
            طباعة للمخبر
        </a>

        <a
            href="<?= e($exportUrl) ?>"
            class="excel-btn"
        >
            تصدير Excel
        </a>

        <a
            href="<?= BASE_URL ?>/horses/create"
            class="add-btn"
        >
            + إدخال خيل جديد
        </a>

    </div>

</header>


<section class="statistics">

    <article class="stat-card">

        <span>
            إجمالي الخيول
        </span>

        <strong>
            <?= $totalHorses ?>
        </strong>

    </article>


    <article class="stat-card">

        <span>
            الذكور
        </span>

        <strong>
            <?= $totalMales ?>
        </strong>

    </article>


    <article class="stat-card">

        <span>
            الإناث
        </span>

        <strong>
            <?= $totalFemales ?>
        </strong>

    </article>


    <article class="stat-card">

        <span>
            نتائج البحث
        </span>

        <strong>
            <?= $totalFiltered ?>
        </strong>

    </article>

</section>


<section class="filters-card">

<div class="filters-title">

    <h2>
        البحث والفلترة
    </h2>

</div>


<form
    method="GET"
    class="filters-grid"
    id="filterForm"
>

    <?php require (dirname(__DIR__,3) . '/samples') . '/../includes/components/horse-search/view.php'; ?>

<div class="filter-actions">

        <button
            type="submit"
            class="filter-button"
        >
            تطبيق الفلترة
        </button>

        <a
            href="<?= BASE_URL ?>/samples/all_hores"
            class="reset-button"
        >
            مسح
        </a>

    </div>

</form>

</section>


<section class="table-card">


<div class="table-toolbar">

    <div>

        <h2>
            سجل الخيول
        </h2>

        <small>
            عرض
            <?= $fromRow ?>
            -
            <?= $toRow ?>
            من أصل
            <?= $totalFiltered ?>
            سجل
        </small>

    </div>

</div>


<?php if (!$horses): ?>

<div class="empty-state">

    لا توجد نتائج.

</div>

<?php else: ?>


<div class="table-wrapper">

<table class="horses-table">

<thead>

<tr>

    <th>
        #
    </th>

    <th>
        اسم الخيل
    </th>

    <th>
        رقم العينة
    </th>

    <th>
        رقم الوشم
    </th>

    <th>
        المحافظة
    </th>

    <th>
        عرض
    </th>

</tr>

</thead>


<tbody>

<?php foreach ($horses as $horse): ?>

<tr>

    <td>
        <?= (int)$horse['id'] ?>
    </td>


    <td class="horse-name">

        <strong>
            <?= e($horse['arabic_name']) ?>
        </strong>

        <span>
            <?= e($horse['english_name']) ?: '—' ?>
        </span>

    </td>


    <td>
        <?= e($horse['sample_number']) ?: '—' ?>
    </td>


    <td>
        <?= e($horse['tattoo_number']) ?: '—' ?>
    </td>


    <td>
        <?= e($horse['governorate_name']) ?: '—' ?>
    </td>


    <td>

        <button
            type="button"
            class="view-btn"
            data-horse='<?= e(json_encode(
                $horse,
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

        الصفحة
        <?= $page ?>
        من
        <?= $totalPages ?>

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
    class="modal"
    id="horseModal"
>

<div class="modal-box">


<div class="modal-head">

    <h3 id="modalHorseTitle">
        معلومات الخيل
    </h3>


    <button
        type="button"
        class="modal-close"
        id="closeHorseModal"
    >
        ×
    </button>

</div>


<div class="modal-body">

<div
    class="details-grid"
    id="horseDetails"
>

</div>

</div>


</div>

</div>


</div>
<script src="<?= BASE_URL ?>/samples/js/all_hores.js"></script>

</body>

</html>
