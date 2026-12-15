<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الخيول | تسجيل الدخول</title>

    <link rel="icon" type="image/jpeg" href="<?= BASE_URL ?>/photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="<?= BASE_URL ?>/photo/logo.jpeg">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/login.css">
</head>
<body>

<div class="page-shell">

    <div class="page-overlay"></div>

    <main class="auth-wrapper">

        <section class="auth-card">

            <div class="mini-brand">
                <span class="mini-logo">H</span>
                <div>
                    <strong>نظام إدارة الخيول</strong>
                    <small>Horse Management System</small>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <div class="tabs">
                <button type="button" class="tab-btn <?= $openTab === 'loginForm' ? 'active' : '' ?>"  data-target="loginForm" >
                    تسجيل الدخول
                </button>

                <button type="button"  class="tab-btn <?= $openTab === 'registerForm' ? 'active' : '' ?>"  data-target="registerForm" >
                    إنشاء حساب
                </button>
            </div>

            <div class="forms-stage">

                <!-- LOGIN -->
                <form id="loginForm" class="auth-form <?= $openTab === 'loginForm' ? 'active' : '' ?>" action="<?= BASE_URL ?>/auth" method="POST" autocomplete="on" >
                    <input type="hidden" name="action" value="login">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                    <div class="form-heading">
                        <h1>مرحباً بعودتك</h1>
                        <!--<p>أدخل بيانات حسابك للوصول إلى النظام.</p>-->
                    </div>

                    <div class="field">

                    <label for="login_username">  اسم المستخدم </label>

                <input
                    id="login_username"
                    name="username"
                    type="text"
                    required
                    maxlength="80"
                    autocomplete="username"
                    placeholder="">

            </div>

                    <div class="field">
                        <label for="login_password">كلمة المرور</label>

                        <div class="password-field">
                            <input
                                id="login_password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder=""
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                aria-label="إظهار كلمة المرور"
                            >
                                إظهار
                            </button>
                        </div>
                    </div>

                    <button class="primary-btn" type="submit">
                        دخول إلى النظام
                    </button>
                </form>

                <!-- REGISTER -->
               <!-- REGISTER -->
                <form id="registerForm" class="auth-form <?= $openTab === 'registerForm' ? 'active' : '' ?>" action="<?= BASE_URL ?>/auth" method="POST" autocomplete="on">
                    <input type="hidden" name="action" value="register">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                    <div class="form-heading">
                        <h1>إنشاء حساب جديد</h1>
                    </div>

    <div class="register-grid">

        <!-- الاسم الكامل -->
        <div class="field">
            <label for="full_name">الاسم الكامل</label>
            <input
                id="full_name"
                name="full_name"
                type="text"
                required
                maxlength="150"
                placeholder=" "
            >
        </div>

        <!-- اسم المستخدم -->
        <div class="field">
            <label for="username">اسم المستخدم</label>
            <input
                id="username"
                name="username"
                type="text"
                required
                maxlength="80"
                autocomplete="username"
                placeholder=""
            >
        </div>

        <!-- البريد -->
        <div class="field">
            <label for="email">البريد الإلكتروني</label>
            <input
                id="email"
                name="email"
                type="email"
                required
                maxlength="190"
                autocomplete="email"
                placeholder=""
            >
        </div>

        <!-- الدائرة -->
        <div class="field">
            <label for="role_id">الدائرة</label>

            <select id="role_id" name="role_id" required>
                <option value="">اختر الدائرة</option>

                <?php foreach ($roles as $role): ?>
                    <option value="<?= (int)$role['id'] ?>">
                        <?= htmlspecialchars($role['name_ar'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <!-- كلمة المرور -->
        <div class="field">
            <label for="register_password">كلمة المرور</label>

            <div class="password-field">
                <input
                    id="register_password"
                    name="password"
                    type="password"
                    required
                    minlength="12"
                    autocomplete="new-password"
                    placeholder=""
                >

                <button
                    type="button"
                    class="toggle-password"
                    aria-label="إظهار كلمة المرور"
                >
                    إظهار
                </button>
            </div>
        </div>

        <!-- تأكيد كلمة المرور -->
        <div class="field">
            <label for="confirm_password">تأكيد كلمة المرور</label>

            <input
                id="confirm_password"
                name="confirm_password"
                type="password"
                required
                minlength="12"
                autocomplete="new-password"
                placeholder=" "
            >
        </div>

    </div>

    <button class="primary-btn" type="submit">
        إنشاء الحساب
    </button>

</form>
            </div>
        </section>
    </main>

    <div class="background-title">
        <span>HORSE MANAGEMENT SYSTEM</span>
        <h2>إدارة وتسجيل الخيول</h2>
        <p>نظام مركزي للعينات، التسجيل، الملكية، الوشم والفعاليات.</p>
    </div>

</div>

<div hidden id="index-data" data-v0="<?= htmlspecialchars((string)(json_encode($openTab, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)), ENT_QUOTES, 'UTF-8') ?>"></div>
<script src="<?= BASE_URL ?>/js/login.js"></script>

</body>
</html>