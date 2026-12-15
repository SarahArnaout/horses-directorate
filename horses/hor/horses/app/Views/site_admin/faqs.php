<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأسئلة الشائعة | إدارة الموقع</title>
 <link rel="icon" type="image/jpeg" href="/photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="/photo/logo.jpeg">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE_URL ?>/site_admin/css/faqs.css">
    <script src="<?= BASE_URL ?>/site_admin/js/site_admin.js" defer></script>
</head>

<body>

<?php if (is_file($sidebarPath)): ?>
    <?php require $sidebarPath; ?>
<?php endif; ?>

<main class="faq-admin-page">
    <div class="faq-admin-shell">

        <header class="faq-admin-head">
            <div>
                <!--<span>إدارة محتوى الموقع</span>-->
                <h1>الأسئلة الشائعة</h1>
            </div>
        </header>

        <?php if ($message !== ''): ?>
            <div class="faq-admin-message <?= $messageType === 'error' ? 'error' : 'success' ?>">
                <?= faqE($message) ?>
            </div>
        <?php endif; ?>

        <div class="faq-admin-grid">

            <section class="faq-admin-card faq-admin-form">
                <h2><?= $editFaq ? 'تعديل السؤال' : 'إضافة سؤال جديد' ?></h2>
                

                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= faqE($csrfToken) ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?= (int)($editFaq['id'] ?? 0) ?>">

                    <div class="faq-admin-field">
                        <label for="faqQuestion">السؤال</label>
                        <input
                            id="faqQuestion"
                            name="question"
                            maxlength="500"
                            required
                            value="<?= faqE($editFaq['question'] ?? '') ?>"
                            placeholder="مثال: كيف يمكن تسجيل خيل جديد؟"
                        >
                    </div>

                    <div class="faq-admin-field">
                        <label for="faqAnswer">الإجابة</label>
                        <textarea
                            id="faqAnswer"
                            name="answer"
                            required
                            placeholder="اكتب الإجابة بشكل واضح ومختصر..."
                        ><?= faqE($editFaq['answer'] ?? '') ?></textarea>
                    </div>

                    <div class="faq-admin-row">
                        <div class="faq-admin-field">
                            <label for="faqStatus">الحالة</label>
                            <select id="faqStatus" name="status">
                                <option
                                    value="PUBLISHED"
                                    <?= (($editFaq['status'] ?? '') === 'PUBLISHED') ? 'selected' : '' ?>
                                >
                                    منشور
                                </option>
                                <option
                                    value="DRAFT"
                                    <?= (($editFaq['status'] ?? 'DRAFT') === 'DRAFT') ? 'selected' : '' ?>
                                >
                                    مسودة
                                </option>
                            </select>
                        </div>

                        <div class="faq-admin-field">
                            <label for="faqOrder">ترتيب الظهور</label>
                            <input
                                id="faqOrder"
                                name="sort_order"
                                type="number"
                                min="0"
                                value="<?= (int)($editFaq['sort_order'] ?? 0) ?>"
                            >
                        </div>
                    </div>

                    <div class="faq-admin-actions">
                        <button class="faq-admin-save" type="submit">
                            <?= $editFaq ? 'حفظ التعديل' : 'إضافة السؤال' ?>
                        </button>

                        <?php if ($editFaq): ?>
                            <a class="faq-admin-cancel" href="faqs">
                                إلغاء
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </section>

            <section class="faq-admin-card faq-admin-list">
                <div class="faq-admin-list-head">
                    <h2>الأسئلة المضافة</h2>
                    <span class="faq-admin-count"><?= count($faqs) ?></span>
                </div>

                <?php if (!$faqs): ?>
                    <div class="faq-admin-empty">
                        لم تتم إضافة أسئلة بعد.
                    </div>
                <?php else: ?>
                    <?php foreach ($faqs as $faq): ?>
                        <article class="faq-admin-item">
                            <div class="faq-admin-item-top">
                                <div>
                                    <h3><?= faqE($faq['question']) ?></h3>
                                    <p><?= faqE($faq['answer']) ?></p>
                                </div>

                                <span class="faq-admin-status <?= $faq['status'] === 'PUBLISHED' ? 'published' : 'draft' ?>">
                                    <?= $faq['status'] === 'PUBLISHED' ? 'منشور' : 'مسودة' ?>
                                </span>
                            </div>

                            <div class="faq-admin-item-bottom">
                                <span class="faq-admin-order">
                                    ترتيب: <?= (int)$faq['sort_order'] ?>
                                </span>

                                <div class="faq-admin-item-actions">
                                    <a
                                        class="faq-admin-edit"
                                        href="faqs?edit=<?= (int)$faq['id'] ?>"
                                    >
                                        تعديل
                                    </a>

                                    <form method="post">
                                        <input type="hidden" name="csrf_token" value="<?= faqE($csrfToken) ?>">
                                        <input type="hidden" name="action" value="toggle">
                                        <input type="hidden" name="id" value="<?= (int)$faq['id'] ?>">

                                        <button class="faq-admin-toggle" type="submit">
                                            <?= $faq['status'] === 'PUBLISHED' ? 'إلغاء النشر' : 'نشر' ?>
                                        </button>
                                    </form>

                                    <form
                                        method="post"
                                        data-confirm="هل تريد حذف هذا السؤال؟"
                                    >
                                        <input type="hidden" name="csrf_token" value="<?= faqE($csrfToken) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int)$faq['id'] ?>">

                                        <button class="faq-admin-delete" type="submit">
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

        </div>
    </div>
</main>

</body>
</html>
