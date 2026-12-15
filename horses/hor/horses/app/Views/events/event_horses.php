<!doctype html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>الخيول المشاركة</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/events/css/event_horses.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/includes/components/horse-search/search.css">
</head>
<body>

<div class="app-layout">
<?php require $sidebarFile; ?>
<div class="events-content">
<main class="page">

<header class="head">
<h1>الخيول المشاركة في الفعاليات</h1>
</header>

<section class="filters">
<form method="GET">

<?php require (dirname(__DIR__,3) . '/events') . '/../includes/components/horse-search/view.php'; ?>

<select name="event_id">
<option value="">جميع الفعاليات</option>
<?php foreach($events as $event): ?>
<option
value="<?= (int)$event['id'] ?>"
<?= $eventId===(int)$event['id']?'selected':'' ?>
>
<?= e($event['arabic_name']) ?> - <?= e($event['start_date']) ?>
</option>
<?php endforeach; ?>
</select>

<input type="date" name="date_from" value="<?= e($dateFrom) ?>">
<input type="date" name="date_to" value="<?= e($dateTo) ?>">

<button class="filter-btn">فلترة</button>

<a class="reset" href="<?= BASE_URL ?>/events/event_horses">
مسح
</a>

</form>
</section>

<section class="card">

<div class="card-head">
<strong>سجل المشاركات</strong>
<small>عرض <?= $from ?> - <?= $to ?> من أصل <?= $total ?></small>
</div>

<?php if(!$rows): ?>

<div class="events-empty">
لا توجد مشاركات.
</div>

<?php else: ?>

<div class="wrap">

<table>
<thead>
<tr>
<th>#</th>
<th>الخيل</th>
<th>رقم الوشم</th>
<th>الفعالية</th>
<th>النوع</th>
<th>المكان</th>
<th>التاريخ</th>
<th>عرض</th>
</tr>
</thead>

<tbody>

<?php foreach($rows as $r): ?>

<tr>

<td><?= (int)$r['id'] ?></td>

<td class="name">
<strong><?= e($r['horse_name']) ?></strong>
<span><?= e($r['horse_name_en']) ?: '—' ?></span>
</td>

<td><?= e($r['tattoo_number']) ?: '—' ?></td>

<td class="name">
<strong><?= e($r['event_name']) ?></strong>
<span><?= e($r['event_name_en']) ?: '—' ?></span>
</td>

<td><?= e($r['event_type']) ?: '—' ?></td>
<td><?= e($r['location']) ?: '—' ?></td>
<td><?= e($r['start_date']) ?></td>

<td>
<button
type="button"
class="view"
data-row='<?= e(json_encode($r,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_APOS|JSON_HEX_QUOT)) ?>'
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

<small>
الصفحة <?= $page ?> من <?= $totalPages ?>
</small>

<nav class="pagination">

<a
class="page-link <?= $page<=1?'disabled':'' ?>"
href="<?= $page>1?e(pageUrl($page-1)):'#' ?>"
>
السابق
</a>

<?php $start=max(1,$page-2);$end=min($totalPages,$page+2); ?>

<?php if($start>1): ?>
<a class="page-link" href="<?= e(pageUrl(1)) ?>">1</a>
<?php if($start>2): ?><span class="page-link disabled">...</span><?php endif; ?>
<?php endif; ?>

<?php for($i=$start;$i<=$end;$i++): ?>
<a
class="page-link <?= $i===$page?'active':'' ?>"
href="<?= e(pageUrl($i)) ?>"
>
<?= $i ?>
</a>
<?php endfor; ?>

<?php if($end<$totalPages): ?>
<?php if($end<$totalPages-1): ?><span class="page-link disabled">...</span><?php endif; ?>
<a class="page-link" href="<?= e(pageUrl($totalPages)) ?>"><?= $totalPages ?></a>
<?php endif; ?>

<a
class="page-link <?= $page>=$totalPages?'disabled':'' ?>"
href="<?= $page<$totalPages?e(pageUrl($page+1)):'#' ?>"
>
التالي
</a>

</nav>
</div>

<?php endif; ?>

</section>

</main>
</div>

<div class="modal" id="modal">
<div class="box">
<div class="modal-head">
<h3>تفاصيل المشاركة</h3>
<button type="button" class="close" id="closeModal">×</button>
</div>
<div class="modal-body"><div class="details" id="details"></div></div>
</div>
</div>

</div><!-- events-content -->
<script src="<?= BASE_URL ?>/events/js/event_horses.js"></script>
</body>
</html>
