<?php declare(strict_types=1); ?>
<!doctype html>

<html lang="ar" dir="rtl">

<head>
 <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta charset="utf-8">

<meta
    name="viewport"
    content="width=device-width,initial-scale=1"
>

<title>المولدين</title>

<link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap"
    rel="stylesheet"
>

<link rel="stylesheet" href="css/breeders.css">

</head>

<body>

<?php require $sidebarFile; ?>
<div class="registration-content" id="registration-content" data-error-modal="<?= (!empty($errors) || !empty($editErrors)) ? '1' : '0' ?>" data-base-url="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>">
<div class="app-layout">

<main class="page">

<?php if ($successMessage !== ''): ?>

<div class="success-message">
    <?= e($successMessage) ?>
</div>

<?php endif; ?>

<header class="head">

    <h1>
        المولدين
    </h1>

    <button
        type="button"
        class="btn"
        id="openAddModal"
    >
        + إضافة مولد جديد
    </button>

</header>


<section class="stats">

    <div class="stat">
        <span>إجمالي المولدين</span>
        <strong><?= $totalBreeders ?></strong>
    </div>

    <div class="stat">
        <span>مولدين لديهم خيول</span>
        <strong><?= $totalBreedersWithHorses ?></strong>
    </div>

    <div class="stat">
        <span>الخيول المرتبطة بالمولدين</span>
        <strong><?= $totalBredHorses ?></strong>
    </div>

</section>


<section class="search">

<form method="GET">

    <input
        type="text"
        name="search"
        value="<?= e($search) ?>"
        placeholder="الاسم العربي أو الإنكليزي أو الهاتف أو العنوان"
    >

    <button type="submit">
        بحث
    </button>

    <a
        class="reset"
        href="<?= BASE_URL ?>/registration/breeders"
    >
        مسح
    </a>

</form>

</section>


<section class="card">

<div class="card-head">

    <h2>
        قائمة المولدين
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


<?php if (!$breeders): ?>

<div class="empty">
    لا توجد نتائج.
</div>

<?php else: ?>

<div class="wrap">

<table>

<thead>

<tr>
    <th>#</th>
    <th>المولد</th>
    <th>رقم الهوية</th>
    <th>الهاتف</th>
    <th>العنوان</th>
    <th>صورة الهوية</th>
    <th>عدد الخيول</th>
    <th>تاريخ الإضافة</th>
    <th>إجراء</th>
</tr>

</thead>

<tbody>

<?php foreach ($breeders as $breeder): ?>

<tr>

    <td>
        <?= (int)$breeder['id'] ?>
    </td>

    <td class="name">

        <strong>
            <?= e($breeder['arabic_name']) ?>
        </strong>

        <span>
            <?= e($breeder['english_name']) ?: '—' ?>
        </span>

    </td>

    <td dir="ltr">
        <?= e($breeder['identity_number']) ?: '—' ?>
    </td>

    <td>
        <?= e($breeder['phone']) ?: '—' ?>
    </td>

    <td>
        <?= e($breeder['address']) ?: '—' ?>
    </td>

    <td>

        <?php if (!empty($breeder['identity_image'])): ?>

            <img
                class="thumb identity-image"
                src="<?= e(BASE_URL . '/document?path=' . rawurlencode($breeder['identity_image'])) ?>"
                data-full="<?= e(BASE_URL . '/document?path=' . rawurlencode($breeder['identity_image'])) ?>"
                alt=""
            >

        <?php else: ?>

            —

        <?php endif; ?>

    </td>

    <td>

        <span class="count">
            <?= (int)$breeder['horses_count'] ?>
        </span>

    </td>

    <td>
        <?= e($breeder['created_at']) ?>
    </td>

    <td>

        <button
            type="button"
            class="edit-btn"
            data-breeder='<?= e(json_encode([
                "id" => $breeder["id"],
                "arabic_name" => $breeder["arabic_name"],
                "english_name" => $breeder["english_name"],
                "identity_number" => $breeder["identity_number"],
                "phone" => $breeder["phone"],
                "address" => $breeder["address"],
                "identity_image" => $breeder["identity_image"]
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>'
        >
            تعديل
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
            href="<?= $page > 1 ? e(breederPageUrl($page - 1)) : '#' ?>"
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
                href="<?= e(breederPageUrl(1)) ?>"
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
                href="<?= e(breederPageUrl($i)) ?>"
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
                href="<?= e(breederPageUrl($totalPages)) ?>"
                class="page-link"
            >
                <?= $totalPages ?>
            </a>

        <?php endif; ?>


        <a
            href="<?= $page < $totalPages ? e(breederPageUrl($page + 1)) : '#' ?>"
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
     ADD MODAL
========================================================= -->

<div
    class="modal <?= !empty($errors) ? 'show' : '' ?>"
    id="addModal"
>

<div class="modal-box">

<div class="modal-head">

    <h3>
        إضافة مولد جديد
    </h3>

    <button
        type="button"
        class="modal-close"
        id="closeAddModal"
    >
        ×
    </button>

</div>


<form
    method="POST"
    enctype="multipart/form-data"
    id="addForm"
>
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

<input
    type="hidden"
    name="action"
    value="add_breeder"
>


<div class="modal-body">

<?php if (!empty($errors)): ?>

<div class="errors">

    <ul>

        <?php foreach ($errors as $error): ?>

            <li>
                <?= e($error) ?>
            </li>

        <?php endforeach; ?>

    </ul>

</div>

<?php endif; ?>


<div class="form-grid">

    <div class="field">

        <label>
            الاسم العربي *
        </label>

        <input
            type="text"
            name="arabic_name"
            maxlength="150"
            value="<?= ($_POST['action'] ?? '') === 'add_breeder' ? e($_POST['arabic_name'] ?? '') : '' ?>"
            required
        >

    </div>


    <div class="field">

        <label>
            الاسم الإنكليزي
        </label>

        <input
            type="text"
            name="english_name"
            maxlength="150"
            dir="ltr"
            value="<?= ($_POST['action'] ?? '') === 'add_breeder' ? e($_POST['english_name'] ?? '') : '' ?>"
        >

    </div>


    <div class="field">

        <label>
            رقم الهوية
        </label>

        <input
            type="text"
            name="identity_number"
            maxlength="50"
            dir="ltr"
            value="<?= ($_POST['action'] ?? '') === 'add_breeder' ? e($_POST['identity_number'] ?? '') : '' ?>"
        >

    </div>


    <div class="field">

        <label>
            رقم الهاتف
        </label>

        <input
            type="text"
            name="phone"
            maxlength="40"
            dir="ltr"
            value="<?= ($_POST['action'] ?? '') === 'add_breeder' ? e($_POST['phone'] ?? '') : '' ?>"
        >

    </div>


    <div class="field">

        <label>
            العنوان
        </label>

        <input
            type="text"
            name="address"
            maxlength="500"
            value="<?= ($_POST['action'] ?? '') === 'add_breeder' ? e($_POST['address'] ?? '') : '' ?>"
        >

    </div>


    <div class="field full">

        <label>
            صورة الهوية
        </label>

        <div class="image-box">

            <input
                type="file"
                name="identity_image"
                id="addImageInput"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <img
                class="preview"
                id="addPreview"
                alt=""
            >

        </div>

    </div>

</div>

</div>


<div class="modal-footer">

    <button
        type="button"
        class="cancel"
        id="cancelAdd"
    >
        إلغاء
    </button>

    <button
        type="submit"
        class="save"
        id="saveAdd"
    >
        حفظ المولد
    </button>

</div>

</form>

</div>

</div>


<!-- =========================================================
     EDIT MODAL
========================================================= -->

<div
    class="modal <?= !empty($editErrors) ? 'show' : '' ?>"
    id="editModal"
>

<div class="modal-box">

<div class="modal-head">

    <h3>
        تعديل بيانات المولد
    </h3>

    <button
        type="button"
        class="modal-close"
        id="closeEditModal"
    >
        ×
    </button>

</div>


<form
    method="POST"
    enctype="multipart/form-data"
    id="editForm"
>
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

<input
    type="hidden"
    name="action"
    value="update_breeder"
>

<input
    type="hidden"
    name="breeder_id"
    id="editBreederId"
    value="<?= e($_POST['breeder_id'] ?? '') ?>"
>


<div class="modal-body">

<?php if (!empty($editErrors)): ?>

<div class="errors">

    <ul>

        <?php foreach ($editErrors as $error): ?>

            <li>
                <?= e($error) ?>
            </li>

        <?php endforeach; ?>

    </ul>

</div>

<?php endif; ?>


<div class="form-grid">

    <div class="field">

        <label>
            الاسم العربي *
        </label>

        <input
            type="text"
            name="arabic_name"
            id="editArabicName"
            maxlength="150"
            value="<?= ($_POST['action'] ?? '') === 'update_breeder' ? e($_POST['arabic_name'] ?? '') : '' ?>"
            required
        >

    </div>


    <div class="field">

        <label>
            الاسم الإنكليزي
        </label>

        <input
            type="text"
            name="english_name"
            id="editEnglishName"
            maxlength="150"
            dir="ltr"
            value="<?= ($_POST['action'] ?? '') === 'update_breeder' ? e($_POST['english_name'] ?? '') : '' ?>"
        >

    </div>


    <div class="field">

        <label>
            رقم الهوية
        </label>

        <input
            type="text"
            name="identity_number"
            id="editIdentityNumber"
            maxlength="50"
            dir="ltr"
            value="<?= ($_POST['action'] ?? '') === 'update_breeder' ? e($_POST['identity_number'] ?? '') : '' ?>"
        >

    </div>


    <div class="field">

        <label>
            رقم الهاتف
        </label>

        <input
            type="text"
            name="phone"
            id="editPhone"
            maxlength="40"
            dir="ltr"
            value="<?= ($_POST['action'] ?? '') === 'update_breeder' ? e($_POST['phone'] ?? '') : '' ?>"
        >

    </div>


    <div class="field">

        <label>
            العنوان
        </label>

        <input
            type="text"
            name="address"
            id="editAddress"
            maxlength="500"
            value="<?= ($_POST['action'] ?? '') === 'update_breeder' ? e($_POST['address'] ?? '') : '' ?>"
        >

    </div>


    <div class="field full">

        <label>
            صورة الهوية الجديدة
        </label>

        <div class="image-box">

            <small>
                إذا لم ترغب بتغيير الصورة، اترك الحقل فارغاً.
            </small>

            <input
                type="file"
                name="identity_image"
                id="editImageInput"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <img
                class="preview"
                id="currentEditImage"
                alt=""
            >

            <img
                class="preview"
                id="editPreview"
                alt=""
            >

        </div>

    </div>

</div>

</div>


<div class="modal-footer">

    <button
        type="button"
        class="cancel"
        id="cancelEdit"
    >
        إلغاء
    </button>

    <button
        type="submit"
        class="save"
        id="saveEdit"
    >
        حفظ التعديلات
    </button>

</div>

</form>

</div>

</div>


<!-- =========================================================
     LIGHTBOX
========================================================= -->

<div
    class="lightbox"
    id="lightbox"
>

<button
    type="button"
    class="lightbox-close"
    id="lightboxClose"
>
    ×
</button>

<img
    src=""
    alt=""
    id="lightboxImage"
>

</div>


</div>
<script src="js/breeders.js"></script>

</body>

</html>
