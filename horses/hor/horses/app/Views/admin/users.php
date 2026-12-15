

<!doctype html>
<html lang="ar" dir="rtl">

<head>
 <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>إدارة المستخدمين</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="css/users.css">

<script src="js/admin.js" defer></script>
</head>

<body>

<div class="app-layout">

    <?php require $sidebarFile; ?>

    <main class="admin-page">

        <!-- Header -->
        <header class="head">
            <div>
                <h1>إدارة المستخدمين</h1>
            </div>
        </header>


        <!-- Messages -->
        <?php if ($successMessage): ?>

            <div class="alert alert-success">
                <?= e((string) $successMessage) ?>
            </div>

        <?php endif; ?>


        <?php if ($errorMessage): ?>

            <div class="alert alert-error">
                <?= e((string) $errorMessage) ?>
            </div>

        <?php endif; ?>


        <!-- Statistics -->
        <section class="stats">

            <div class="stat">
                <span>جميع المستخدمين</span>

                <strong>
                    <?= number_format($totalUsers) ?>
                </strong>
            </div>

            <div class="stat">
                <span>بانتظار الموافقة</span>

                <strong>
                    <?= number_format($pendingUsers) ?>
                </strong>
            </div>

            <div class="stat">
                <span>الحسابات الفعالة</span>

                <strong>
                    <?= number_format($activeUsers) ?>
                </strong>
            </div>

        </section>


        <!-- Filters -->
        <section class="card">

            <form
                class="filters"
                method="get"
            >

                <input
                    type="text"
                    name="q"
                    value="<?= e($search) ?>"
                    placeholder="بحث بالاسم أو اسم المستخدم أو البريد"
                >

                <select name="status">

                    <option value="">
                        كل الحالات
                    </option>

                    <option
                        value="pending"
                        <?= $status === 'pending' ? 'selected' : '' ?>
                    >
                        بانتظار الموافقة
                    </option>

                    <option
                        value="active"
                        <?= $status === 'active' ? 'selected' : '' ?>
                    >
                        فعال
                    </option>

                </select>

                <button
                    type="submit"
                    class="btn btn-main"
                >
                    بحث
                </button>

                <a
                    class="btn btn-soft"
                    href="<?= BASE_URL ?>/admin/users"
                >
                    إلغاء الفلاتر
                </a>

            </form>

        </section>


        <!-- Users -->
        <section class="card">

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>اسم المستخدم</th>
                            <th>البريد</th>
                            <th>الصلاحية</th>
                            <th>الحالة</th>
                            <th>آخر دخول</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($users as $user): ?>

                        <?php
                        $isActive = (bool) $user['is_active'];
                        $isCurrentUser =
                            (int) $user['id']
                            === (int) $currentUser['id'];
                        ?>

                        <tr>

                            <td>
                                <?= (int) $user['id'] ?>
                            </td>

                            <td>
                                <?= e($user['full_name']) ?>
                            </td>

                            <td>
                                <?= e($user['username']) ?>
                            </td>

                            <td>
                                <?= e($user['email']) ?>
                            </td>

                            <td>
                                <?= e($user['role_name']) ?>
                            </td>

                            <td>

                                <span
                                    class="
                                        badge
                                        <?= $isActive
                                            ? 'badge-active'
                                            : 'badge-inactive'
                                        ?>
                                    "
                                >
                                    <?= $isActive
                                        ? 'فعال'
                                        : 'بانتظار الموافقة / موقوف'
                                    ?>
                                </span>

                            </td>

                            <td>
                                <?= e(
                                    $user['last_login_at']
                                    ?: '—'
                                ) ?>
                            </td>

                            <td>

                                <form
                                    method="post"
                                    class="actions"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e(
                                            $_SESSION['csrf_token']
                                        ) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="user_id"
                                        value="<?= (int) $user['id'] ?>"
                                    >


                                    <?php if (!$isActive): ?>

                                        <button
                                            type="submit"
                                            class="btn btn-success"
                                            name="action"
                                            value="approve"
                                        >
                                            قبول وتفعيل
                                        </button>

                                    <?php elseif (!$isCurrentUser): ?>

                                        <button
                                            type="submit"
                                            class="btn btn-danger"
                                            name="action"
                                            value="disable"
                                            data-confirm="إيقاف هذا الحساب؟"
                                        >
                                            إيقاف
                                        </button>

                                    <?php endif; ?>


                                    <button
                                        type="submit"
                                        class="btn btn-soft"
                                        name="action"
                                        value="reset_password"
                                        data-confirm="هل تريد إعادة تعيين كلمة مرور هذا المستخدم؟"
                                    >
                                        إعادة كلمة المرور
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>


                    <?php if (!$users): ?>

                        <tr>
                            <td
                                colspan="8"
                                class="empty-row"
                            >
                                لا توجد نتائج.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>