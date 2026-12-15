<?php
renderWebsiteAdminHead('الأخبار والمقالات');

require $sidebarFile;

?>

<main class="site-admin-main">

    <div class="page-head">

        <div>
            <h1>الأخبار والمقالات</h1>
        </div>

        <a
            class="btn-admin"
            href="<?= BASE_URL ?>/site_admin/article_form"
        >إضافة خبر / مقال</a>

    </div>

    <?php if ($message): ?>

        <div class="alert success"><?= we($message) ?></div>

    <?php endif; ?>

    <?php if ($error): ?>

        <div class="alert error"><?= we($error) ?></div>

    <?php endif; ?>

    <div class="panel">

        <div class="table-wrap">

            <?php if (!$articles): ?>

                <div class="empty-admin">لا توجد أخبار أو مقالات بعد.</div>

            <?php else: ?>

                <table class="admin-table">

                    <thead>

                        <tr>
                            <th>العنوان</th>
                            <th>النوع</th>
                            <th>الحالة</th>
                            <th>تاريخ النشر</th>
                            <th>الإجراءات</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($articles as $article): ?>

                            <tr>

                                <td>

                                    <strong><?= we($article['main_title']) ?></strong><div
                                        data-page-style="articles-local-style-1"
                                        dir="ltr"
                                    >/articles/<?= we($article['slug']) ?></div>

                                </td>

                                <td><?= $article['type'] === 'NEWS' ? 'خبر' : 'مقال' ?></td>

                                <td>

                                    <span class="badge <?= $article['status'] === 'PUBLISHED' ? 'published' : '' ?>"><?= $article['status'] === 'PUBLISHED' ? 'منشور' : 'مسودة' ?></span>

                                </td>

                                <td><?= we($article['published_at'] ?: '—') ?></td>

                                <td>

                                    <div class="actions">

                                        <a
                                            class="action-link"
                                            href="<?= BASE_URL ?>/site_admin/article_form?id=<?= (int) $article['id'] ?>"
                                        >تعديل</a>

                                        <a
                                            class="action-link"
                                            href="/articles/<?= we($article['slug']) ?>"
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
                                                value="<?= (int) $article['id'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="toggle"
                                            >

                                            <button
                                                class="action-btn"
                                                type="submit"
                                            ><?= $article['status'] === 'PUBLISHED' ? 'إلغاء النشر' : 'نشر' ?></button>

                                        </form>

                                        <form
                                            method="post"
                                            data-confirm="هل تريد حذف هذا الخبر/المقال نهائياً؟"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= we(websiteAdminCsrf()) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $article['id'] ?>"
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
