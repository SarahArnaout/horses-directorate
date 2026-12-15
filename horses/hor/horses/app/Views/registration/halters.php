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

<title>الرسن</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
>

<link rel="stylesheet" href="css/halters.css">

</head>

<body>

<?php require $sidebarFile; ?>
<div class="registration-content" id="registration-content" data-base-url="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>">
<div class="app-layout">

<main class="halters-page">

<header class="page-header">

    <div>

        <h1>
            الرسن
        </h1>
    </div>


    <button
        type="button"
        class="add-btn"
        id="openAddHalterModal"
    >
        + إضافة رسن جديد
    </button>

</header>


<?php if ($message): ?>

<div class="alert <?= e($messageType) ?>">
    <?= e($message) ?>
</div>

<?php endif; ?>


<section class="statistics">

    <article class="stat-card">

        <span>
            إجمالي الرسن
        </span>

        <strong>
            <?= $totalHalters ?>
        </strong>

    </article>


    <article class="stat-card">

        <span>
            الرسن المستخدمة حالياً
        </span>

        <strong>
            <?= $totalUsedHalters ?>
        </strong>

    </article>


    <article class="stat-card">

        <span>
            الخيول المرتبطة برسن
        </span>

        <strong>
            <?= $totalHorsesWithHalter ?>
        </strong>

    </article>

</section>


<section class="search-card">

<form
    method="GET"
    class="search-form"
>

    <input
        type="text"
        name="search"
        value="<?= e($search) ?>"
        placeholder="بحث باسم الرسن العربي أو الإنكليزي..."
    >


    <button
        type="submit"
        class="search-btn"
    >
        بحث
    </button>


    <a
        href="<?= BASE_URL ?>/registration/halters"
        class="reset-btn"
    >
        مسح
    </a>

</form>

</section>


<section class="table-card">

<div class="table-head">

    <h2>
        قائمة الرسن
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


<?php if (!$halters): ?>

<div class="empty">
    لا توجد رسن مطابقة للبحث.
</div>

<?php else: ?>

<div class="table-wrapper">

<table class="halters-table">

<thead>

<tr>

    <th>#</th>

    <th>
        اسم الرسن
    </th>

    <th>
        عدد الخيول الحالية
    </th>

    <th>
        تاريخ الإضافة
    </th>

</tr>

</thead>


<tbody>

<?php foreach ($halters as $halter): ?>

<tr>

    <td>
        <?= (int)$halter['id'] ?>
    </td>


    <td class="halter-name">

        <strong>
            <?= e($halter['arabic_name']) ?>
        </strong>

        <span>
            <?= e($halter['english_name']) ?: '—' ?>
        </span>

    </td>


    <td>

        <span class="horses-count">

            <?= (int)$halter['horses_count'] ?>

        </span>

    </td>


    <td>
        <?= e($halter['created_at']) ?>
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
            href="<?= $page > 1 ? e(halterPageUrl($page - 1)) : '#' ?>"
            class="page-link <?= $page <= 1 ? 'disabled' : '' ?>"
        >
            السابق
        </a>

        <?php
        $startPage = max(1, $page - 2);
        $endPage = min($totalPages, $page + 2);
        ?>

        <?php if ($startPage > 1): ?>

            <a
                href="<?= e(halterPageUrl(1)) ?>"
                class="page-link"
            >
                1
            </a>

            <?php if ($startPage > 2): ?>
                <span class="page-link disabled">...</span>
            <?php endif; ?>

        <?php endif; ?>

        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>

            <a
                href="<?= e(halterPageUrl($i)) ?>"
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
                href="<?= e(halterPageUrl($totalPages)) ?>"
                class="page-link"
            >
                <?= $totalPages ?>
            </a>

        <?php endif; ?>

        <a
            href="<?= $page < $totalPages ? e(halterPageUrl($page + 1)) : '#' ?>"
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
     ADD HALTER MODAL
========================================================= -->

<div
    class="modal <?= $openModal ? 'show' : '' ?>"
    id="halterModal"
>

<div class="modal-box">

<div class="modal-header">

    <h3>
        إضافة رسن جديد
    </h3>


    <button
        type="button"
        class="modal-close"
        id="closeHalterModal"
    >
        ×
    </button>

</div>


<form
    method="POST"
    id="halterForm"
>

<input
    type="hidden"
    name="action"
    value="add_halter"
>

<input
    type="hidden"
    name="csrf_token"
    value="<?= e($_SESSION['csrf_token']) ?>"
>


<div class="modal-body">

    <div class="modal-field">

        <label>
            اسم الرسن بالعربي
            <b>*</b>
        </label>

        <input
            type="text"
            name="arabic_name"
            maxlength="150"
            value="<?= e($old['arabic_name'] ?? '') ?>"
            required
        >

    </div>


    <div class="modal-field">

        <label>
            اسم الرسن بالإنكليزي
        </label>

        <input
            type="text"
            name="english_name"
            maxlength="150"
            value="<?= e($old['english_name'] ?? '') ?>"
        >

    </div>

</div>


<div class="modal-footer">

    <button
        type="button"
        class="modal-cancel"
        id="cancelHalterModal"
    >
        إلغاء
    </button>


    <button
        type="submit"
        class="modal-save"
        id="saveHalterBtn"
    >
        حفظ الرسن
    </button>

</div>

</form>

</div>

</div>


</div>
<script src="js/halters.js"></script>

</body>

</html>
