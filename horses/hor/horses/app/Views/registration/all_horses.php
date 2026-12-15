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

<title>جميع الخيول</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/all_horses.css">

<link rel="stylesheet" href="<?= BASE_URL ?>/includes/components/horse-search/search.css">
</head>

<body>

<?php require $sidebarFile; ?>
<div class="registration-content" id="registration-content" data-base-url="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>">
<div class="app-layout">

<main class="horses-page">

<header class="page-header">

    <div>
        <h1>جميع الخيول</h1>
    </div>

    <div class="header-actions">

        <a
            href="<?= e($exportUrl) ?>"
            class="action-btn excel"
        >
            تصدير Excel
        </a>

    </div>

</header>

<?php if ($flashMessage): ?>
<div class="flash-message <?= e($flashType) ?>">
    <?= e($flashMessage) ?>
</div>
<?php endif; ?>


<section class="statistics">

    <article class="stat-card">
        <span>إجمالي الخيول</span>
        <strong><?= $totalHorses ?></strong>
    </article>

    <article class="stat-card">
        <span>الذكور</span>
        <strong><?= $totalMales ?></strong>
    </article>

    <article class="stat-card">
        <span>الإناث</span>
        <strong><?= $totalFemales ?></strong>
    </article>

    <article class="stat-card">
        <span>نتائج الفلترة</span>
        <strong><?= $filteredCount ?></strong>
    </article>

    <article class="stat-card">
        <span>الخيول النافقة</span>
        <strong><?= $totalDeceased ?></strong>
    </article>

</section>


<section class="filters-card">

<h2>البحث والفلترة</h2>

<form
    method="GET"
    class="filters-grid"
    id="filtersForm"
>

<?php require (dirname(__DIR__,3) . '/registration') . '/../includes/components/horse-search/view.php'; ?>

<div class="filter-actions">

    <button
        type="submit"
        class="filter-btn"
    >
        تطبيق الفلترة
    </button>

    <a
        href="<?= BASE_URL ?>/registration/all_horses"
        class="reset-btn"
    >
        مسح
    </a>

</div>

</form>

</section>


<section class="table-card">

<div class="table-head">

    <h2>سجل الخيول</h2>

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


<?php if (!$horses): ?>

<div class="empty">
    لا توجد نتائج مطابقة للفلاتر الحالية.
</div>

<?php else: ?>

<div class="table-wrapper">

<table class="horses-table">

<thead>
<tr>
    <th>الاسم العربي</th>
    <th>الاسم بالإنكليزي</th>
    <th>رقم العينة</th>
    <th>رقم الوشم</th>
    <th>التصنيف</th>
    <th>المولد</th>
    <th>الرسن</th>
    <!--<th>حالة الخيل</th>-->
    <th>العرض / تعديل </th>
</tr>
</thead>

<tbody>

<?php foreach ($horses as $horse): ?>

<tr>

    <td>
        <strong><?= e($horse['arabic_name']) ?></strong>
    </td>

    <td>
        <?= e($horse['english_name']) ?: '—' ?>
    </td>

    <td>
        <?= e($horse['sample_number']) ?: '—' ?>
    </td>

    <td>
        <?= e($horse['tattoo_number']) ?: '—' ?>
    </td>

    <td>
        <?= e(originTypeText($horse['origin_type'])) ?>
    </td>

    <td>
        <?= e($horse['breeder_name']) ?: '—' ?>
    </td>

    <td>
        <?= e($horse['halter_name']) ?: '—' ?>
    </td>

    <td>
        <button
            type="button"
            class="view-btn"
            data-horse='<?= e(json_encode([
                "id" => $horse["id"],
                "arabic_name" => $horse["arabic_name"],
                "english_name" => $horse["english_name"],
                "sample_number" => $horse["sample_number"],
                "parcel_number" => $horse["parcel_number"],
                "gender" => $horse["gender"],
                "birth_date" => $horse["birth_date"],
                "color" => $horse["color"],
                "horse_type" => $horse["horse_type"],
                "origin_type" => originTypeText($horse["origin_type"]),
                "origin_type_raw" => $horse["origin_type"],
                "governorate_id" => $horse["governorate_id"],
                "governorate_name" => $horse["governorate_name"],
                "owner_id" => $horse["owner_id"],
                "owner_name" => $horse["owner_name"],
                "owner_name_en" => $horse["owner_name_en"],
                "breeder_id" => $horse["breeder_id"],
                "breeder_name" => $horse["breeder_name"],
                "breeder_name_en" => $horse["breeder_name_en"],
                "halter_id" => $horse["halter_id"],
                "halter_name" => $horse["halter_name"],
                "halter_name_en" => $horse["halter_name_en"],
                "tattoo_number" => $horse["tattoo_number"],
                "ueln" => $horse["ueln"],
                "tattoo_status" => tattooText($horse["tattoo_status"]),
                "tattoo_status_raw" => $horse["tattoo_status"],
                "is_deceased" => (int)$horse["is_deceased"],
                "lab_number" => $horse["lab_number"],
                "laboratory_result" => resultText($horse["laboratory_result"]),
                "father_horse_id" => $horse["father_horse_id"],
                "father_name" => $horse["father_name"],
                "father_name_en" => $horse["father_name_en"],
                "father_sample_number" => $horse["father_sample_number"],
                "mother_horse_id" => $horse["mother_horse_id"],
                "mother_name" => $horse["mother_name"],
                "mother_name_en" => $horse["mother_name_en"],
                "mother_sample_number" => $horse["mother_sample_number"],
                "notes" => $horse["notes"],
                "main_image" => $horse["main_image"]
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>'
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
            href="<?= $page > 1 ? e(horsePageUrl($page - 1)) : '#' ?>"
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
                href="<?= e(horsePageUrl(1)) ?>"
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
                href="<?= e(horsePageUrl($i)) ?>"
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
                href="<?= e(horsePageUrl($totalPages)) ?>"
                class="page-link"
            >
                <?= $totalPages ?>
            </a>

        <?php endif; ?>

        <a
            href="<?= $page < $totalPages ? e(horsePageUrl($page + 1)) : '#' ?>"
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


<div
    class="details-modal"
    id="horseDetailsModal"
>

<div class="details-modal-box">

<div class="details-modal-header">

    <h3>
        تفاصيل الخيل
    </h3>

    <button
        type="button"
        class="details-close"
        id="closeHorseDetails"
    >
        ×
    </button>

</div>

<div class="details-modal-body">

    <div class="modal-horse-top">

        <div class="modal-horse-image">
            <img
                id="modalHorseImage"
                src=""
                alt=""
            >
        </div>

        <div class="modal-horse-title">

            <strong id="modalArabicName">
                —
            </strong>

            <span id="modalEnglishName">
                —
            </span>

        </div>

    </div>


    <div class="details-grid">

        <div class="detail-item">
            <span>رقم العينة</span>
            <strong id="modalSampleNumber">—</strong>
        </div>

        <div class="detail-item">
            <span>رقم الطرد</span>
            <strong id="modalParcelNumber">—</strong>
        </div>

        <div class="detail-item">
            <span>الجنس</span>
            <strong id="modalGender">—</strong>
        </div>

        <div class="detail-item">
            <span>تاريخ الميلاد</span>
            <strong id="modalBirthDate">—</strong>
        </div>

        <div class="detail-item">
            <span>اللون</span>
            <strong id="modalColor">—</strong>
        </div>

        <div class="detail-item">
            <span>النوع</span>
            <strong id="modalHorseType">—</strong>
        </div>

        <div class="detail-item">
            <span>التصنيف</span>
            <strong id="modalOriginType">—</strong>
        </div>

        <div class="detail-item">
            <span>المحافظة</span>
            <strong id="modalGovernorate">—</strong>
        </div>

        <div class="detail-item">
            <span>المالك</span>
            <strong id="modalOwner">—</strong>
        </div>

        <div class="detail-item">
            <span>المولد</span>
            <strong id="modalBreeder">—</strong>
        </div>

        <div class="detail-item">
            <span>الرسن</span>
            <strong id="modalHalter">—</strong>
        </div>

        <div class="detail-item">
            <span>رقم الوشم</span>
            <strong id="modalTattooNumber">—</strong>
        </div>

        <div class="detail-item">
            <span>UELN</span>
            <strong id="modalUeln">—</strong>
        </div>

        <div class="detail-item">
            <span>حالة الوشم</span>
            <strong id="modalTattooStatus">—</strong>
        </div>

        <div class="detail-item">
            <span>رقم المختبر</span>
            <strong id="modalLabNumber">—</strong>
        </div>

        <div class="detail-item">
            <span>نتيجة المختبر</span>
            <strong id="modalLabResult">—</strong>
        </div>

        <div class="detail-item">
            <span>حالة الخيل</span>
            <strong id="modalDeceased">—</strong>
        </div>

        <div class="detail-item">
            <span>اسم الأب</span>
            <strong id="modalFather">—</strong>
        </div>

        <div class="detail-item">
            <span>رقم عينة الأب</span>
            <strong id="modalFatherSample">—</strong>
        </div>

        <div class="detail-item">
            <span>اسم الأم</span>
            <strong id="modalMother">—</strong>
        </div>

        <div class="detail-item">
            <span>رقم عينة الأم</span>
            <strong id="modalMotherSample">—</strong>
        </div>

        <div class="detail-item wide">
            <span>الملاحظات</span>
            <strong id="modalNotes">—</strong>
        </div>

    </div>

    <div class="details-actions">
        <button
            type="button"
            class="view-btn"
            id="editHorseFromDetails"
        >
            تعديل بيانات الخيل
        </button>
    </div>

</div>

</div>

</div>


<!-- EDIT HORSE MODAL -->
<div class="edit-modal" id="editHorseModal">

<div class="edit-modal-box">

<div class="edit-modal-header">
    <h3>تعديل جميع بيانات الخيل</h3>

    <button
        type="button"
        class="details-close"
        id="closeEditHorse"
    >
        ×
    </button>
</div>

<div class="edit-modal-body">

<form method="POST" id="editHorseForm">

<input
    type="hidden"
    name="csrf_token"
    value="<?= e($_SESSION['csrf_token']) ?>"
>

<input type="hidden" name="action" value="update_horse">
<input type="hidden" name="horse_id" id="editHorseId">

<div class="edit-grid">

<div class="edit-field">
    <label>رقم العينة</label>
    <input class="reg-inline-1"
        type="text"
        id="editSampleNumber"
        readonly
       
    >
</div>

<div class="edit-field">
    <label>رقم الطرد *</label>
    <input type="text" name="parcel_number" id="editParcelNumber" required>
</div>

<div class="edit-field">
    <label>رقم الوشم</label>
    <input type="text" name="tattoo_number" id="editTattooNumber">
</div>

<div class="edit-field">
    <label>الاسم العربي *</label>
    <input type="text" name="arabic_name" id="editArabicName" required>
</div>

<div class="edit-field">
    <label>الاسم الإنكليزي *</label>
    <input type="text" name="english_name" id="editEnglishName" maxlength="17" dir="ltr" required>
</div>

<div class="edit-field">
    <label>الجنس *</label>
    <select name="gender" id="editGender" required>
        <option value="M">ذكر</option>
        <option value="F">أنثى</option>
    </select>
</div>

<div class="edit-field">
    <label>تاريخ الميلاد *</label>
    <input type="date" name="birth_date" id="editBirthDate" required>
</div>

<div class="edit-field">
    <label>اللون *</label>
    <input type="text" name="color" id="editColor" required>
</div>

<div class="edit-field">
    <label>المحافظة *</label>
    <select name="governorate_id" id="editGovernorateId" required>
        <option value="">اختر المحافظة</option>
        <?php foreach ($governorates as $row): ?>
            <option value="<?= (int)$row['id'] ?>">
                <?= e($row['name_ar']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="edit-field">
    <label>المالك</label>
    <select name="current_owner_id" id="editOwnerId">
        <option value="">بدون مالك</option>
        <?php foreach ($owners as $row): ?>
            <option value="<?= (int)$row['id'] ?>">
                <?= e($row['arabic_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="edit-field">
    <label>المولد</label>
    <select name="breeder_id" id="editBreederId">
        <option value="">بدون مولد</option>
        <?php foreach ($breeders as $row): ?>
            <option value="<?= (int)$row['id'] ?>">
                <?= e($row['arabic_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="edit-field">
    <label>الرسن</label>
    <select name="halter_id" id="editHalterId">
        <option value="">بدون رسن</option>
        <?php foreach ($halters as $row): ?>
            <option value="<?= (int)$row['id'] ?>">
                <?= e($row['arabic_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="edit-field">
    <label>النوع *</label>
    <select name="horse_type" id="editHorseType" required>
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
    </select>
</div>

<div class="edit-field">
    <label>التصنيف *</label>
    <select name="origin_type" id="editOriginType" required>
        <option value="ARABIC">عربي</option>
        <option value="ARABIC_NATIONAL">عربي وطني</option>
        <option value="ARABIC_WAHO">عربي WAHO</option>
        <option value="FOREIGN">أجنبي</option>
    </select>
</div>

<div class="edit-field">
    <label>UELN</label>
    <input type="text" name="ueln" id="editUeln">
</div>

<div class="edit-field">
    <label>حالة الوشم *</label>
    <select name="tattoo_status" id="editTattooStatus" required>
        <option value="NOT_TATTOOED">لم يتم الوشم</option>
        <option value="PENDING_TATTOO">قيد الوشم</option>
        <option value="TATTOOED">تم الوشم</option>
    </select>
</div>

<div class="edit-field">
    <label>الأب</label>

    <div class="parent-search">
        <input
            type="text"
            id="editFatherSearch"
            placeholder="ابحث باسم الأب أو رقم الوشم..."
            autocomplete="off"
        >

        <input
            type="hidden"
            name="father_horse_id"
            id="editFatherId"
        >

        <div
            class="parent-results"
            id="editFatherResults"
        ></div>
    </div>
</div>

<div class="edit-field">
    <label>رقم عينة الأب</label>
    <input
        type="text"
        name="father_sample_number"
        id="editFatherSample"
    >
</div>

<div class="edit-field">
    <label>الأم</label>

    <div class="parent-search">
        <input
            type="text"
            id="editMotherSearch"
            placeholder="ابحث باسم الأم أو رقم الوشم..."
            autocomplete="off"
        >

        <input
            type="hidden"
            name="mother_horse_id"
            id="editMotherId"
        >

        <div
            class="parent-results"
            id="editMotherResults"
        ></div>
    </div>
</div>

<div class="edit-field">
    <label>رقم عينة الأم</label>
    <input
        type="text"
        name="mother_sample_number"
        id="editMotherSample"
    >
</div>

<div class="edit-field">
    <label>حالة الخيل</label>

    <label class="deceased-check">
        <input
            type="checkbox"
            name="is_deceased"
            id="editIsDeceased"
            value="1"
        >
        <span>الخيل نافقة / متوفية</span>
    </label>
</div>

<div class="edit-field wide">
    <label>الملاحظات</label>
    <textarea name="notes" id="editNotes"></textarea>
</div>

</div>

<div class="edit-actions">
    <button
        type="button"
        class="edit-cancel"
        id="cancelEditHorse"
    >
        إلغاء
    </button>

    <button
        type="submit"
        class="edit-save"
    >
        حفظ التعديلات
    </button>
</div>

</form>

</div>

</div>

</div>


</div>
<script src="js/all_horses.js"></script>

</body>

</html>
