<?php
renderWebsiteAdminHead($id ? 'تعديل خدمة' : 'إضافة خدمة');

require $sidebarFile;

?>

<main class="site-admin-main">

    <div class="page-head">

        <div>

            <h1><?= $id ? 'تعديل الخدمة' : 'إضافة خدمة جديدة' ?>
            </h1>

        </div>

        <a
            class="btn-admin light"
            href="<?= BASE_URL ?>/site_admin/services"
        >رجوع</a>

    </div>

    <?php if ($error): ?>

        <div class="alert error"><?= we($error) ?></div>

    <?php endif; ?>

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

                <div class="field full">

                    <label>اسم الخدمة *</label>

                    <input
                        name="title"
                        maxlength="220"
                        required
                        value="<?= we((string) $service['title']) ?>"
                    >

                </div>

                <div class="field full">

                    <label>الوصف المختصر</label>

                    <textarea
                        name="short_description"
                        data-page-style="service_form-local-style-1"
                    ><?= we((string) $service['short_description']) ?></textarea>

                </div>

            </div>

            <div class="field full">

                <label>نبذة كاملة عن الخدمة *</label>

                <textarea
                    name="content"
                    required
                ><?= we((string) $service['content']) ?></textarea>

            </div>

            <div class="field full">

                <label>المستفيدون من الخدمة</label>

                <textarea
                    name="beneficiaries"
                ><?= we((string) $service['beneficiaries']) ?></textarea>

            </div>

            <div class="field">

                <label>الشروط والمتطلبات</label>

                <textarea
                    name="requirements"
                    placeholder="كل شرط في سطر مستقل"
                ><?= we((string) $service['requirements']) ?></textarea>

            </div>

            <div class="field">

                <label>الوثائق المطلوبة</label>

                <textarea
                    name="documents"
                    placeholder="كل وثيقة في سطر مستقل"
                ><?= we((string) $service['documents']) ?></textarea>

            </div>

            <div class="field full">

                <label>خطوات الحصول على الخدمة</label>

                <textarea
                    name="steps"
                    placeholder="كل خطوة في سطر مستقل"
                ><?= we((string) $service['steps']) ?></textarea>

            </div>

            <div class="field">

                <label>المدة المتوقعة</label>

                <input
                    name="duration_text"
                    value="<?= we((string) $service['duration_text']) ?>"
                    placeholder="مثال: 3 أيام عمل"
                >

            </div>

            <div class="field">

                <label>الرسوم</label>

                <input
                    name="fees_text"
                    value="<?= we((string) $service['fees_text']) ?>"
                    placeholder="مثال: وفق التعرفة النافذة"
                >

            </div>

            <div class="field full">

                <label>ملاحظات</label>

                <textarea
                    name="notes"
                ><?= we((string) $service['notes']) ?></textarea>

            </div>

            <div class="field">

                <label>رمز / أيقونة بسيطة</label>

                <input
                    name="icon"
                    maxlength="80"
                    value="<?= we((string) $service['icon']) ?>"
                    placeholder="◈"
                >

            </div>

            <div class="field">

                <label>صورة الخدمة</label>

                <input
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                >

                <?php if (!empty($service['image_url'])): ?>

                    <img
                        class="current-image"
                        src="/<?= we((string) $service['image_url']) ?>"
                        alt=""
                    >

                <?php endif; ?>

                <div class="field-help">تُستخدم تلقائياً أيضاً كصورة المشاركة للخدمة.</div>

            </div>

            <div class="field">

                <label>ترتيب الظهور</label>

                <input
                    type="number"
                    name="sort_order"
                    value="<?= (int) $service['sort_order'] ?>"
                >

            </div>

            <div class="field">

                <label>الحالة</label>

                <select name="status">

                    <option
                        value="DRAFT"
                        <?= $service['status'] === 'DRAFT' ? 'selected' : '' ?>
                    >مسودة</option>

                    <option
                        value="PUBLISHED"
                        <?= $service['status'] === 'PUBLISHED' ? 'selected' : '' ?>
                    >منشورة</option>

                </select>

            </div>

            <?php if ($id > 0 && !empty($service['slug'])): ?>

                <div class="field full">

                    <label>الرابط العام</label>

                    <input
                        dir="ltr"
                        readonly
                        value="/services/<?= we((string) $service['slug']) ?>"
                    >

                    <div class="field-help">تم إنشاؤه تلقائياً ويحافظ النظام عليه عند تعديل اسم الخدمة.</div>

                </div>

            <?php endif; ?>

        </div>

        <div class="form-actions">

            <button
                class="btn-admin"
                type="submit"
            >حفظ الخدمة</button>

            <a
                class="btn-admin light"
                href="<?= BASE_URL ?>/site_admin/services"
            >إلغاء</a>

        </div>

    </div>

    </form>

</main>

<?php renderWebsiteAdminFooter(); ?>
