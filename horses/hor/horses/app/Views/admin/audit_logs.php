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

    <title>سجل التعديلات</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="css/audit_logs.css">
</head>

<body>

<div class="app-layout">

    <?php require $sidebarFile; ?>

    <main class="admin-page">

        <!-- Page Header -->
        <header class="head">
            <div>
                <h1>سجل التعديلات</h1>
            </div>
        </header>


        <!-- Filters -->
        <section class="card">

            <form class="filters" method="get">

                <input
                    type="text"
                    name="q"
                    value="<?= e($search) ?>"
                    placeholder="بحث بالعملية أو المستخدم أو رقم الخيل"
                >

                <select name="user_id">
                    <option value="0">
                        كل المستخدمين
                    </option>

                    <?php foreach ($users as $user): ?>
                        <option
                            value="<?= (int) $user['id'] ?>"
                            <?= $userId === (int) $user['id'] ? 'selected' : '' ?>
                        >
                            <?= e(
                                $user['full_name']
                                . ' - '
                                . $user['username']
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input
                    type="date"
                    name="date_from"
                    value="<?= e($dateFrom) ?>"
                >

                <input
                    type="date"
                    name="date_to"
                    value="<?= e($dateTo) ?>"
                >

                <button
                    type="submit"
                    class="btn btn-main"
                >
                    بحث
                </button>

                <a
                    class="btn btn-soft"
                    href="<?= BASE_URL ?>/admin/audit_logs"
                >
                    إلغاء
                </a>

            </form>

        </section>


        <!-- Audit Logs -->
        <section class="card">

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>المستخدم</th>
                            <th>العملية</th>
                            <th>النوع</th>
                            <!--<th>رقم العنصر</th>-->
                            <th>الخيل</th>
                            <!--<th>قبل</th>-->
                            <!--<th>بعد</th>-->
                            <!--<th>IP</th>-->
                            <th>التاريخ</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($rows as $row): ?>

                        <?php
                        $userLabel = $row['user_name'] ?: 'النظام';

                        if (!empty($row['username'])) {
                            $userLabel .= ' (' . $row['username'] . ')';
                        }
                        ?>

                        <tr>

                            <td>
                                <?= (int) $row['id'] ?>
                            </td>

                            <td>
                                <?= e($userLabel) ?>
                            </td>

                            <td>
                                <?= e($row['action']) ?>
                            </td>

                            <td>
                                <?= e($row['entity_type']) ?>
                            </td>

                            <!--<td>-->
                            <!--    <?= e((string) ($row['entity_id'] ?? '—')) ?>-->
                            <!--</td>-->

                            <td>
                                <?= e((string) ($row['horse_id'] ?? '—')) ?>
                            </td>

                            <!--<td>-->
                            <!--    <details class="details">-->
                            <!--        <summary>عرض</summary>-->

                            <!--        <pre><?= e(pretty($row['old_values'])) ?></pre>-->
                            <!--    </details>-->
                            <!--</td>-->

                            <!--<td>-->
                            <!--    <details class="details">-->
                            <!--        <summary>عرض</summary>-->

                            <!--        <pre><?= e(pretty($row['new_values'])) ?></pre>-->
                            <!--    </details>-->
                            <!--</td>-->

                            <!--<td>-->
                            <!--    <?= e($row['ip_address'] ?: '—') ?>-->
                            <!--</td>-->

                            <td>
                                <?= e($row['created_at']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>


                    <?php if (!$rows): ?>

                        <tr>
                            <td
                                colspan="10"
                                class="empty-row"
                            >
                                لا توجد عمليات.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>


            <!-- Pagination -->
            <?php if ($pages > 1): ?>

                <div class="pagination">

                    <?php if ($page > 1): ?>
                        <a href="<?= e(pageUrl($page - 1)) ?>">
                            السابق
                        </a>
                    <?php endif; ?>


                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage   = min($pages, $page + 2);
                    ?>

                    <?php for ($p = $startPage; $p <= $endPage; $p++): ?>

                        <a
                            class="<?= $p === $page ? 'current' : '' ?>"
                            href="<?= e(pageUrl($p)) ?>"
                        >
                            <?= $p ?>
                        </a>

                    <?php endfor; ?>


                    <?php if ($page < $pages): ?>
                        <a href="<?= e(pageUrl($page + 1)) ?>">
                            التالي
                        </a>
                    <?php endif; ?>

                </div>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>