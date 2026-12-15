<?php
$e = static function (?string $value): string {return htmlspecialchars($value??'',ENT_QUOTES,'UTF-8');};
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>تغيير كلمة المرور</title>
 <link rel="icon" type="image/jpeg" href="<?= BASE_URL ?>/photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="<?= BASE_URL ?>/photo/logo.jpeg">
    
<link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
>

<link rel="stylesheet" href="<?= BASE_URL ?>/css/change_password.css">
</head>

<body>

<div class="app-layout">

<?php require $sidebarFile; ?>

<main class="page password-content">

    <header class="head">
        <h1>تغيير كلمة المرور</h1>
        <p>
            أدخل كلمة المرور الحالية ثم اختر كلمة مرور جديدة للحساب.
        </p>
    </header>

    <?php if ($message !== ''): ?>
        <div class="alert <?= $e($messageType) ?>">
            <?= $e($message) ?>
        </div>
    <?php endif; ?>

    <section class="card">

        <form method="post" autocomplete="off">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e((string)$_SESSION['csrf_token']) ?>"
            >

            <div class="field">
                <label>كلمة المرور الحالية</label>
                <input
                    type="password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <div class="field">
                <label>كلمة المرور الجديدة</label>
                <input
                    type="password"
                    name="new_password"
                    minlength="12"
                    required
                    autocomplete="new-password"
                >
                <div class="note">
                    يجب أن تكون 12 حرفاً على الأقل.
                </div>
            </div>

            <div class="field">
                <label>تأكيد كلمة المرور الجديدة</label>
                <input
                    type="password"
                    name="confirm_password"
                    minlength="12"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="btn">
                حفظ كلمة المرور الجديدة
            </button>

        </form>

    </section>

</main>

</div>

</body>
</html>
