<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ذاتية الخيل | نظام إدارة الخيول</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= BASE_URL ?>/horses/css/profile.css">
</head>

<body>

<div class="app-layout">

<?php require $sidebarFile; ?>

<main class="profile-page">

<header class="page-header">
    <div>
        <h1>ذاتية الخيل</h1>
        <!--<p>ابحث برقم العينة أو رقم الوشم أو UELN لعرض الملف الكامل للخيل من جميع السجلات المرتبطة.</p>-->
    </div>
</header>

<section class="search-card">
    <form method="GET" class="search-form">
        <input
            type="text"
            name="q"
            value="<?= e($query) ?>"
            placeholder="أدخل رقم العينة  -"
            required
            autofocus
        >
        <button type="submit">فتح الذاتية</button>
    </form>
</section>

<?php if ($query === ''): ?>

<div class="empty">
    <strong>ابدأ بالبحث عن الخيل</strong>
    أدخل رقم العينة في الأعلى لفتح الذاتية.
</div>

<?php elseif (!$horse): ?>

<div class="empty">
    <strong>الخيل غير موجود</strong>
    لم يتم العثور على خيل مرتبط بالقيمة: <?= e($query) ?>
</div>

<?php else: ?>

<?php
    $primaryImage = null;

    foreach ($images as $imageRow) {
        if ((int)($imageRow['status'] ?? -1) === 0) {
            $primaryImage = $imageRow['image_url'] ?? null;
            break;
        }
    }

    /* للتوافق مع الصور القديمة إن لم يوجد status=0 */
    if (!$primaryImage && !empty($images[0]['image_url'])) {
        $primaryImage = $images[0]['image_url'];
    }
    $canTattoo =
        $horse['laboratory_result'] === 'BOTH_PARENTS_MATCH'
        || $horse['tattoo_status'] === 'TATTOOED';
?>

<?php if ($isRegistrationEditor): ?>

<div class="registration-edit-row">

    <button
        type="button"
        class="edit-profile-btn"
        id="openEditProfileModal"
    >
        تعديل الذاتية
    </button>

</div>

<?php endif; ?>


<!-- HERO -->
<section class="profile-hero">

    <div class="main-photo">
        <?php if ($primaryImage): ?>
            <img
                src="<?= e(horseImageUrl($primaryImage)) ?>"
                alt="<?= e($horse['arabic_name']) ?>"
                class="open-image"
                data-full="<?= e(horseImageUrl($primaryImage)) ?>"
            >
        <?php else: ?>
            <div class="no-photo">لا توجد صورة للخيل</div>
        <?php endif; ?>
    </div>

    <div class="profile-main">

        <div>

            <div class="profile-top">

                <div class="profile-name">
                    <h2><?= e($horse['arabic_name']) ?></h2>
                    <p><?= e($horse['english_name']) ?></p>
                </div>

                <div class="badges">
                    <span class="badge <?= resultClass($horse['laboratory_result']) ?>">
                        <?= resultText($horse['laboratory_result']) ?>
                    </span>

                    <span class="badge neutral">
                        <?= tattooText($horse['tattoo_status']) ?>
                    </span>

                    <span class="badge neutral">
                        النوع <?= e($horse['horse_type']) ?>
                    </span>


                    <span class="badge neutral">
                        التصنيف <?= e(originTypeText($horse['origin_type'] ?? null)) ?>
                    </span>
                </div>

            </div>

            <div class="hero-grid">

                <div class="hero-item">
                    <span>رقم العينة</span>
                    <strong><?= e($horse['sample_number']) ?: '—' ?></strong>
                </div>

                <div class="hero-item">
                    <span>رقم الطرد</span>
                    <strong><?= e($horse['parcel_number']) ?></strong>
                </div>


                <div class="hero-item">
                    <span>تصنيف الخيل</span>
                    <strong><?= e(originTypeText($horse['origin_type'] ?? null)) ?></strong>
                </div>

                <div class="hero-item">
                    <span>رقم الوشم</span>
                    <strong id="heroTattoo"><?= e($horse['tattoo_number']) ?: '—' ?></strong>
                </div>

                <div class="hero-item">
                    <span>UELN</span>
                    <strong id="heroUeln"><?= e($horse['ueln']) ?: '—' ?></strong>
                </div>

                <div class="hero-item">
                    <span>الجنس</span>
                    <strong><?= $horse['gender'] === 'M' ? 'ذكر M' : 'أنثى F' ?></strong>
                </div>

                <div class="hero-item">
                    <span>تاريخ الميلاد</span>
                    <strong><?= e($horse['birth_date']) ?></strong>
                </div>

                <div class="hero-item">
                    <span>اللون</span>
                    <strong><?= e($horse['color']) ?></strong>
                </div>

                <div class="hero-item">
                    <span>المحافظة</span>
                    <strong><?= e($horse['governorate_name']) ?: '—' ?></strong>
                </div>

            </div>

        </div>

    </div>

</section>


<div class="profile-grid">

<!-- BASIC / OWNER -->
<section class="card">

<div class="card-head">
    <h3>المعلومات الأساسية والملكية</h3>
</div>

<div class="card-body">

<div class="info-grid">

    <div class="info-item">
        <span>المالك الحالي</span>
        <strong><?= e($horse['owner_name_ar']) ?: '—' ?></strong>
    </div>

    <div class="info-item">
        <span>Owner</span>
        <strong><?= e($horse['owner_name_en']) ?: '—' ?></strong>
    </div>

    <div class="info-item">
        <span>هاتف المالك</span>
        <strong><?= e($horse['owner_phone']) ?: '—' ?></strong>
    </div>

    <div class="info-item">
        <span>الرسن</span>
        <strong><?= e($horse['halter_name_ar']) ?: '—' ?></strong>
    </div>

    <div class="info-item">
        <span>Strain</span>
        <strong><?= e($horse['halter_name_en']) ?: '—' ?></strong>
    </div>

    <div class="info-item">
        <span>المولد</span>
        <strong><?= e($horse['breeder_name_ar']) ?: '—' ?></strong>
    </div>

    <div class="info-item">
        <span>Breeder</span>
        <strong><?= e($horse['breeder_name_en']) ?: '—' ?></strong>
    </div>

    <div class="info-item">
        <span>رقم المختبر الحالي</span>
        <strong><?= e($horse['lab_number']) ?: '—' ?></strong>
    </div>

</div>

</div>
</section>


<!-- TATTOO -->
<section class="card">

<div class="card-head">
    <h3>الوشم والرقم الموحد</h3>
    <small>UELN يتم توليده تلقائياً</small>
</div>

<div class="card-body">

<div class="tattoo-box">

    <div class="info-grid">

        <div class="info-item">
            <span>رقم الوشم</span>
            <strong id="tattooValue"><?= e($horse['tattoo_number']) ?: 'غير مدخل' ?></strong>
        </div>

        <div class="info-item">
            <span>حالة الوشم</span>
            <strong id="tattooStatusValue"><?= tattooText($horse['tattoo_status']) ?></strong>
        </div>

    </div>

    <div class="ueln">
        <span>UELN</span>
        <strong id="uelnValue"><?= e($horse['ueln']) ?: 'سيتم توليده عند إدخال الوشم' ?></strong>
    </div>

    <?php if ($isRegistrationEditor): ?>

    <div class="tattoo-actions">

        <button
            type="button"
            class="primary-btn"
            id="openTattooModal"
            <?= !$canTattoo ? 'disabled' : '' ?>
        >
            <?= $horse['tattoo_number'] ? 'تعديل رقم الوشم' : 'إدخال رقم الوشم' ?>
        </button>

    </div>

    <?php if (!$canTattoo): ?>
        <div class="tattoo-unavailable-note">
            لا يمكن إدخال الوشم قبل أن تكون نتيجة المختبر مطابقة للطرفين.
        </div>
    <?php endif; ?>

    <?php endif; ?>

</div>

</div>
</section>

</div>


<!-- PARENTS -->
<section class="card section-space">

<div class="card-head">
    <h3>بيانات النسب</h3>
</div>

<div class="card-body">

<div class="parents">

    <div class="parent-card">
        <h4>الأب</h4>

        <dl>
            <div>
                <dt>الاسم العربي</dt>
                <dd><?= e($horse['father_name_ar']) ?: '—' ?></dd>
            </div>

            <div>
                <dt>الاسم الإنكليزي</dt>
                <dd><?= e($horse['father_name_en']) ?: '—' ?></dd>
            </div>

            <div>
                <dt>رقم العينة</dt>
                <dd><?= e($horse['father_sample_number']) ?: '—' ?></dd>
            </div>

            <div>
                <dt>رقم الوشم</dt>
                <dd><?= e($horse['father_tattoo']) ?: '—' ?></dd>
            </div>

            <div>
                <dt>تاريخ الميلاد</dt>
                <dd><?= e($horse['father_birth_date']) ?: '—' ?></dd>
            </div>
        </dl>
    </div>


    <div class="parent-card">
        <h4>الأم</h4>

        <dl>
            <div>
                <dt>الاسم العربي</dt>
                <dd><?= e($horse['mother_name_ar']) ?: '—' ?></dd>
            </div>

            <div>
                <dt>الاسم الإنكليزي</dt>
                <dd><?= e($horse['mother_name_en']) ?: '—' ?></dd>
            </div>

            <div>
                <dt>رقم العينة</dt>
                <dd><?= e($horse['mother_sample_number']) ?: '—' ?></dd>
            </div>

            <div>
                <dt>رقم الوشم</dt>
                <dd><?= e($horse['mother_tattoo']) ?: '—' ?></dd>
            </div>

            <div>
                <dt>تاريخ الميلاد</dt>
                <dd><?= e($horse['mother_birth_date']) ?: '—' ?></dd>
            </div>
        </dl>
    </div>

</div>

</div>
</section>


<!-- PHOTOS -->
<section class="card section-space">

<div class="card-head">
    <h3>صور الخيل</h3>
    <small><?= count($images) ?> صورة</small>
</div>

<div class="card-body">

<?php if (!$images): ?>

<div class="profile-empty-note">لا توجد صور مرتبطة بهذا الخيل.</div>

<?php else: ?>

<div class="gallery">

<?php foreach ($images as $image): ?>

<div
    class="gallery-item open-image"
    data-full="<?= e(horseImageUrl($image['image_url'] ?? '')) ?>"
>
    <img
        src="<?= e(horseImageUrl($image['image_url'] ?? '')) ?>"
        alt=""
    >
</div>

<?php endforeach; ?>

</div>

<?php endif; ?>

</div>
</section>


<!-- NOTES -->
<section class="card section-space">

<div class="card-head">
    <h3>ملاحظات الخيل</h3>
    <small>تظهر في البحث والفلترة لاحقاً</small>
</div>

<div class="card-body">

<form id="notesForm" class="notes-area">

<input type="hidden" name="action" value="update_notes">
<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
<input type="hidden" name="horse_id" value="<?= (int)$horse['id'] ?>">

<textarea
    name="notes"
    maxlength="5000"
    placeholder="ملاحظات حول الخيل..."
><?= e($horse['notes']) ?></textarea>

<div class="notes-actions">
    <button type="submit" class="primary-btn" id="saveNotesBtn">حفظ الملاحظات</button>
</div>

</form>

</div>
</section>


<!-- =========================================================
     DETAILS TABS
     الأقسام التالية تظهر بزر واحد في كل مرة
========================================================= -->

<nav class="details-tabs" id="detailsTabs" aria-label="تفاصيل ذاتية الخيل">

    <button
        type="button"
        class="details-tab active"
        data-target="samplesPanel"
        aria-controls="samplesPanel"
        aria-selected="true"
    >
        سجل العينات
        <span class="tab-count"><?= count($samples) ?></span>
    </button>

    <button
        type="button"
        class="details-tab"
        data-target="replacementsPanel"
        aria-controls="replacementsPanel"
        aria-selected="false"
    >
        تغيير عينات الأب والأم
        <span class="tab-count"><?= count($replacementHistory) ?></span>
    </button>

    <button
        type="button"
        class="details-tab"
        data-target="ownershipPanel"
        aria-controls="ownershipPanel"
        aria-selected="false"
    >
        تاريخ الملكية
        <span class="tab-count"><?= count($ownershipHistory) ?></span>
    </button>

    <button
        type="button"
        class="details-tab"
        data-target="importExportPanel"
        aria-controls="importExportPanel"
        aria-selected="false"
    >
        الاستيراد والتصدير
        <span class="tab-count"><?= count($importExportHistory) ?></span>
    </button>

    <button
        type="button"
        class="details-tab"
        data-target="eventsPanel"
        aria-controls="eventsPanel"
        aria-selected="false"
    >
        المهرجانات والفعاليات
        <span class="tab-count"><?= count($eventHistory) ?></span>
    </button>

    <button
        type="button"
        class="details-tab"
        data-target="auditPanel"
        aria-controls="auditPanel"
        aria-selected="false"
    >
        آخر التعديلات
        <span class="tab-count"><?= count($auditHistory) ?></span>
    </button>

</nav>


<!-- SAMPLE HISTORY -->
<section class="card section-space details-panel active" id="samplesPanel">

<div class="card-head">
    <h3>سجل عينات الخيل</h3>
    <small><?= count($samples) ?> عينة</small>
</div>

<div class="table-wrap">

<table class="data-table">

<thead>
<tr>
    <th>#</th>
    <th>رقم العينة</th>
    <th>رقم المختبر</th>
    <th>نتيجة المختبر</th>
    <th>الملاحظات</th>
    <th>آخر تحديث</th>
</tr>
</thead>

<tbody>

<?php foreach ($samples as $sample): ?>

<tr>
    <td><?= (int)$sample['id'] ?></td>
    <td><?= e($sample['sample_number']) ?></td>
    <td><?= e($sample['lab_number']) ?: '—' ?></td>
    <td>
        <span class="badge <?= resultClass($sample['laboratory_result']) ?>">
            <?= resultText($sample['laboratory_result']) ?>
        </span>
    </td>
    <td><?= e($sample['notes']) ?: '—' ?></td>
    <td><?= e($sample['updated_at']) ?></td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>
</section>


<!-- REPLACEMENT HISTORY -->
<section class="card section-space details-panel" id="replacementsPanel">

<div class="card-head">
    <h3>سجل تغيير عينات الأب والأم</h3>
    <small>العينة القديمة والجديدة</small>
</div>

<div class="table-wrap">

<table class="data-table">

<thead>
<tr>
    <th>#</th>
    <th>الطرف</th>
    <th>الأب/الأم السابق</th>
    <th>العينة السابقة</th>
    <th>الأب/الأم الجديد</th>
    <th>العينة الجديدة</th>
    <th>الحالة</th>
    <th>التاريخ</th>
</tr>
</thead>

<tbody>

<?php if (!$replacementHistory): ?>

<tr>
    <td colspan="8" class="profile-empty-cell">لا توجد تغييرات مسجلة.</td>
</tr>

<?php else: ?>

<?php foreach ($replacementHistory as $row): ?>

<tr>
    <td><?= (int)$row['id'] ?></td>
    <td><?= $row['parent_type'] === 'FATHER' ? 'الأب' : 'الأم' ?></td>
    <td><?= e($row['old_parent_name']) ?: '—' ?></td>
    <td><?= e($row['old_sample_number']) ?: '—' ?></td>
    <td><?= e($row['new_parent_name']) ?: '—' ?></td>
    <td><?= e($row['new_sample_number']) ?></td>
    <td><?= e($row['status']) ?></td>
    <td><?= e($row['created_at']) ?></td>
</tr>

<?php endforeach; ?>

<?php endif; ?>

</tbody>

</table>

</div>
</section>


<!-- OWNERSHIP -->
<section class="card section-space details-panel" id="ownershipPanel">

<div class="card-head">
    <h3>تاريخ الملكية</h3>
    <small>جميع المالكين السابقين والحالي</small>
</div>

<div class="table-wrap">

<table class="data-table">

<thead>
<tr>
    <th>#</th>
    <th>المالك</th>
    <th>Owner</th>
    <th>العينة وقت الملكية</th>
    <th>تاريخ الملكية</th>
    <th>المستخدم</th>
</tr>
</thead>

<tbody>

<?php if (!$ownershipHistory): ?>

<tr>
    <td colspan="6" class="profile-empty-cell">لا يوجد تاريخ ملكية مسجل.</td>
</tr>

<?php else: ?>

<?php foreach ($ownershipHistory as $row): ?>

<tr>
    <td><?= (int)$row['id'] ?></td>
    <td><?= e($row['owner_name_ar']) ?></td>
    <td><?= e($row['owner_name_en']) ?: '—' ?></td>
    <td><?= e($row['sample_number_snapshot']) ?: '—' ?></td>
    <td><?= e($row['ownership_date']) ?></td>
    <td><?= e($row['created_by_name']) ?: '—' ?></td>
</tr>

<?php endforeach; ?>

<?php endif; ?>

</tbody>

</table>

</div>
</section>


<!-- IMPORT / EXPORT HISTORY -->
<section
    class="card section-space details-panel"
    id="importExportPanel"
>

<div class="card-head">

    <h3>
        سجل عمليات الاستيراد والتصدير
    </h3>

    <small>
        <?= count($importExportHistory) ?>
        عملية مرتبطة بهذا الخيل
    </small>

</div>


<div class="table-wrap">

<table class="data-table">

<thead>

<tr>

    <th>
        #
    </th>

    <th>
        نوع العملية
    </th>

    <th>
        المستورد / المصدر
    </th>

    <th>
        الطرف الخارجي
    </th>

    <th>
        البلد
    </th>

    <th>
        تاريخ العملية
    </th>

    <th>
        الملاحظات
    </th>

    <th>
        بواسطة
    </th>

</tr>

</thead>


<tbody>

<?php if (!$importExportHistory): ?>

<tr>

    <td
        colspan="8"
        class="profile-empty-cell"
    >
        لا توجد عمليات استيراد أو تصدير مرتبطة بهذا الخيل.
    </td>

</tr>

<?php else: ?>

<?php foreach ($importExportHistory as $row): ?>

<tr>

    <td>
        <?= (int)$row['id'] ?>
    </td>

    <td>

        <span
            class="badge <?= importExportTypeClass($row['operation_type']) ?>"
        >
            <?= importExportTypeText($row['operation_type']) ?>
        </span>

    </td>

    <td>

        <strong>
            <?= e($row['party_name_ar']) ?: '—' ?>
        </strong>

        <?php if (!empty($row['party_name_en'])): ?>

            <br>

            <small>
                <?= e($row['party_name_en']) ?>
            </small>

        <?php endif; ?>

    </td>

    <td>
        <?= e($row['counterparty_name']) ?: '—' ?>
    </td>

    <td>
        <?= e(countryText($row['country_code'])) ?>
    </td>

    <td>
        <?= e($row['operation_date']) ?>
    </td>

    <td>
        <?= e($row['notes']) ?: '—' ?>
    </td>

    <td>
        <?= e($row['created_by_name']) ?: '—' ?>
    </td>

</tr>

<?php endforeach; ?>

<?php endif; ?>

</tbody>

</table>

</div>

</section>


<!-- EVENTS HISTORY -->
<section
    class="card section-space details-panel"
    id="eventsPanel"
>

<div class="card-head">

    <h3>
        المهرجانات والفعاليات
    </h3>

    <small>
        <?= count($eventHistory) ?>
        مشاركة
    </small>

</div>


<div class="table-wrap">

<table class="data-table">

<thead>

<tr>

    <th>
        #
    </th>

    <th>
        اسم الفعالية
    </th>

    <th>
        النوع
    </th>

    <th>
        المكان
    </th>

    <th>
        تاريخ البداية
    </th>

    <th>
        تاريخ النهاية
    </th>

    <th>
        الملاحظات
    </th>

    <th>
        بواسطة
    </th>

</tr>

</thead>


<tbody>

<?php if (!$eventHistory): ?>

<tr>

    <td
        colspan="8"
        class="profile-empty-cell"
    >
        لا توجد مهرجانات أو فعاليات مرتبطة بهذا الخيل.
    </td>

</tr>

<?php else: ?>

<?php foreach ($eventHistory as $row): ?>

<tr>

    <td>
        <?= (int)$row['id'] ?>
    </td>

    <td>

        <strong>
            <?= e($row['arabic_name']) ?>
        </strong>

        <?php if (!empty($row['english_name'])): ?>

            <br>

            <small>
                <?= e($row['english_name']) ?>
            </small>

        <?php endif; ?>

    </td>

    <td>
        <?= e($row['event_type']) ?: '—' ?>
    </td>

    <td>
        <?= e($row['location']) ?: '—' ?>
    </td>

    <td>
        <?= e($row['start_date']) ?>
    </td>

    <td>
        <?= e($row['end_date']) ?: '—' ?>
    </td>

    <td>
        <?= e($row['notes']) ?: '—' ?>
    </td>

    <td>
        <?= e($row['created_by_name']) ?: '—' ?>
    </td>

</tr>

<?php endforeach; ?>

<?php endif; ?>

</tbody>

</table>

</div>

</section>


<!-- AUDIT -->
<section class="card section-space details-panel" id="auditPanel">

<div class="card-head">
    <h3>آخر التعديلات على الخيل</h3>
    <small>Audit Log</small>
</div>

<div class="card-body">

<div class="audit-list">

<?php if (!$auditHistory): ?>

<div class="profile-empty-note">لا توجد تعديلات مسجلة.</div>

<?php else: ?>

<?php foreach ($auditHistory as $audit): ?>

<div class="audit-item">

    <div class="audit-dot"></div>

    <div class="audit-main">
        <strong><?= e($audit['action']) ?></strong>
        <span>
            بواسطة <?= e($audit['user_name']) ?: 'مستخدم غير معروف' ?>
        </span>
    </div>

    <div class="audit-time">
        <?= e($audit['created_at']) ?>
    </div>

</div>

<?php endforeach; ?>

<?php endif; ?>

</div>

</div>
</section>

<?php endif; ?>

</main>
</div>


<?php if ($horse): ?>

<?php if ($horse && $isRegistrationEditor): ?>

<!-- EDIT PROFILE MODAL -->
<div class="modal" id="editProfileModal">

<div class="modal-box large">

<div class="modal-head">

    <h3>
        تعديل ذاتية الخيل
    </h3>

    <button
        type="button"
        class="modal-close"
        id="editProfileModalClose"
    >
        ×
    </button>

</div>


<form id="editProfileForm">

<input
    type="hidden"
    name="action"
    value="update_profile"
>

<input
    type="hidden"
    name="csrf_token"
    value="<?= e($_SESSION['csrf_token']) ?>"
>

<input
    type="hidden"
    name="horse_id"
    value="<?= (int)$horse['id'] ?>"
>


<div class="modal-body">

<div class="edit-profile-grid">

    <div class="modal-field">

        <label>
            رقم الطرد
        </label>

        <input
            type="text"
            name="parcel_number"
            value="<?= e($horse['parcel_number']) ?>"
            maxlength="50"
            required
        >

    </div>


    <div class="modal-field">

        <label>
            الاسم العربي
        </label>

        <input
            type="text"
            name="arabic_name"
            value="<?= e($horse['arabic_name']) ?>"
            maxlength="150"
            required
        >

    </div>


    <div class="modal-field">

        <label>
            الاسم بالإنكليزي
        </label>

        <input
            type="text"
            name="english_name"
            value="<?= e($horse['english_name']) ?>"
            maxlength="17"
            required
        >

        <small class="field-help">
            17 محرف كحد أقصى
        </small>

    </div>


    <div class="modal-field">

        <label>
            الجنس
        </label>

        <select
            name="gender"
            required
        >

            <option
                value="M"
                <?= $horse['gender'] === 'M' ? 'selected' : '' ?>
            >
                ذكر M
            </option>

            <option
                value="F"
                <?= $horse['gender'] === 'F' ? 'selected' : '' ?>
            >
                أنثى F
            </option>

        </select>

    </div>


    <div class="modal-field">

        <label>
            تاريخ الميلاد
        </label>

        <input
            type="date"
            name="birth_date"
            value="<?= e($horse['birth_date']) ?>"
            required
        >

    </div>


    <div class="modal-field">

        <label>
            اللون
        </label>

        <input
            type="text"
            name="color"
            value="<?= e($horse['color']) ?>"
            maxlength="80"
            required
        >

    </div>


    <div class="modal-field">

        <label>
            المحافظة
        </label>

        <select
            name="governorate_id"
            required
        >

            <?php foreach ($editGovernorates as $row): ?>

                <option
                    value="<?= (int)$row['id'] ?>"
                    <?= (int)$horse['governorate_id'] === (int)$row['id'] ? 'selected' : '' ?>
                >
                    <?= e($row['name_ar']) ?>
                </option>

            <?php endforeach; ?>

        </select>

    </div>


    <div class="modal-field">

        <label>
            المالك الحالي
        </label>

        <select name="current_owner_id">

            <option value="">
                بدون مالك
            </option>

            <?php foreach ($editOwners as $row): ?>

                <option
                    value="<?= (int)$row['id'] ?>"
                    <?= (int)$horse['current_owner_id'] === (int)$row['id'] ? 'selected' : '' ?>
                >
                    <?= e($row['arabic_name']) ?>
                    <?php if (!empty($row['english_name'])): ?>
                        - <?= e($row['english_name']) ?>
                    <?php endif; ?>
                </option>

            <?php endforeach; ?>

        </select>

    </div>


    <div class="modal-field">

        <label>
            المولد
        </label>

        <select name="breeder_id">

            <option value="">
                بدون مولد
            </option>

            <?php foreach ($editBreeders as $row): ?>

                <option
                    value="<?= (int)$row['id'] ?>"
                    <?= (int)$horse['breeder_id'] === (int)$row['id'] ? 'selected' : '' ?>
                >
                    <?= e($row['arabic_name']) ?>
                    <?php if (!empty($row['english_name'])): ?>
                        - <?= e($row['english_name']) ?>
                    <?php endif; ?>
                </option>

            <?php endforeach; ?>

        </select>

    </div>


    <div class="modal-field">

        <label>
            الرسن
        </label>

        <select name="halter_id">

            <option value="">
                بدون رسن
            </option>

            <?php foreach ($editHalters as $row): ?>

                <option
                    value="<?= (int)$row['id'] ?>"
                    <?= (int)$horse['halter_id'] === (int)$row['id'] ? 'selected' : '' ?>
                >
                    <?= e($row['arabic_name']) ?>
                    <?php if (!empty($row['english_name'])): ?>
                        - <?= e($row['english_name']) ?>
                    <?php endif; ?>
                </option>

            <?php endforeach; ?>

        </select>

    </div>


    <div class="modal-field">

        <label>
            النوع
        </label>

        <select
            name="horse_type"
            required
        >

            <?php foreach (['A','B','C'] as $type): ?>

                <option
                    value="<?= $type ?>"
                    <?= $horse['horse_type'] === $type ? 'selected' : '' ?>
                >
                    <?= $type ?>
                </option>

            <?php endforeach; ?>

        </select>

    </div>


    <div class="modal-field">

        <label>
            تصنيف الخيل
        </label>

        <select
            name="origin_type"
            required
        >

            <option
                value="ARABIC"
                <?= ($horse['origin_type'] ?? '') === 'ARABIC' ? 'selected' : '' ?>
            >
                عربي
            </option>

            <option value="ARABIC_NATIONAL" <?= ($horse['origin_type'] ?? '') === 'ARABIC_NATIONAL' ? 'selected' : '' ?>>عربي وطني</option>
            <option value="ARABIC_WAHO" <?= ($horse['origin_type'] ?? '') === 'ARABIC_WAHO' ? 'selected' : '' ?>>عربي WAHO</option>
            <option
                value="FOREIGN"
                <?= ($horse['origin_type'] ?? '') === 'FOREIGN' ? 'selected' : '' ?>
            >
                أجنبي
            </option>

        </select>

    </div>


    <div class="modal-field">

        <label>
            رقم عينة الأب
        </label>

        <input
            type="text"
            name="father_sample_number"
            value="<?= e($horse['father_sample_number']) ?>"
            maxlength="50"
        >

        <small class="field-help">
            يتم جلب الأب تلقائياً من رقم العينة
        </small>

    </div>


    <div class="modal-field">

        <label>
            رقم عينة الأم
        </label>

        <input
            type="text"
            name="mother_sample_number"
            value="<?= e($horse['mother_sample_number']) ?>"
            maxlength="50"
        >

        <small class="field-help">
            يتم جلب الأم تلقائياً من رقم العينة
        </small>

    </div>


    <div class="modal-field full">

        <label>
            ملاحظات الخيل
        </label>

        <textarea
            name="notes"
            maxlength="5000"
        ><?= e($horse['notes']) ?></textarea>

    </div>

</div>

</div>


<div class="modal-footer">

    <button
        type="button"
        class="secondary-btn"
        id="editProfileCancel"
    >
        إلغاء
    </button>

    <button
        type="submit"
        class="primary-btn"
        id="saveEditProfileBtn"
    >
        حفظ التعديلات
    </button>

</div>

</form>

</div>

</div>

<?php endif; ?>


<?php if ($isRegistrationEditor): ?>

<!-- TATTOO MODAL -->
<div class="modal" id="tattooModal">

<div class="modal-box">

<div class="modal-head">
    <h3>إدخال رقم الوشم</h3>
    <button type="button" class="modal-close" id="tattooModalClose">×</button>
</div>

<form id="tattooForm">

<div class="modal-body">

<input type="hidden" name="action" value="update_tattoo">
<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
<input type="hidden" name="horse_id" value="<?= (int)$horse['id'] ?>">

<div class="modal-field">
    <label>رقم الوشم</label>
    <input
        type="text"
        name="tattoo_number"
        id="tattooInput"
        value="<?= e($horse['tattoo_number']) ?>"
        maxlength="100"
        required
        autocomplete="off"
    >
</div>

<div class="ueln-preview">
    UELN:
    <strong id="uelnPreview">
        <?= $horse['tattoo_number']
            ? '7600010000' . e($horse['tattoo_number'])
            : '7600010000...'
        ?>
    </strong>
</div>

<div class="modal-note">
    عند الحفظ ستتغير حالة الخيل إلى <strong>تم الوشم</strong> وسيتم توليد UELN تلقائياً.
</div>

</div>

<div class="modal-footer">
    <button type="button" class="secondary-btn" id="tattooCancel">إلغاء</button>
    <button type="submit" class="primary-btn" id="saveTattooBtn">حفظ الوشم</button>
</div>

</form>

</div>
</div>

<?php endif; ?>

<?php endif; ?>


<!-- IMAGE LIGHTBOX -->
<div class="lightbox" id="lightbox">
    <button class="lightbox-close" type="button" id="lightboxClose">×</button>
    <img src="" alt="" id="lightboxImage">
</div>

<div class="toast" id="toast"></div>

<script src="<?= BASE_URL ?>/horses/js/profile.js"></script>

</body>
</html>
