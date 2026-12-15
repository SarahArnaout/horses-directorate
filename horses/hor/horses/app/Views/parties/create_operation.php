<!doctype html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>إضافة عملية استيراد / تصدير</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/parties/css/create_operation.css">
</head>
<body>
<div class="app-layout">
<?php require $sidebarFile; ?>
<main class="page">

<header class="head"><h1>إضافة عملية استيراد / تصدير</h1></header>

<?php if ($message): ?>
<div class="alert <?= e($messageType) ?>"><?= e($message) ?></div>
<?php endif; ?>

<section class="card">
<div class="card-head"><h2>بيانات العملية</h2></div>
<div class="body">
<form method="POST" id="operationForm">
<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

<div class="grid">
    <div class="field">
        <label>نوع العملية *</label>
        <select name="operation_type" id="operationType" required>
            <option value="">اختر</option>
            <option value="IMPORT">استيراد</option>
            <option value="EXPORT">تصدير</option>
        </select>
    </div>

    <div class="field">
        <label id="partyLabel">المستورد / المصدر *</label>
        <select name="party_id" id="partyId" required>
            <option value="">اختر أولاً نوع العملية</option>
            <?php foreach ($parties as $party): ?>
                <option
                    value="<?= (int)$party['id'] ?>"
                    data-type="<?= e($party['party_type']) ?>"
                    hidden
                >
                    <?= e($party['arabic_name']) ?>
                    <?= !empty($party['english_name']) ? ' - ' . e($party['english_name']) : '' ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="field">
        <label id="counterpartyLabel">اسم الطرف الخارجي *</label>
        <input type="text" name="counterparty_name" required>
    </div>

    <div class="field">
        <label>البلد *</label>
        <select name="country_code" required>
            <option value="">اختر البلد</option>
            <?php foreach ($countries as $code => $name): ?>
                <option value="<?= e($code) ?>"><?= e($name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="field">
        <label>تاريخ العملية *</label>
        <input type="date" name="operation_date" required>
    </div>

    <div class="field full">
        <label>اختيار الخيول *</label>

        <div class="horses-box">

            <input
                type="text"
                id="horseSearch"
                class="horse-search"
                placeholder="ابحث باسم الخيل أو رقم العينة أو رقم الوشم..."
                autocomplete="off"
            >

            <div class="search-hint">
                اكتب حرفين على الأقل. يتم جلب أول 50 نتيجة فقط حتى تبقى الصفحة سريعة مع عدد كبير من الخيول.
            </div>

            <div
                class="horse-list"
                id="horseList"
            >
                <div class="horse-empty">
                    ابدأ بالبحث لاختيار الخيول.
                </div>
            </div>

            <div class="selected-section">

                <div class="selected-head">
                    <strong>الخيول المختارة</strong>
                    <span
                        class="selected-count"
                        id="selectedCount"
                    >
                        0
                    </span>
                </div>

                <div
                    class="selected-list"
                    id="selectedList"
                >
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
    <button class="save" type="submit">حفظ العملية</button>
</div>
</form>
</div>
</section>
</main>
</div>

<script src="<?= BASE_URL ?>/parties/js/create_operation.js"></script>
</body>
</html>
