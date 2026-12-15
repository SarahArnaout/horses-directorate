<?php
renderWebsiteAdminHead('أماكن المديرية');
require $sidebarFile;
?>

<main class="site-admin-main">

    <div class="page-head">
        <div>
            <h1>أماكن المديرية</h1>
         
        </div>

        <a
            class="btn-admin"
            href="<?= BASE_URL ?>/site_admin/location_form"
        >
            إضافة مكان
        </a>
    </div>

    <?php if ($message): ?>
        <div class="alert success"><?= we($message) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?= we($error) ?></div>
    <?php endif; ?>


    <div class="panel">
        <div class="table-wrap">

            <?php if (!$locations): ?>

                <div class="empty-admin">
                    لا توجد أماكن مضافة حتى الآن.
                </div>

            <?php else: ?>

                <table class="admin-table">
                    <thead>
                    <tr>
                        <th>المحافظة</th>
                        <th>المكان</th>
                        <th>المشرف</th>
                        <th>رقم التواصل</th>
                        <th>الترتيب</th>
                        <th>الحالة</th>
                        <th>آخر تعديل</th>
                        <th>الإجراءات</th>
                    </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($locations as $location): ?>
                        <tr>

                            <td>
                                <strong>
                                    <?= we($location['governorate_name']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= we($location['place_name']) ?>
                            </td>

                            <td>
                                <?= we($location['supervisor_name']) ?>
                            </td>

                            <td dir="ltr">
                                <?= we($location['phone']) ?>
                            </td>

                            <td>
                                <?= (int)$location['sort_order'] ?>
                            </td>

                            <td>
                                <span
                                    class="badge <?= $location['status'] === 'PUBLISHED' ? 'published' : '' ?>"
                                >
                                    <?= $location['status'] === 'PUBLISHED'
                                        ? 'منشور'
                                        : 'مسودة'
                                    ?>
                                </span>
                            </td>

                            <td>
                                <?= we($location['updated_at']) ?>
                            </td>

                            <td>
                                <div class="actions">

                                    <a
                                        class="action-link"
                                        href="<?= BASE_URL ?>/site_admin/location_form?id=<?= (int)$location['id'] ?>"
                                    >
                                        تعديل
                                    </a>

                                    <a
                                        class="action-link"
                                        href="/locations"
                                        target="_blank"
                                    >
                                        معاينة
                                    </a>

                                    <form method="post">
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= we(websiteAdminCsrf()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$location['id'] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="toggle"
                                        >

                                        <button
                                            class="action-btn"
                                            type="submit"
                                        >
                                            <?= $location['status'] === 'PUBLISHED'
                                                ? 'إلغاء النشر'
                                                : 'نشر'
                                            ?>
                                        </button>
                                    </form>

                                    <form
                                        method="post"
                                        data-confirm="هل تريد حذف هذا المكان نهائياً؟"
                                    >
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= we(websiteAdminCsrf()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$location['id'] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="delete"
                                        >

                                        <button
                                            class="action-btn danger"
                                            type="submit"
                                        >
                                            حذف
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    <?php endforeach; ?>

                    </tbody>
                </table>

            <?php endif; ?>

        </div>
    </div>

</main>

<?php renderWebsiteAdminFooter(); ?>
