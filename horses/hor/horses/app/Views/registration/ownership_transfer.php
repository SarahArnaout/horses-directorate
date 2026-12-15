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

<title>نقل الملكية</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
>

<link rel="stylesheet" href="css/ownership_transfer.css">

</head>

<body>

<?php require $sidebarFile; ?>
<div class="registration-content" id="registration-content" data-base-url="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>">
<div class="app-layout">

<main class="ownership-page">

<header class="page-header">

    <h1>
        نقل ملكية الخيل
    </h1>
</header>


<?php if ($message): ?>

<div class="alert <?= e($messageType) ?>">
    <?= e($message) ?>
</div>

<?php endif; ?>


<?php if ($correction): ?><div class="alert error">طلب تصحيح: <?=e((string)$correction['admin_note'])?>. يرجى مراجعة البيانات وإرفاق صورة الإجراء مجدداً.</div><div id="ownershipCorrection" hidden data-values="<?=e(json_encode($correction,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE))?>"></div><?php endif; ?>
<section class="card">

<div class="card-head">

    <h2>
        نقل ملكية جديد
    </h2>
</div>


<div class="card-body">

<form
    method="POST"
    enctype="multipart/form-data"
    id="ownershipForm"
>

<?php if ($correction): ?><input type="hidden" name="correction_id" value="<?= (int)$correction['id'] ?>"><?php endif; ?>
<input
    type="hidden"
    name="action"
    value="transfer_ownership"
>

<input
    type="hidden"
    name="csrf_token"
    value="<?= e($_SESSION['csrf_token']) ?>"
>

<input
    type="hidden"
    name="horse_id"
    id="horse_id"
>


<input type="hidden" name="expected_owner_id" id="expected_owner_id">
<input type="hidden" name="expected_ownership_date" id="expected_ownership_date">
<div class="form-grid">

    <div class="field full">

        <label>
            رقم عينة الخيل
            <b>*</b>
        </label>

        <div class="lookup-row">

            <input
                type="text"
                id="sample_number"
                autocomplete="off"
                required
            >

            <button
                type="button"
                class="lookup-btn"
                id="lookupHorseBtn"
            >
                جلب الخيل
            </button>

        </div>

        <small
            class="lookup-message"
            id="horseLookupMessage"
        ></small>


        <div
            class="horse-preview"
            id="horsePreview"
        >

            <div class="preview-item">
                <span>اسم الخيل</span>
                <strong id="previewHorseName">—</strong>
            </div>

            <div class="preview-item">
                <span>الاسم الإنكليزي</span>
                <strong id="previewHorseNameEn">—</strong>
            </div>

            <div class="preview-item">
                <span>رقم الوشم</span>
                <strong id="previewTattoo">—</strong>
            </div>

            <div class="preview-item">
                <span>المالك الحالي</span>
                <strong id="previewCurrentOwner">—</strong>
            </div>

            <div class="preview-item">
                <span>اللون</span>
                <strong id="previewColor">—</strong>
            </div>

            <div class="preview-item">
                <span>المواليد</span>
                <strong id="previewBirthDate">—</strong>
            </div>

            <div class="preview-item">
                <span>الأب</span>
                <strong id="previewFather">—</strong>
            </div>

            <div class="preview-item">
                <span>الأم</span>
                <strong id="previewMother">—</strong>
            </div>

            <div class="preview-item">
                <span>تاريخ الملكية الحالي</span>
                <strong id="previewOwnershipDate">—</strong>
            </div>

            <div class="preview-item">
                <span>المحافظة الحالية</span>
                <strong id="previewGovernorate">—</strong>
            </div>

        </div>

    </div>


    <div class="field">

        <label>
            المالك الجديد
            <b>*</b>
        </label>

        <select
            name="new_owner_id"
            id="new_owner_id"
            required
        >

            <option value="">
                اختر المالك الجديد
            </option>

            <?php foreach ($owners as $owner): ?>

                <option
                    value="<?= (int)$owner['id'] ?>"
                >
                    <?= e($owner['arabic_name']) ?>
                    <?php if (!empty($owner['english_name'])): ?>
                        - <?= e($owner['english_name']) ?>
                    <?php endif; ?>
                </option>

            <?php endforeach; ?>

        </select>

    </div>

    <div class="field">
        <label>
            المربط / الإسطبل الجديد
            <b>*</b>
        </label>
        <select name="new_stable_id" id="new_stable_id" required disabled>
            <option value="">اختر المالك الجديد أولاً</option>
        </select>
        <small class="reg-inline-1" id="newStableHelp">
            تظهر إسطبلات المالك الجديد هنا.
        </small>
    </div>


    <div class="field">

        <label>
            تاريخ نقل الملكية
            <b>*</b>
        </label>

        <input
            type="date"
            name="ownership_date"
            id="ownership_date"
            required
        >

    </div>

    <div class="field">
        <label>
            المحافظة الجديدة للخيل
            <b>*</b>
        </label>
        <select
            name="new_governorate_id"
            id="new_governorate_id"
            required
        >
            <option value="">اختر المحافظة الجديدة</option>
            <?php foreach ($governorates as $governorate): ?>
                <option value="<?= (int)$governorate['id'] ?>">
                    <?= e($governorate['name_ar']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="field full">
        <label>ملاحظات نقل الملكية</label>
        <textarea
            name="notes"
            id="transfer_notes"
            maxlength="2000"
            placeholder="أدخل أي ملاحظات متعلقة بنقل الملكية..."
        ></textarea>
    </div>


    <div class="field full">

        <label>
            صورة الإجراء
            <b>*</b>
        </label>

        <label
            class="upload-box"
            for="procedure_image"
        >

            <input
                type="file"
                id="procedure_image"
                name="procedure_image"
                accept=".jpg,.jpeg,.png,.webp"
                required
            >

            <div class="upload-content">

                <strong>
                    اختيار صورة إجراء نقل الملكية
                </strong>
            </div>

        </label>

        <div
            class="image-preview"
            id="procedurePreview"
        ></div>

    </div>

</div>


<div class="form-actions">

    <button
        type="submit"
        class="save-btn"
        id="saveOwnershipBtn"
    >
        حفظ نقل الملكية
    </button>

</div>

</form>

</div>

</section>


<section class="card">

<div class="card-head">

    <h2>
        آخر عمليات نقل الملكية
    </h2>

    <p>
        عرض
        <?= $historyFromRow ?>
        -
        <?= $historyToRow ?>
        من أصل
        <?= $historyCount ?>
        عملية.
    </p>

</div>


<?php if (!$history): ?>

<div class="card-body">
    لا يوجد سجل ملكية حتى الآن.
</div>

<?php else: ?>

<div class="table-wrapper">

<table class="history-table">

<thead>
<tr>
    <th>الخيل</th>
    <th>رقم العينة</th>
    <th>رقم الوشم</th>
    <th>المالك</th>
    <th>تاريخ الملكية</th>
    <th>المحافظة</th>
    <th>ملاحظات</th>
    <th>صورة الإجراء</th>
    <th>تم بواسطة</th>
</tr>
</thead>

<tbody>

<?php foreach ($history as $row): ?>

<tr>

    <td>
        <strong>
            <?= e($row['horse_name']) ?>
        </strong>
        <br>
        <?= e($row['horse_name_en']) ?>
    </td>

    <td>
        <?= e($row['sample_number_snapshot']) ?: '—' ?>
    </td>

    <td>
        <?= e($row['tattoo_number_snapshot']) ?: '—' ?>
    </td>

    <td>
        <strong>
            <?= e($row['owner_name']) ?>
        </strong>
        <br>
        <?= e($row['owner_name_en']) ?>
    </td>

    <td>
        <?= e($row['ownership_date']) ?>
    </td>

    <td>
        <?= e($row['governorate_name']) ?: '—' ?>
    </td>

    <td>
        <?= e($row['notes']) ?: '—' ?>
    </td>

    <td>

        <?php if (!empty($row['procedure_image'])): ?>

            <div class="procedure-thumb">

                <img
                    src="<?= e(BASE_URL . '/document?path=' . rawurlencode($row['procedure_image'])) ?>"
                    alt=""
                    class="procedure-image"
                    data-full="<?= e(BASE_URL . '/document?path=' . rawurlencode($row['procedure_image'])) ?>"
                >

            </div>

        <?php else: ?>

            —

        <?php endif; ?>

    </td>

    <td>
        <?= e($row['created_by_name']) ?: '—' ?>
    </td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>


<div class="pagination-wrap">

    <div class="pagination-info">
        الصفحة
        <?= $historyPage ?>
        من
        <?= $historyTotalPages ?>
    </div>


    <nav class="pagination">

        <a
            href="<?= $historyPage > 1 ? e(historyPageUrl($historyPage - 1)) : '#' ?>"
            class="page-link <?= $historyPage <= 1 ? 'disabled' : '' ?>"
        >
            السابق
        </a>


        <?php
        $startPage =
            max(
                1,
                $historyPage - 2
            );

        $endPage =
            min(
                $historyTotalPages,
                $historyPage + 2
            );
        ?>


        <?php if ($startPage > 1): ?>

            <a
                href="<?= e(historyPageUrl(1)) ?>"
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
                href="<?= e(historyPageUrl($i)) ?>"
                class="page-link <?= $i === $historyPage ? 'active' : '' ?>"
            >
                <?= $i ?>
            </a>

        <?php endfor; ?>


        <?php if ($endPage < $historyTotalPages): ?>

            <?php if ($endPage < $historyTotalPages - 1): ?>

                <span class="page-link disabled">
                    ...
                </span>

            <?php endif; ?>

            <a
                href="<?= e(historyPageUrl($historyTotalPages)) ?>"
                class="page-link"
            >
                <?= $historyTotalPages ?>
            </a>

        <?php endif; ?>


        <a
            href="<?= $historyPage < $historyTotalPages ? e(historyPageUrl($historyPage + 1)) : '#' ?>"
            class="page-link <?= $historyPage >= $historyTotalPages ? 'disabled' : '' ?>"
        >
            التالي
        </a>

    </nav>

</div>


<?php endif; ?>

</section>

</main>

</div>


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
<script src="<?=e(BASE_URL)?>/registration/js/ownership_transfer.js?v=3"></script>

</body>
</html>
