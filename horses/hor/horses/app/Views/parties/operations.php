<!doctype html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>سجل الاستيراد والتصدير</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/parties/css/operations.css">
</head>
<body>
<div class="app-layout">
<?php require $sidebarFile; ?>
<main class="page">

<header class="head">
    <h1>سجل عمليات الاستيراد والتصدير</h1>
    <a class="create" href="<?= BASE_URL ?>/parties/create_operation">+ إضافة عملية</a>
</header>

<section class="filters">
<form method="GET">
    <input type="text" name="search" value="<?= e($search) ?>" placeholder="اسم، خيل، رقم عينة...">
    <select name="type">
        <option value="">الكل</option>
        <option value="IMPORT" <?= $type==='IMPORT'?'selected':'' ?>>استيراد</option>
        <option value="EXPORT" <?= $type==='EXPORT'?'selected':'' ?>>تصدير</option>
    </select>
    <select name="country_code">
        <option value="">كل البلدان</option>
        <?php foreach($countries as $code=>$name): ?>
            <option value="<?= e($code) ?>" <?= $countryCode===$code?'selected':'' ?>><?= e($name) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="date" name="date_from" value="<?= e($dateFrom) ?>">
    <input type="date" name="date_to" value="<?= e($dateTo) ?>">
    <button class="search-btn">فلترة</button>
    <a class="reset" href="<?= BASE_URL ?>/import_export/operations">مسح</a>
</form>
</section>

<section class="card">
<div class="card-head">
    <strong>العمليات</strong>
    <small>عرض <?= $fromRow ?> - <?= $toRow ?> من أصل <?= $totalFiltered ?></small>
</div>

<?php if(!$rows): ?>
<div class="empty-results">لا توجد عمليات مطابقة.</div>
<?php else: ?>
<div class="wrap">
<table>
<thead>
<tr>
    <th>#</th>
    <th>النوع</th>
    <th>الاسم</th>
    <th>الطرف الخارجي</th>
    <th>البلد</th>
    <th>التاريخ</th>
    <th>الخيل</th>
    <th>رقم الوشم </th>
    <th>عرض</th>
</tr>
</thead>
<tbody>
<?php foreach($rows as $row): ?>
<tr>
    <td><?= (int)$row['id'] ?></td>
    <td><span class="badge <?= $row['operation_type']==='IMPORT'?'import':'export' ?>"><?= $row['operation_type']==='IMPORT'?'استيراد':'تصدير' ?></span></td>
    <td><strong><?= e($row['party_name']) ?></strong><br><?= e($row['party_name_en']) ?: '—' ?></td>
    <td><?= e($row['counterparty_name']) ?></td>
    <td><?= e($countries[$row['country_code']] ?? $row['country_code']) ?></td>
    <td><?= e($row['operation_date']) ?></td>
    <td><?= e($row['horse_names']) ?: '—' ?></td>
<td><?= e($row['tattoo_numbers']) ?: '—' ?></td>
    <td>
        <button
            type="button"
            class="view"
            data-row='<?= e(json_encode([
                'id'=>$row['id'],
                'operation_type'=>$row['operation_type']==='IMPORT'?'استيراد':'تصدير',
                'party_name'=>$row['party_name'],
                'party_name_en'=>$row['party_name_en'],
                'counterparty_name'=>$row['counterparty_name'],
                'country'=>$countries[$row['country_code']] ?? $row['country_code'],
                'operation_date'=>$row['operation_date'],
                'horse_names'=>$row['horse_names'],
                'tattoo_numbers'=>$row['tattoo_numbers'],
                'horses_count'=>$row['horses_count'],
                'notes'=>$row['notes'],
                'created_by_name'=>$row['created_by_name'],
                'created_at'=>$row['created_at'],
            ], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_APOS|JSON_HEX_QUOT)) ?>'
        >عرض</button>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<div class="pagination-wrap">
    <small>الصفحة <?= $page ?> من <?= $totalPages ?></small>
    <nav class="pagination">
        <a class="page-link <?= $page<=1?'disabled':'' ?>" href="<?= $page>1?e(pageUrl($page-1)):'#' ?>">السابق</a>
        <?php $start=max(1,$page-2);$end=min($totalPages,$page+2); ?>
        <?php if($start>1): ?><a class="page-link" href="<?= e(pageUrl(1)) ?>">1</a><?php if($start>2): ?><span class="page-link disabled">...</span><?php endif; ?><?php endif; ?>
        <?php for($i=$start;$i<=$end;$i++): ?><a class="page-link <?= $i===$page?'active':'' ?>" href="<?= e(pageUrl($i)) ?>"><?= $i ?></a><?php endfor; ?>
        <?php if($end<$totalPages): ?><?php if($end<$totalPages-1): ?><span class="page-link disabled">...</span><?php endif; ?><a class="page-link" href="<?= e(pageUrl($totalPages)) ?>"><?= $totalPages ?></a><?php endif; ?>
        <a class="page-link <?= $page>=$totalPages?'disabled':'' ?>" href="<?= $page<$totalPages?e(pageUrl($page+1)):'#' ?>">التالي</a>
    </nav>
</div>
<?php endif; ?>
</section>
</main>
</div>

<div class="modal" id="detailsModal">
<div class="box">
<div class="modal-head">
    <h3>تفاصيل العملية</h3>
    <button type="button" class="close" id="closeModal">×</button>
</div>
<div class="body"><div class="details" id="details"></div></div>
</div>
</div>

<script src="<?= BASE_URL ?>/parties/js/operations.js"></script>
</body>
</html>
