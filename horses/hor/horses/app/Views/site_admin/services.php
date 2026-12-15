<?php
renderWebsiteAdminHead('خدمات المديرية');

require $sidebarFile;

?>

<main class="site-admin-main">

    <div class="page-head">

        <div>
            <h1>خدمات المديرية</h1>
        </div>

        <a
            class="btn-admin"
            href="<?= BASE_URL ?>/site_admin/service_form"
        >إضافة خدمة</a>

    </div>

    <?php if ($message): ?>

        <div class="alert success"><?= we($message) ?></div>

    <?php endif; ?>

    <?php if ($error): ?>

        <div class="alert error"><?= we($error) ?></div>

    <?php endif; ?>

    <div class="panel">

        <div class="table-wrap">

            <?php if (!$services): ?>

                <div class="empty-admin">لا توجد خدمات بعد.</div>

            <?php else: ?>

                <table class="admin-table">

                    <thead>

                        <tr>
                            <th>الخدمة</th>
                            <th>الرابط</th>
                            <th>الترتيب</th>
                            <th>الحالة</th>
                            <th>آخر تعديل</th>
                            <th>الإجراءات</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($services as $service): ?>

                            <tr>

                                <td>
                                    <strong><?= we($service['title']) ?></strong>
                                </td>

                                <td dir="ltr">/services/<?= we($service['slug']) ?></td>

                                <td><?= (int) $service['sort_order'] ?></td>

                                <td>

                                    <span class="badge <?= $service['status'] === 'PUBLISHED' ? 'published' : '' ?>"><?= $service['status'] === 'PUBLISHED' ? 'منشورة' : 'مسودة' ?></span>

                                </td>

                                <td><?= we($service['updated_at']) ?></td>

                                <td>

                                    <div class="actions">

                                        <a
                                            class="action-link"
                                            href="<?= BASE_URL ?>/site_admin/service_form?id=<?= (int) $service['id'] ?>"
                                        >تعديل</a>

                                        <a
                                            class="action-link"
                                            href="/services/<?= we($service['slug']) ?>"
                                            target="_blank"
                                        >معاينة</a>

                                        <form method="post">

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= we(websiteAdminCsrf()) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $service['id'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="toggle"
                                            >

                                            <button
                                                class="action-btn"
                                                type="submit"
                                            ><?= $service['status'] === 'PUBLISHED' ? 'إلغاء النشر' : 'نشر' ?></button>

                                        </form>

                                        <form
                                            method="post"
                                            data-confirm="هل تريد حذف الخدمة نهائياً؟"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= we(websiteAdminCsrf()) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $service['id'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="delete"
                                            >

                                            <button
                                                class="action-btn danger"
                                                type="submit"
                                            >حذف</button>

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
