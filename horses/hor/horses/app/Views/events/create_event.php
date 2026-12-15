<!doctype html>
<html lang="ar" dir="rtl">
<head> 
 <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>إضافة فعالية</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/events/css/create_event.css">
</head>
<body>
<div class="app-layout">
<?php require $sidebarFile; ?>
<div class="events-content">
<main class="page">

<header class="head"><h1>إضافة فعالية جديدة</h1></header>

<?php if($message): ?>
<div class="alert <?= e($messageType) ?>"><?= e($message) ?></div>
<?php endif; ?>

<section class="card">
<div class="card-head"><h2>بيانات الفعالية</h2></div>
<div class="body">

<form method="POST" id="eventForm">
<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

<div class="grid">

<div class="field">
<label>اسم الفعالية بالعربي *</label>
<input name="arabic_name" required maxlength="200">
</div>

<div class="field">
<label>اسم الفعالية بالإنكليزي</label>
<input name="english_name" maxlength="200" dir="ltr">
</div>

<div class="field">
<label>نوع الفعالية</label>
<select name="event_type">
<option value="">اختر النوع</option>
<option value="مهرجان">مهرجان</option>
<option value="بطولة">بطولة</option>
<option value="سباق">سباق</option>
<option value="معرض">معرض</option>
<option value="عرض خيول">عرض خيول</option>
<option value="فعالية أخرى">فعالية أخرى</option>
</select>
</div>

<div class="field">
<label>المكان</label>
<input name="location" maxlength="250">
</div>

<div class="field">
<label>تاريخ البداية *</label>
<input type="date" name="start_date" id="startDate" required>
</div>

<div class="field">
<label>تاريخ النهاية</label>
<input type="date" name="end_date" id="endDate">
</div>

<div class="field full">
<label>الخيول المشاركة *</label>

<div class="horses-box">

<input
type="text"
id="horseSearch"
class="horse-search"
placeholder="اكتب اسم الخيل أو الاسم الإنكليزي أو رقم الوشم..."
autocomplete="off"
>

<div class="search-hint">
اكتب حرفين على الأقل. يتم جلب أول 50 نتيجة فقط حتى تبقى الصفحة سريعة مع عدد كبير من الخيول.
</div>

<div class="horse-list" id="horseList">
<div class="horse-empty">
ابدأ بالبحث لاختيار الخيول المشاركة.
</div>
</div>

<div class="selected-section">
    <div class="selected-head">
        <strong>الخيول المختارة</strong>
        <span class="selected-count" id="selectedCount">0</span>
    </div>

    <div class="selected-list" id="selectedList">
        <div class="selected-empty">
            لم يتم اختيار أي خيل بعد.
        </div>
    </div>

    <div id="selectedInputs"></div>
</div>

</div>
</div>

<div class="field full">
<label>ملاحظات</label>
<textarea name="notes"></textarea>
</div>

</div>

<div class="actions">
<button type="submit" class="save" id="saveBtn">
حفظ الفعالية
</button>
</div>

</form>

</div>
</section>

</main>
</div>

</div><!-- events-content -->
<script src="<?= BASE_URL ?>/events/js/create_event.js"></script>
</body>
</html>
