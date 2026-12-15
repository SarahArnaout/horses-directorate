<!doctype html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>الفعاليات</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/events/css/events.css">
</head>
<body>
<div class="app-layout">
<?php require $sidebarFile; ?>
<div class="events-content">
<main class="page">
<header class="head">
<h1>الفعاليات والمهرجانات</h1>
<a class="add" href="<?= BASE_URL ?>/events/create_event">+ إضافة فعالية</a>
</header>

<section class="filters">
<form method="GET">
<input name="search" value="<?= e($search) ?>" placeholder="بحث باسم الفعالية أو المكان...">
<select name="type">
<option value="">كل الأنواع</option>
<?php foreach($types as $t): ?>
<option value="<?= e($t) ?>" <?= $type===$t?'selected':'' ?>><?= e($t) ?></option>
<?php endforeach; ?>
</select>
<input type="date" name="date_from" value="<?= e($dateFrom) ?>">
<input type="date" name="date_to" value="<?= e($dateTo) ?>">
<button class="filter-btn">فلترة</button>
<a class="reset" href="<?= BASE_URL ?>/events/events">مسح</a>
</form>
</section>

<section class="card">
<div class="card-head">
<strong>سجل الفعاليات</strong>
<small>عرض <?= $from ?> - <?= $to ?> من أصل <?= $total ?></small>
</div>

<?php if(!$rows): ?>
<div class="events-empty">لا توجد فعاليات.</div>
<?php else: ?>
<div class="wrap">
<table>
<thead>
<tr>
<th>#</th><th>الفعالية</th><th>النوع</th><th>المكان</th><th>البداية</th><th>النهاية</th><th>عدد الخيول</th><th>عرض</th>
</tr>
</thead>
<tbody>
<?php foreach($rows as $r): ?>
<tr>
<td><?= (int)$r['id'] ?></td>
<td class="name"><strong><?= e($r['arabic_name']) ?></strong><span><?= e($r['english_name']) ?: '—' ?></span></td>
<td><?= e($r['event_type']) ?: '—' ?></td>
<td><?= e($r['location']) ?: '—' ?></td>
<td><?= e($r['start_date']) ?></td>
<td><?= e($r['end_date']) ?: '—' ?></td>
<td><?= (int)$r['horses_count'] ?></td>
<td><button type="button" class="view" data-row='<?= e(json_encode($r,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_APOS|JSON_HEX_QUOT)) ?>'>عرض</button></td>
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

<div class="modal" id="eventModal">
<div class="box">
<div class="modal-head"><h3>تفاصيل الفعالية</h3><button class="close" type="button" id="closeModal">×</button></div>
<div class="modal-body"><div class="details" id="details"></div></div>
</div>
</div>

</div><!-- events-content -->
<script src="<?= BASE_URL ?>/events/js/events.js"></script>
</body>
</html>
