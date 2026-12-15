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

    <title>نشاط المستخدمين</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="css/activity.css">
</head>

<body>

<div class="app-layout">

    <?php require $sidebarFile; ?>

    <main class="admin-page">

        <!-- Header -->
        <header class="head">
            <div>
                <h1>نشاط المستخدمين</h1>
            </div>
        </header>


        <!-- Statistics -->
        <section class="stats">

            <div class="stat">
                <span>عمليات اليوم</span>
                <strong>
                    <?= number_format($todayOperations) ?>
                </strong>
            </div>

            <div class="stat">
                <span>جميع العمليات</span>
                <strong>
                    <?= number_format($totalOperations) ?>
                </strong>
            </div>

            <div class="stat">
                <span>مستخدمون سجلوا الدخول</span>
                <strong>
                    <?= number_format($loggedUsers) ?>
                </strong>
            </div>

        </section>


        <!-- Search -->
        <section class="card">

            <form
                class="filters"
                method="get"
            >

                <input
                    type="text"
                    name="q"
                    value="<?= e($search) ?>"
                    placeholder="بحث عن مستخدم أو صلاحية"
                >

                <button
                    type="submit"
                    class="btn btn-main"
                >
                    بحث
                </button>

                <a
                    class="btn btn-soft"
                    href="<?= BASE_URL ?>/admin/activity"
                >
                    إلغاء
                </a>

            </form>

        </section>


        <!-- Users Activity -->
        <section class="card">

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>المستخدم</th>
                            <th>اسم الدخول</th>
                            <th>الصلاحية</th>
                            <th>الحالة</th>
                            <th>عدد العمليات</th>
                            <th>آخر عملية</th>
                            <th>آخر تسجيل دخول</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($rows as $row): ?>

                        <?php
                        $isActive = (bool) $row['is_active'];

                        $statusClass = $isActive
                            ? 'badge-active'
                            : 'badge-inactive';

                        $statusText = $isActive
                            ? 'فعال'
                            : 'غير فعال';
                        ?>

                        <tr>

                            <td>
                                <?= e($row['full_name']) ?>
                            </td>

                            <td>
                                <?= e($row['username']) ?>
                            </td>

                            <td>
                                <?= e($row['role_name']) ?>
                            </td>

                            <td>
                                <span class="badge <?= $statusClass ?>">
                                    <?= $statusText ?>
                                </span>
                            </td>

                            <td>
                                <?= number_format(
                                    (int) $row['operations_count']
                                ) ?>
                            </td>

                            <td>
                                <?= e($row['last_activity'] ?: '—') ?>
                            </td>

                            <td>
                                <?= e($row['last_login_at'] ?: '—') ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>


                    <?php if (!$rows): ?>

                        <tr>
                            <td
                                colspan="7"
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