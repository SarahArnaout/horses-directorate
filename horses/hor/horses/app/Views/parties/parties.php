<!doctype html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>المستوردون والمصدرون</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/parties/css/parties.css">
</head>
<body>
<div class="app-layout">
<?php require $sidebarFile; ?>
<main class="page">

<header class="head">
    <h1>المستوردون والمصدرون</h1>
    <button type="button" class="btn" id="openAdd">+ إضافة مستورد / مصدر</button>
</header>

<?php if ($message): ?>
<div class="alert <?= e($messageType) ?>"><?= e($message) ?></div>
<?php endif; ?>

<section class="filters">
<form method="GET">
    <input type="text" name="search" value="<?= e($search) ?>" placeholder="بحث بالاسم أو الهاتف أو العنوان">
    <select name="type">
        <option value="">الكل</option>
        <option value="IMPORTER" <?= $type === 'IMPORTER' ? 'selected' : '' ?>>مستورد</option>
        <option value="EXPORTER" <?= $type === 'EXPORTER' ? 'selected' : '' ?>>مصدر</option>
    </select>
    <button class="search-btn">بحث</button>
    <a class="reset" href="<?= BASE_URL ?>/parties/parties">مسح</a>
</form>
</section>

<section class="card">
<div class="card-head">
    <strong>السجل</strong>
    <small>عرض <?= $fromRow ?> - <?= $toRow ?> من أصل <?= $totalFiltered ?></small>
</div>

<?php if (!$rows): ?>
<div class="empty-results">لا توجد بيانات.</div>
<?php else: ?>
<div class="wrap">
<table>
<thead>
<tr>
    <th>#</th><th>النوع</th><th>الاسم</th><th>الهاتف</th><th>العنوان</th><th>الهوية</th><th>إجراء</th>
</tr>
</thead>
<tbody>
<?php foreach ($rows as $row): ?>
<tr>
    <td><?= (int)$row['id'] ?></td>
    <td><?= $row['party_type'] === 'IMPORTER' ? 'مستورد' : 'مصدر' ?></td>
    <td><strong><?= e($row['arabic_name']) ?></strong><br><?= e($row['english_name']) ?: '—' ?></td>
    <td><?= e($row['phone']) ?: '—' ?></td>
    <td><?= e($row['address']) ?: '—' ?></td>
    <td>
        <?php if (!empty($row['identity_image'])): ?>
            <img class="thumb" src="<?= e(BASE_URL . '/document?path=' . rawurlencode($row['identity_image'])) ?>" alt="">
        <?php else: ?>—<?php endif; ?>
    </td>
    <td>
        <button
            type="button"
            class="edit"
            data-party='<?= e(json_encode($row, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_APOS|JSON_HEX_QUOT)) ?>'
        >تعديل</button>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<div class="pagination-wrap">
    <small>الصفحة <?= $page ?> من <?= $totalPages ?></small>
    <nav class="pagination">
        <a class="page-link <?= $page <= 1 ? 'disabled' : '' ?>" href="<?= $page > 1 ? e(pageUrl($page-1)) : '#' ?>">السابق</a>
        <?php $start=max(1,$page-2); $end=min($totalPages,$page+2); ?>
        <?php if($start>1): ?><a class="page-link" href="<?= e(pageUrl(1)) ?>">1</a><?php if($start>2): ?><span class="page-link disabled">...</span><?php endif; ?><?php endif; ?>
        <?php for($i=$start;$i<=$end;$i++): ?><a class="page-link <?= $i===$page?'active':'' ?>" href="<?= e(pageUrl($i)) ?>"><?= $i ?></a><?php endfor; ?>
        <?php if($end<$totalPages): ?><?php if($end<$totalPages-1): ?><span class="page-link disabled">...</span><?php endif; ?><a class="page-link" href="<?= e(pageUrl($totalPages)) ?>"><?= $totalPages ?></a><?php endif; ?>
        <a class="page-link <?= $page >= $totalPages ? 'disabled' : '' ?>" href="<?= $page < $totalPages ? e(pageUrl($page+1)) : '#' ?>">التالي</a>
    </nav>
</div>
<?php endif; ?>
</section>
</main>
</div>

<div class="modal" id="partyModal">
<div class="box">
<div class="modal-head">
    <h3 id="modalTitle">إضافة مستورد / مصدر</h3>
    <button class="close" type="button" id="closeModal">×</button>
</div>

<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
<input type="hidden" name="action" id="formAction" value="add_party">
<input type="hidden" name="party_id" id="partyId">

<div class="body">
<div class="grid">
    <div class="field">
        <label>النوع *</label>
        <select name="party_type" id="partyType" required>
            <option value="">اختر</option>
            <option value="IMPORTER">مستورد</option>
            <option value="EXPORTER">مصدر</option>
        </select>
    </div>
    <div class="field">
        <label>الاسم العربي *</label>
        <input name="arabic_name" id="arabicName" required maxlength="150">
    </div>
    <div class="field">
        <label>الاسم الإنكليزي</label>
        <input name="english_name" id="englishName" maxlength="150" dir="ltr">
    </div>
    <div class="field">
        <label>الهاتف</label>
        <input name="phone" id="phone" maxlength="40" dir="ltr">
    </div>
    <div class="field full">
        <label>العنوان</label>
        <input name="address" id="address" maxlength="500">
    </div>
    <div class="field full">
        <label>صورة الهوية</label>
        <input type="file" name="identity_image" accept=".jpg,.jpeg,.png,.webp">
    </div>
</div>
</div>

<div class="footer">
    <button type="button" class="cancel" id="cancelModal">إلغاء</button>
    <button type="submit" class="save">حفظ</button>
</div>
</form>
</div>
</div>

<script src="<?= BASE_URL ?>/parties/js/parties.js"></script>
</body>
</html>
