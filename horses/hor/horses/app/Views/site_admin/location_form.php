<?php
renderWebsiteAdminHead(
    $id > 0
        ? 'تعديل مكان المديرية'
        : 'إضافة مكان للمديرية'
);

require $sidebarFile;
?>

<main class="site-admin-main">

    <div class="page-head">
        <div>
            <h1>
                <?= $id > 0
                    ? 'تعديل مكان المديرية'
                    : 'إضافة مكان جديد'
                ?>
            </h1>
        </div>

        <a
            class="btn-admin light"
            href="<?= BASE_URL ?>/site_admin/locations"
        >
            رجوع
        </a>
    </div>


    <?php if ($error): ?>
        <div class="alert error">
            <?= we($error) ?>
        </div>
    <?php endif; ?>


    <form method="post">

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


        <div class="panel">
            <div class="panel-body">

                <div class="form-grid">

                    <div class="field">
                        <label for="governorate_id">
                            المحافظة *
                        </label>

                        <select
                            id="governorate_id"
                            name="governorate_id"
                            required
                        >
                            <option value="">
                                اختر المحافظة
                            </option>

                            <?php foreach ($governorates as $gov): ?>
                                <option
                                    value="<?= (int)$gov['id'] ?>"
                                    <?= (int)$location['governorate_id'] === (int)$gov['id']
                                        ? 'selected'
                                        : ''
                                    ?>
                                >
                                    <?= we($gov['name_ar']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>


                    <div class="field">
                        <label for="place_name">
                            اسم المكان *
                        </label>

                        <input
                            id="place_name"
                            name="place_name"
                            maxlength="200"
                            required
                            value="<?= we((string)$location['place_name']) ?>"
                            placeholder="مثال: مكتب مديرية الخيول"
                        >
                    </div>


                    <div class="field">
                        <label for="supervisor_name">
                            اسم المشرف *
                        </label>

                        <input
                            id="supervisor_name"
                            name="supervisor_name"
                            maxlength="200"
                            required
                            value="<?= we((string)$location['supervisor_name']) ?>"
                            placeholder="الاسم الكامل للمشرف"
                        >
                    </div>


                    <div class="field">
                        <label for="phone">
                            رقم التواصل *
                        </label>

                        <input
                            id="phone"
                            name="phone"
                            maxlength="50"
                            required
                            dir="ltr"
                            value="<?= we((string)$location['phone']) ?>"
                            placeholder="09XXXXXXXX"
                        >
                    </div>


                    <div class="field full">
                        <label for="address">
                            العنوان
                        </label>

                        <input
                            id="address"
                            name="address"
                            maxlength="500"
                            value="<?= we((string)$location['address']) ?>"
                            placeholder="مثال: دمشق - منطقة ... - شارع ..."
                        >
                    </div>


                    <div class="field full">
                        <label for="notes">
                            ملاحظات
                        </label>

                        <textarea
                            id="notes"
                            name="notes"
                            placeholder="أي معلومات إضافية يراد عرضها للزائر"
                        ><?= we((string)$location['notes']) ?></textarea>
                    </div>


                    <div class="field">
                        <label for="sort_order">
                            ترتيب الظهور
                        </label>

                        <input
                            id="sort_order"
                            type="number"
                            name="sort_order"
                            min="0"
                            value="<?= (int)$location['sort_order'] ?>"
                        >

                        <div class="field-help">
                            الرقم الأصغر يظهر أولاً.
                        </div>
                    </div>


                    <div class="field">
                        <label for="status">
                            الحالة
                        </label>

                        <select
                            id="status"
                            name="status"
                        >
                            <option
                                value="PUBLISHED"
                                <?= $location['status'] === 'PUBLISHED'
                                    ? 'selected'
                                    : ''
                                ?>
                            >
                                منشور
                            </option>

                            <option
                                value="DRAFT"
                                <?= $location['status'] === 'DRAFT'
                                    ? 'selected'
                                    : ''
                                ?>
                            >
                                مسودة
                            </option>
                        </select>
                    </div>

                </div>


                <div class="form-actions">

                    <button
                        class="btn-admin"
                        type="submit"
                    >
                        حفظ المكان
                    </button>

                    <a
                        class="btn-admin light"
                        href="<?= BASE_URL ?>/site_admin/locations"
                    >
                        إلغاء
                    </a>

                </div>

            </div>
        </div>

    </form>

</main>

<?php renderWebsiteAdminFooter(); ?>
