<?php
renderWebsiteAdminHead(
    $id
        ? 'تعديل خبر / مقال'
        : 'إضافة خبر / مقال'
);

require $sidebarFile;

?>

<main class="site-admin-main">

    <!-- Page Header -->
    <div class="page-head">

        <div>
            <h1>
                <?= $id
                    ? 'تعديل الخبر / المقال'
                    : 'إضافة خبر / مقال'
                ?>
            </h1>
        </div>

        <a
            class="btn-admin light"
            href="<?= BASE_URL ?>/site_admin/articles"
        >
            رجوع
        </a>

    </div>


    <!-- Error Message -->
    <?php if ($error): ?>

        <div class="alert error">
            <?= we($error) ?>
        </div>

    <?php endif; ?>


    <!-- Article Form -->
    <form
        method="post"
        enctype="multipart/form-data"
        class="panel"
    >

        <div class="panel-body">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= we(websiteAdminCsrf()) ?>"
            >

            <input
                type="hidden"
                name="id"
                value="<?= $id ?>"
            >


            <div class="form-grid">

                <!-- Type -->
                <div class="field">

                    <label for="type">
                        النوع
                    </label>

                    <select
                        id="type"
                        name="type"
                    >
                        <option
                            value="NEWS"
                            <?= $article['type'] === 'NEWS'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            خبر
                        </option>

                        <option
                            value="ARTICLE"
                            <?= $article['type'] === 'ARTICLE'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            مقال
                        </option>
                    </select>

                </div>


                <!-- Status -->
                <div class="field">

                    <label for="status">
                        الحالة
                    </label>

                    <select
                        id="status"
                        name="status"
                    >
                        <option
                            value="DRAFT"
                            <?= $article['status'] === 'DRAFT'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            مسودة
                        </option>

                        <option
                            value="PUBLISHED"
                            <?= $article['status'] === 'PUBLISHED'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            منشور
                        </option>
                    </select>

                </div>


                <!-- Main Title -->
                <div class="field full">

                    <label for="main_title">
                        العنوان الرئيسي *
                    </label>

                    <input
                        id="main_title"
                        type="text"
                        name="main_title"
                        maxlength="220"
                        required
                        value="<?= we(
                            (string) $article['main_title']
                        ) ?>"
                    >

                </div>


                <!-- Subtitle -->
                <div class="field full">

                    <label for="subtitle">
                        العنوان الفرعي
                    </label>

                    <textarea
                        id="subtitle"
                        name="subtitle"
                        data-page-style="article_form-local-style-1"
                    ><?= we(
                        (string) $article['subtitle']
                    ) ?></textarea>

                    <!--<div class="field-help">-->
                    <!--    يُستخدم تلقائياً كوصف لمحركات البحث.-->
                    <!--    إذا ترك فارغاً يؤخذ وصف مناسب من بداية الموضوع.-->
                    <!--</div>-->

                </div>


                <!-- Content -->
                <div class="field full">

                    <label for="content">
                        الموضوع *
                    </label>

                    <textarea
                        id="content"
                        name="content"
                        required
                        data-page-style="article_form-local-style-2"
                    ><?= we(
                        (string) $article['content']
                    ) ?></textarea>

                </div>


                <!-- Image -->
                <div class="field">

                    <label for="image">
                        صورة الخبر / المقال
                    </label>

                    <input
                        id="image"
                        type="file"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <?php if (!empty($article['image_url'])): ?>

                        <img
                            class="current-image"
                            src="/<?= we(
                                (string) $article['image_url']
                            ) ?>"
                            alt=""
                        >

                    <?php endif; ?>

                    <div class="field-help">
                        تُستخدم الصورة تلقائياً أيضاً عند مشاركة الرابط
                        على الشبكات الاجتماعية.
                    </div>

                </div>


                <!-- Published Date -->
                <div class="field">

                    <label for="published_at">
                        تاريخ النشر
                    </label>

                    <input
                        id="published_at"
                        type="datetime-local"
                        name="published_at"
                        value="<?= we($publishedInput) ?>"
                    >

                    <div class="field-help">
                        إذا اخترت منشوراً وتركت التاريخ فارغاً
                        سيتم استخدام الوقت الحالي.
                    </div>

                </div>


                <!-- Public URL -->
                <?php if ($id > 0 && !empty($article['slug'])): ?>

                    <div class="field full">

                        <label for="public_url">
                            الرابط العام
                        </label>

                        <input
                            id="public_url"
                            type="text"
                            dir="ltr"
                            readonly
                            value="/articles/<?= we(
                                (string) $article['slug']
                            ) ?>"
                        >

                        <div class="field-help">
                            تم إنشاؤه تلقائياً ويحافظ النظام عليه عند تعديل
                            العنوان حتى لا تنكسر الروابط القديمة.
                        </div>

                    </div>

                <?php endif; ?>

            </div>


            <!-- Form Actions -->
            <div class="form-actions">

                <button
                    class="btn-admin"
                    type="submit"
                >
                    حفظ
                </button>

                <a
                    class="btn-admin light"
                    href="<?= BASE_URL ?>/site_admin/articles"
                >
                    إلغاء
                </a>

            </div>

        </div>

    </form>

</main>

<?php

renderWebsiteAdminFooter();

?>
