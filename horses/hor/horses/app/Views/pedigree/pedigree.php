<?php declare(strict_types=1); ?>
<!doctype html>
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
    تشكيل بيانات الأنساب
</title>

<link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
>

<link rel="stylesheet" href="<?= BASE_URL ?>/pedigree/css/pedigree.css">

</head>

<body>

<div class="app-layout">

<?php require $sidebarFile; ?>

<div class="pedigree-content">
<main class="page">

<header class="head">

<h1>
    تشكيل بيانات الأنساب
</h1>

</header>


<?php if ($message): ?>

<div
    class="alert <?= e($messageType) ?>"
>
    <?= e($message) ?>
</div>

<?php endif; ?>


<section class="filters">

<form method="GET">

<div class="field">

<label>
    رقم الوشم من
</label>

<input
    type="number"
    name="tattoo_from"
    min="0"
    value="<?= e($tattooFrom) ?>"
    placeholder="مثال: 1000"
>

</div>


<div class="field">

<label>
    رقم الوشم إلى
</label>

<input
    type="number"
    name="tattoo_to"
    min="0"
    value="<?= e($tattooTo) ?>"
    placeholder="مثال: 1100"
>

</div>


<div class="field">

<label>
    عدد الأجيال
</label>

<select name="generation">

    <?php
    for (
        $g = 1;
        $g <= 5;
        $g++
    ):
    ?>

        <option
            value="<?= $g ?>"
            <?= $generation === $g ? 'selected' : '' ?>
        >
            الجيل <?= $g ?>
        </option>

    <?php endfor; ?>

</select>

</div>


<button
    type="submit"
    class="btn primary"
>
    تشكيل الأنساب
</button>


<a
    href="<?= BASE_URL ?>/pedigree/pedigree"
    class="btn light"
>
    مسح
</a>

<?php if ($hasSearch): ?>
<a
    href="<?= BASE_URL ?>/pedigree/book_print?<?= e(http_build_query([
        'tattoo_from' => $tattooFrom,
        'tattoo_to' => $tattooTo,
        'generation' => $generation
    ])) ?>"
    class="btn light"
    target="_blank"
>
    طباعة الكتاب / PDF
</a>
<?php endif; ?>

</form>

</section>


<?php if ($hasSearch && $total > 0 && $tattooFrom !== '' && $tattooTo !== ''): ?>

<section class="book-approval">
    <div class="book-approval-info">
        <strong>اعتماد الخيول في كتاب الأنساب</strong>
        <span>النسخة الحالية: <b><?= e($bookVersion) ?></b></span>
        <span>المجال: <?= e($tattooFrom) ?> - <?= e($tattooTo) ?> &nbsp; | &nbsp; عدد الخيول: <b><?= number_format($total) ?></b> &nbsp; | &nbsp; المعتمد منها: <b><?= number_format($approvedInCurrentBook) ?></b></span>
        <span>بعد الاعتماد تصبح أسماء هذه الخيول مقفلة ولا يمكن تغييرها من صفحة تغيير اسم الخيل.</span>
    </div>

    <form method="POST" data-ped-confirm="هل أنت متأكد من اعتماد جميع الخيول ضمن المجال من <?= e($tattooFrom) ?> إلى <?= e($tattooTo) ?> في نسخة <?= e($bookVersion) ?>؟ بعد الاعتماد لن يسمح بتغيير أسماء هذه الخيول.">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="action" value="approve_pedigree_book_range">
        <input type="hidden" name="tattoo_from" value="<?= e($tattooFrom) ?>">
        <input type="hidden" name="tattoo_to" value="<?= e($tattooTo) ?>">
        <input type="hidden" name="generation" value="<?= $generation ?>">
        <input type="hidden" name="page" value="<?= $page ?>">

        <button type="submit" class="btn approve" <?= $allRangeApproved ? 'disabled' : '' ?>>
            <?= $allRangeApproved ? 'تم اعتماد جميع الخيول' : 'اعتماد جميع الخيول' ?>
        </button>
    </form>
</section>

<?php endif; ?>


<?php if (!$hasSearch): ?>

<div class="empty">
    أدخل رقم الوشم من وإلى ثم اختر عدد الأجيال.
</div>

<?php elseif (!$rootHorses): ?>

<div class="empty">
    لا توجد خيول ضمن مجال أرقام الوشم المحدد.
</div>

<?php else: ?>


<div class="summary">

    تم العثور على
    <strong>
        <?= number_format($total) ?>
    </strong>
    خيل.

    يتم عرض
    <strong><?= $fromRow ?></strong>
    -
    <strong><?= $toRow ?></strong>

    مع
    <strong><?= $generation ?></strong>
    جيل من الأنساب.

</div>


<?php
foreach (
    $rootHorses
    as $root
):
?>

<?php
$columns =
    buildPedigree(
        $root,
        $horseMap,
        $generation
    );
?>

<section class="result-card">

<div class="result-head">

<div>

<strong>
    <?= e($root['arabic_name']) ?>
</strong>

<?php
if (
    !empty(
        $root['english_name']
    )
):
?>

    <span>
        -
        <?= e($root['english_name']) ?>
    </span>

<?php endif; ?>

</div>

<span>
    رقم الوشم:
    <?= e($root['tattoo_number']) ?: '—' ?>
</span>

</div>


<div class="pedigree-scroll">

<?php if ($generation >= 3): ?>

<div class="tree-scroll-note">
    الشجرة كاملة حتى الجيل <?= (int)$generation ?>.
    يمكنك التحريك أفقياً لمشاهدة الأجيال البعيدة.
</div>

<?php endif; ?>


<div class="pedigree-grid family-tree">

<?php
for (
    $level = 0;
    $level <= $generation;
    $level++
):

    $nodes =
        $columns[$level]
        ?? [];
?>

<section class="tree-level">

<?php if ($level > 0): ?>

<div class="tree-level-title">

<?php
if ($level === 1) {
    echo 'الجيل الأول — الأب والأم';
} elseif ($level === 2) {
    echo 'الجيل الثاني — الأجداد';
} else {
    echo 'الجيل ' . (int)$level;
}
?>

</div>

<?php endif; ?>


<div class="tree-row level-<?= (int)$level ?>">

<?php foreach ($nodes as $node): ?>

<?php
$horse =
    $node['horse'];

$canAdd =
    !$horse
    && !empty(
        $node['child_horse_id']
    )
    && in_array(
        $node['parent_type'],
        ['F', 'M'],
        true
    );

$parentClass =
    $node['parent_type'] === 'F'
        ? 'father-node'
        : (
            $node['parent_type'] === 'M'
                ? 'mother-node'
                : ''
        );
?>

<div class="tree-node-wrap">

<div
    class="
        pedigree-node
        <?= $level === 0 ? 'root' : '' ?>
        <?= e($parentClass) ?>
        <?= !$horse ? 'empty-node' : '' ?>
    "
>

<span class="relation">
    <?= e(
        relationLabel(
            $node['path']
        )
    ) ?>
</span>


<?php if ($horse): ?>

<strong
    class="horse-name"
    title="<?= e($horse['arabic_name']) ?>"
>
    <?= e($horse['arabic_name']) ?>
</strong>


<?php if (!empty($horse['english_name'])): ?>

<span
    class="horse-en"
    title="<?= e($horse['english_name']) ?>"
>
    <?= e($horse['english_name']) ?>
</span>

<?php endif; ?>


<div class="meta">

<span>
    الوشم:
    <?= e($horse['tattoo_number']) ?: '—' ?>
</span>

<span>
    <?= e(
        genderText(
            $horse['gender']
        )
    ) ?>
</span>

<?php if (!empty($horse['birth_date'])): ?>

<span>
    <?= e($horse['birth_date']) ?>
</span>

<?php endif; ?>

</div>


<div class="node-actions">

<button
    type="button"
    class="node-btn edit js-edit-horse"
    data-horse='<?= e(
        json_encode(
            $horse,
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_HEX_APOS
            | JSON_HEX_QUOT
        )
    ) ?>'
>
    تعديل
</button>

</div>


<?php else: ?>

<strong class="horse-name">
    غير مسجل
</strong>


<?php if ($canAdd): ?>

<span class="missing-note">
    يمكنك إضافة هذا الخيل وربطه مباشرة في شجرة النسب.
</span>

<div class="node-actions">

<button
    type="button"
    class="node-btn add js-add-ancestor"
    data-child-id="<?= (int)$node['child_horse_id'] ?>"
    data-parent-type="<?= e($node['parent_type']) ?>"
    data-relation="<?= e(relationLabel($node['path'])) ?>"
>
    إضافة
</button>

</div>

<?php else: ?>

<span class="missing-note">
    أضف الجيل السابق أولاً حتى تتمكن من متابعة هذا الفرع.
</span>

<?php endif; ?>

<?php endif; ?>

</div>

</div>

<?php endforeach; ?>

</div>

</section>

<?php endfor; ?>

</div>

</div>

</div>

</div>

</section>

<?php endforeach; ?>


<?php
if (
    $totalPages > 1
):
?>

<div class="pagination-wrap">

<div>
    الصفحة
    <?= $page ?>
    من
    <?= $totalPages ?>
</div>

<nav class="pagination">

<a
    class="
        page-link
        <?= $page <= 1 ? 'disabled' : '' ?>
    "
    href="<?=
        $page > 1
            ? e(
                pageUrl(
                    $page - 1
                )
            )
            : '#'
    ?>"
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


<?php
if (
    $startPage > 1
):
?>

<a
    class="page-link"
    href="<?= e(pageUrl(1)) ?>"
>
    1
</a>

<?php
if (
    $startPage > 2
):
?>

<span class="page-link disabled">
    ...
</span>

<?php endif; ?>

<?php endif; ?>


<?php
for (
    $i = $startPage;
    $i <= $endPage;
    $i++
):
?>

<a
    class="
        page-link
        <?= $i === $page ? 'active' : '' ?>
    "
    href="<?= e(pageUrl($i)) ?>"
>
    <?= $i ?>
</a>

<?php endfor; ?>


<?php
if (
    $endPage < $totalPages
):
?>

<?php
if (
    $endPage
    < $totalPages - 1
):
?>

<span class="page-link disabled">
    ...
</span>

<?php endif; ?>

<a
    class="page-link"
    href="<?= e(
        pageUrl(
            $totalPages
        )
    ) ?>"
>
    <?= $totalPages ?>
</a>

<?php endif; ?>


<a
    class="
        page-link
        <?= $page >= $totalPages ? 'disabled' : '' ?>
    "
    href="<?=
        $page < $totalPages
            ? e(
                pageUrl(
                    $page + 1
                )
            )
            : '#'
    ?>"
>
    التالي
</a>

</nav>

</div>

<?php endif; ?>


<?php endif; ?>


</main>




<!-- =====================================================
     EDIT EXISTING HORSE MODAL
===================================================== -->

<div
    class="modal"
    id="editModal"
>

<div class="modal-box">

<div class="modal-head">

<h3>
    تعديل بيانات الخيل
</h3>

<button
    type="button"
    class="close js-close-modal"
>
    ×
</button>

</div>


<div class="modal-body">

<form method="POST">

<input
    type="hidden"
    name="csrf_token"
    value="<?= e($_SESSION['csrf_token']) ?>"
>

<input
    type="hidden"
    name="action"
    value="update_ancestor"
>

<input
    type="hidden"
    name="horse_id"
    id="editHorseId"
>

<input
    type="hidden"
    name="return_tattoo_from"
    value="<?= e($tattooFrom) ?>"
>

<input
    type="hidden"
    name="return_tattoo_to"
    value="<?= e($tattooTo) ?>"
>

<input
    type="hidden"
    name="return_generation"
    value="<?= $generation ?>"
>

<input
    type="hidden"
    name="return_page"
    value="<?= $page ?>"
>


<div class="modal-grid">


<div class="modal-field">

<label>
    رقم الطرد *
</label>

<input
    type="text"
    name="parcel_number"
    id="editParcelNumber"
    required
>

</div>


<div class="modal-field">

<label>
    رقم الوشم
</label>

<input
    type="text"
    name="tattoo_number"
    id="editTattooNumber"
>

</div>


<div class="modal-field">

<label>
    الاسم العربي *
</label>

<input
    type="text"
    name="arabic_name"
    id="editArabicName"
    required
>

</div>


<div class="modal-field">

<label>
    الاسم الإنكليزي *
</label>

<input
    type="text"
    name="english_name"
    id="editEnglishName"
    maxlength="17"
    dir="ltr"
    required
>

</div>


<div class="modal-field">

<label>
    الجنس *
</label>

<select
    name="gender"
    id="editGender"
    required
>

<option value="M">
    ذكر
</option>

<option value="F">
    أنثى
</option>

</select>

</div>


<div class="modal-field">

<label>
    تاريخ الميلاد *
</label>

<input
    type="date"
    name="birth_date"
    id="editBirthDate"
    required
>

</div>


<div class="modal-field">

<label>
    اللون *
</label>

<input
    type="text"
    name="color"
    id="editColor"
    required
>

</div>


<div class="modal-field">

<label>
    المحافظة *
</label>

<select
    name="governorate_id"
    id="editGovernorate"
    required
>

<option value="">
    اختر المحافظة
</option>

<?php
foreach (
    $governorates
    as $governorate
):
?>

<option
    value="<?= (int)$governorate['id'] ?>"
>
    <?= e($governorate['name_ar']) ?>
</option>

<?php endforeach; ?>

</select>

</div>


<div class="modal-field">

<label>
    النوع *
</label>

<select
    name="horse_type"
    id="editHorseType"
    required
>

<option value="A">A</option>
<option value="B">B</option>
<option value="C">C</option>

</select>

</div>


<div class="modal-field">

<label>
    المولد
</label>

<select
    name="breeder_id"
    id="editBreeder"
>

<option value="">
    بدون مولد
</option>

<?php
foreach (
    $breeders
    as $breeder
):
?>

<option
    value="<?= (int)$breeder['id'] ?>"
>
    <?= e($breeder['arabic_name']) ?>
</option>

<?php endforeach; ?>

</select>

</div>


<div class="modal-field">

<label>
    الرسن
</label>

<select
    name="halter_id"
    id="editHalter"
>

<option value="">
    بدون رسن
</option>

<?php
foreach (
    $halters
    as $halter
):
?>

<option
    value="<?= (int)$halter['id'] ?>"
>
    <?= e($halter['arabic_name']) ?>
</option>

<?php endforeach; ?>

</select>

</div>


</div>


<div class="modal-actions">

<button
    type="button"
    class="btn light js-close-modal"
>
    إلغاء
</button>

<button
    type="submit"
    class="btn primary"
>
    حفظ التعديلات
</button>

</div>

</form>

</div>

</div>

</div>


<!-- =====================================================
     ADD MISSING ANCESTOR MODAL
===================================================== -->

<div
    class="modal"
    id="addModal"
>

<div class="modal-box">

<div class="modal-head">

<h3>
    إضافة خيل ناقص في شجرة النسب
</h3>

<button
    type="button"
    class="close js-close-modal"
>
    ×
</button>

</div>


<div class="modal-body">

<div
    class="modal-info"
    id="addRelationInfo"
>
    —
</div>


<form method="POST">

<input
    type="hidden"
    name="csrf_token"
    value="<?= e($_SESSION['csrf_token']) ?>"
>

<input
    type="hidden"
    name="action"
    value="create_missing_ancestor"
>

<input
    type="hidden"
    name="child_horse_id"
    id="addChildHorseId"
>

<input
    type="hidden"
    name="parent_type"
    id="addParentType"
>

<input
    type="hidden"
    name="return_tattoo_from"
    value="<?= e($tattooFrom) ?>"
>

<input
    type="hidden"
    name="return_tattoo_to"
    value="<?= e($tattooTo) ?>"
>

<input
    type="hidden"
    name="return_generation"
    value="<?= $generation ?>"
>

<input
    type="hidden"
    name="return_page"
    value="<?= $page ?>"
>


<div class="modal-grid">


<div class="modal-field">

<label>
    القرابة
</label>

<input
    type="text"
    id="addRelationText"
    class="readonly"
    readonly
>

</div>


<div class="modal-field">

<label>
    الجنس
</label>

<input
    type="text"
    id="addGenderText"
    class="readonly"
    readonly
>

</div>


<div class="modal-field">

<label>
    رقم الطرد *
</label>

<input
    type="text"
    name="parcel_number"
    required
>

</div>


<div class="modal-field">

<label>
    رقم الوشم
</label>

<input
    type="text"
    name="tattoo_number"
>

</div>


<div class="modal-field">

<label>
    الاسم العربي *
</label>

<input
    type="text"
    name="arabic_name"
    required
>

</div>


<div class="modal-field">

<label>
    الاسم الإنكليزي *
</label>

<input
    type="text"
    name="english_name"
    maxlength="17"
    dir="ltr"
    required
>

</div>


<div class="modal-field">

<label>
    تاريخ الميلاد *
</label>

<input
    type="date"
    name="birth_date"
    required
>

</div>


<div class="modal-field">

<label>
    اللون *
</label>

<input
    type="text"
    name="color"
    required
>

</div>


<div class="modal-field">

<label>
    المحافظة *
</label>

<select
    name="governorate_id"
    required
>

<option value="">
    اختر المحافظة
</option>

<?php
foreach (
    $governorates
    as $governorate
):
?>

<option
    value="<?= (int)$governorate['id'] ?>"
>
    <?= e($governorate['name_ar']) ?>
</option>

<?php endforeach; ?>

</select>

</div>


<div class="modal-field">

<label>
    النوع *
</label>

<select
    name="horse_type"
    required
>

<option value="A">A</option>
<option value="B">B</option>
<option value="C">C</option>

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

<?php
foreach (
    $breeders
    as $breeder
):
?>

<option
    value="<?= (int)$breeder['id'] ?>"
>
    <?= e($breeder['arabic_name']) ?>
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

<?php
foreach (
    $halters
    as $halter
):
?>

<option
    value="<?= (int)$halter['id'] ?>"
>
    <?= e($halter['arabic_name']) ?>
</option>

<?php endforeach; ?>

</select>

</div>


</div>


<div class="modal-actions">

<button
    type="button"
    class="btn light js-close-modal"
>
    إلغاء
</button>

<button
    type="submit"
    class="btn primary"
>
    إضافة وربط الخيل
</button>

</div>

</form>

</div>

</div>

</div>


</div>
</div>

<script src="<?= BASE_URL ?>/pedigree/js/pedigree.js"></script>

</body>

</html>
