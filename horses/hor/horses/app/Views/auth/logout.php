<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الخروج</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL.'/css/logout.css?v=1', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body class="logout-page">
    <main class="logout-card" aria-labelledby="logout-title">
        <div class="logout-symbol" aria-hidden="true"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5M15 12H3M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/></svg></div>
        <p class="logout-brand">نظام إدارة الخيول</p>
        <h1 id="logout-title">تسجيل الخروج</h1>
        <p class="logout-description">هل أنت متأكد من رغبتك في تسجيل الخروج من النظام؟</p>
        <form method="post" action="<?= htmlspecialchars(BASE_URL.'/logout',ENT_QUOTES,'UTF-8') ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token,ENT_QUOTES,'UTF-8') ?>">
            <div class="logout-actions">
                <button type="submit">تأكيد الخروج</button>
                <a href="<?= htmlspecialchars(BASE_URL.'/dashboard',ENT_QUOTES,'UTF-8') ?>">إلغاء</a>
            </div>
        </form>
    </main>
</body>
</html>
