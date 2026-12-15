<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
 <link rel="icon" type="image/jpeg" href="photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="photo/logo.jpeg">
    
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>سجل جميع العمليات</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/audit_logs_all.css">
 <link rel="icon" type="image/jpeg" href="/photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="/photo/logo.jpeg">
    
</head>
<body>
<div class="app-layout">
    
<?php require $sidebarFile; ?>

<div class="audit-content"><main class="audit-page">

<header class="page-header">
<h1>سجل جميع العمليات</h1>
<!--<p>جميع العمليات والتعديلات المسجلة في النظام عن جميع المستخدمين.</p>-->
</header>

<section class="filters">
<form method="GET" class="filters-grid">

<input type="text" name="search" value="<?= e($search) ?>" placeholder="بحث بالمستخدم، العملية، رقم الخيل، IP...">

<select name="user_id">
<option value="">جميع المستخدمين</option>
<?php foreach ($users as $user): ?>
<option value="<?= (int)$user['id'] ?>" <?= $userId === (int)$user['id'] ? 'selected' : '' ?>>
<?= e($user['full_name']) ?><?= !empty($user['username']) ? ' - ' . e($user['username']) : '' ?>
</option>
<?php endforeach; ?>
</select>

<select name="action">
<option value="">جميع العمليات</option>
<?php foreach ($actions as $actionValue): ?>
<option value="<?= e($actionValue) ?>" <?= $action === $actionValue ? 'selected' : '' ?>>
<?= e(actionText($actionValue)) ?>
</option>
<?php endforeach; ?>
</select>

<select name="entity_type">
<option value="">جميع الأقسام</option>
<?php foreach ($entityTypes as $entityValue): ?>
<option value="<?= e($entityValue) ?>" <?= $entityType === $entityValue ? 'selected' : '' ?>>
<?= e(entityText($entityValue)) ?>
</option>
<?php endforeach; ?>
</select>

<input type="date" name="date_from" value="<?= e($dateFrom) ?>">
<input type="date" name="date_to" value="<?= e($dateTo) ?>">

<button type="submit" class="filter-btn">فلترة</button>
<a href="<?= BASE_URL ?>/audit_logs" class="reset-btn">مسح</a>

</form>
</section>

<section class="table-card">

<div class="table-head">
<h2>سجل العمليات</h2>
<small>عرض <?= $fromRow ?> - <?= $toRow ?> من أصل <?= $totalFiltered ?></small>
</div>

<?php if (!$rows): ?>
<div class="extracted-style-1">لا توجد عمليات مطابقة.</div>
<?php else: ?>

<div class="table-wrap">
<table class="audit-table">
<thead>
<tr>
<th>#</th>
<th>المستخدم</th>
<th>العملية</th>
<th>القسم</th>
<th>رقم الخيل</th>
<th>التاريخ والوقت</th>
<th>التفاصيل</th>
</tr>
</thead>
<tbody>

<?php foreach ($rows as $row): ?>
<tr>

<td><?= (int)$row['id'] ?></td>

<td class="user">
<strong><?= e($row['user_name']) ?: 'مستخدم غير معروف' ?></strong>
<?php if (!empty($row['username'])): ?>
<small><?= e($row['username']) ?></small>
<?php endif; ?>
</td>

<td>
<span class="badge"><?= e(actionText($row['action'])) ?></span>
</td>

<td><?= e(entityText($row['entity_type'])) ?></td>

<td><?= $row['horse_id'] !== null ? (int)$row['horse_id'] : '—' ?></td>


<td dir="ltr"><?= e($row['created_at']) ?></td>

<td>
<button
type="button"
class="view-btn"
data-audit='<?= e(json_encode([
    'id' => $row['id'],
    'user_name' => $row['user_name'],
    'username' => $row['username'],
    'action' => actionText($row['action']),
    'entity_type' => entityText($row['entity_type']),
    'entity_id' => $row['entity_id'],
    'horse_id' => $row['horse_id'],
    'ip_address' => $row['ip_address'],
    'user_agent' => $row['user_agent'],
    'created_at' => $row['created_at'],
    'old_values' => $row['old_values'],
    'new_values' => $row['new_values'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_APOS | JSON_HEX_QUOT)) ?>'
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
<div>الصفحة <?= $page ?> من <?= $totalPages ?></div>
<nav class="pagination">

<a class="page-link <?= $page <= 1 ? 'disabled' : '' ?>" href="<?= $page > 1 ? e(pageUrl($page - 1)) : '#' ?>">السابق</a>

<?php $startPage=max(1,$page-2);$endPage=min($totalPages,$page+2); ?>

<?php if($startPage>1): ?>
<a class="page-link" href="<?= e(pageUrl(1)) ?>">1</a>
<?php if($startPage>2): ?><span class="page-link disabled">...</span><?php endif; ?>
<?php endif; ?>

<?php for($i=$startPage;$i<=$endPage;$i++): ?>
<a class="page-link <?= $i===$page?'active':'' ?>" href="<?= e(pageUrl($i)) ?>"><?= $i ?></a>
<?php endfor; ?>

<?php if($endPage<$totalPages): ?>
<?php if($endPage<$totalPages-1): ?><span class="page-link disabled">...</span><?php endif; ?>
<a class="page-link" href="<?= e(pageUrl($totalPages)) ?>"><?= $totalPages ?></a>
<?php endif; ?>

<a class="page-link <?= $page >= $totalPages ? 'disabled' : '' ?>" href="<?= $page < $totalPages ? e(pageUrl($page + 1)) : '#' ?>">التالي</a>

</nav>
</div>

<?php endif; ?>

</section>
</main>

<div class="modal" id="auditModal">
<div class="modal-box">

<div class="modal-head">
<h3>تفاصيل العملية</h3>
<button type="button" class="close" id="closeAuditModal">×</button>
</div>

<div class="modal-body">

<div class="details" id="auditDetails"></div>

<div class="values-grid">

<div class="values-box">
<div class="values-title">القيم القديمة</div>
<div id="oldValues"></div>
</div>

<div class="values-box">
<div class="values-title">القيم الجديدة</div>
<div id="newValues"></div>
</div>

</div>
</div>

</div>
</div>

</div></div>
<script src="<?= BASE_URL ?>/js/audit_logs_all.js"></script>

</body>
</html>
