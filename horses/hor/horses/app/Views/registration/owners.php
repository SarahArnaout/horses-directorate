<?php declare(strict_types=1); ?>
<!doctype html>

<html lang="ar" dir="rtl">

<head>
    
    

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <link
        rel="icon"
        type="image/jpeg"
        href="../photo/logo.jpeg"
    >

    <link
        rel="shortcut icon"
        type="image/jpeg"
        href="../photo/logo.jpeg"
    >

    <title>المالكين</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="css/owners.css">

</head>

<body>

<?php require $sidebarFile; ?>
<div class="registration-content" id="registration-content" data-base-url="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>">
<div class="app-layout">


    <main class="page">


        <!-- رأس الصفحة -->
        <div class="head">

            <div>

                <h1>
                    المالكين
                </h1>

                <p>
                    إدارة بيانات المالك، الهوية، والإسطبلات التابعة له.
                </p>

            </div>


            <button
                class="btn primary"
                type="button"
                id="openAddButton"
            >
                إضافة مالك جديد
            </button>

        </div>


        <!-- رسالة النجاح -->
        <?php if ($success): ?>

            <div class="msg ok">
                <?= e($success) ?>
            </div>

        <?php endif; ?>


        <!-- أخطاء الإضافة -->
        <?php if ($errors): ?>

            <div class="msg err">

                <ul>

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?= e($error) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>


        <!-- أخطاء التعديل -->
        <?php if ($editErrors): ?>

            <div class="msg err">

                <ul>

                    <?php foreach ($editErrors as $error): ?>

                        <li>
                            <?= e($error) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>


        <!-- البحث -->
        <section class="search">

            <form method="get">

                <input
                    type="text"
                    name="search"
                    value="<?= e($search) ?>"
                    placeholder="بحث بالاسم، الهوية، الهاتف، العنوان أو الإسطبل"
                >

                <button
                    type="submit"
                    class="btn primary"
                >
                    بحث
                </button>

                <a
                    class="btn secondary"
                    href="<?= e(BASE_URL) ?>/registration/owners.php"
                >
                    مسح
                </a>

            </form>

        </section>


        <!-- جدول المالكين -->
        <section class="card">

            <div class="wrap">

                <table>

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>المالك</th>
                            <th>الصفة</th>
                            <th>رقم الهوية</th>
                            <th>الهاتف</th>
                            <th>العنوان</th>
                            <th>صور الهوية</th>
                            <th>الإسطبلات</th>
                            <th>الخيول</th>
                            <th>إجراء</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (!$owners): ?>

                        <tr>

                            <td class="reg-inline-1"
                                colspan="10"
                               
                            >
                                لا توجد نتائج.
                            </td>

                        </tr>

                    <?php endif; ?>


                    <?php foreach ($owners as $owner): ?>

                        <?php

                        $ownerId = (int) $owner['id'];

                        $ownerStables =
                            $stablesByOwner[$ownerId]
                            ?? [];

                        $frontImage =
                            $owner['identity_image_front']
                            ?: $owner['identity_image'];

                        ?>

                        <tr>

                            <td>
                                <?= $ownerId ?>
                            </td>


                            <!-- الاسم -->
                            <td>

                                <strong>
                                    <?= e($owner['arabic_name']) ?>
                                </strong>

                                <br>

                                <small>
                                    <?= e($owner['english_name']) ?: '—' ?>
                                </small>

                            </td>


                            <!-- الصفة -->
                            <td>

                                <?= !empty($owner['is_foreign'])
                                    ? 'أجنبي'
                                    : 'محلي'
                                ?>

                            </td>


                            <!-- الهوية -->
                            <td dir="ltr">
                                <?= e($owner['identity_number']) ?: '—' ?>
                            </td>


                            <!-- الهاتف -->
                            <td>
                                <?= e($owner['phone']) ?: '—' ?>
                            </td>


                            <!-- العنوان -->
                            <td>
                                <?= e($owner['address']) ?: '—' ?>
                            </td>


                            <!-- صور الهوية -->
                            <td>

                                <?php if ($frontImage): ?>

                                    <img
                                        class="thumb zoom"
                                        src="<?= e(BASE_URL . '/document?path=' . rawurlencode($frontImage)) ?>"
                                        alt="الهوية الأمامية"
                                    >

                                <?php endif; ?>


                                <?php if ($owner['identity_image_back']): ?>

                                    <img
                                        class="thumb zoom"
                                        src="<?= e(
                                            BASE_URL . '/document?path=' . rawurlencode($owner['identity_image_back'])
                                        ) ?>"
                                        alt="الهوية الخلفية"
                                    >

                                <?php endif; ?>


                                <?php if (
                                    !$frontImage
                                    && !$owner['identity_image_back']
                                ): ?>

                                    —

                                <?php endif; ?>

                            </td>


                            <!-- الإسطبلات -->
                            <td>

                                <?php if (!$ownerStables): ?>

                                    —

                                <?php else: ?>

                                    <?php foreach ($ownerStables as $stable): ?>

                                        <div>

                                            <strong>
                                                <?= e($stable['trade_name']) ?>
                                            </strong>


                                            <?php if ($stable['seal_image']): ?>

                                                <img
                                                    class="thumb zoom"
                                                    src="<?= e(
                                                        BASE_URL . '/document?path=' . rawurlencode($stable['seal_image'])
                                                    ) ?>"
                                                    alt="ختم الإسطبل"
                                                >

                                            <?php endif; ?>

                                        </div>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </td>


                            <!-- عدد الخيول -->
                            <td>
                                <?= (int) $owner['horses_count'] ?>
                            </td>


                            <!-- تعديل -->
                            <td>

                                <button
                                    type="button"
                                    class="btn secondary editBtn"

                                    data-owner="<?= e(
                                        json_encode(
                                            $owner,
                                            JSON_UNESCAPED_UNICODE
                                            | JSON_UNESCAPED_SLASHES
                                        )
                                    ) ?>"

                                    data-stables="<?= e(
                                        json_encode(
                                            $ownerStables,
                                            JSON_UNESCAPED_UNICODE
                                            | JSON_UNESCAPED_SLASHES
                                        )
                                    ) ?>"
                                >
                                    تعديل
                                </button>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>


            <!-- الترقيم -->
            <div class="pagination">

                <?php if ($page > 1): ?>

                    <a href="<?= e(pageUrl($page - 1)) ?>">
                        السابق
                    </a>

                <?php endif; ?>


                <span>
                    صفحة <?= $page ?>
                    من <?= $totalPages ?>
                </span>


                <?php if ($page < $totalPages): ?>

                    <a href="<?= e(pageUrl($page + 1)) ?>">
                        التالي
                    </a>

                <?php endif; ?>

            </div>

        </section>

    </main>

</div>


<!--
|--------------------------------------------------------------------------
| Modal إضافة مالك
|--------------------------------------------------------------------------
-->

<div
    class="modal <?= $errors ? 'show' : '' ?>"
    id="addModal"
>

    <div class="box">

        <div class="mhead">

            <strong>
                إضافة مالك جديد
            </strong>

            <button
                class="closex"
                type="button"
                data-close-modal="addModal"
            >
                ×
            </button>

        </div>


        <form
            method="post"
            enctype="multipart/form-data"
            id="addForm"
        >
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <input
                type="hidden"
                name="action"
                value="add_owner"
            >


            <div class="mbody">


                <div class="grid">


                    <!-- الاسم العربي -->
                    <div class="field">

                        <label>
                            الاسم العربي *
                        </label>

                        <input
                            type="text"
                            name="arabic_name"
                            maxlength="150"
                            required

                            value="<?= (
                                ($_POST['action'] ?? '') === 'add_owner'
                            )
                                ? e($_POST['arabic_name'] ?? '')
                                : ''
                            ?>"
                        >

                    </div>


                    <!-- الاسم الإنكليزي -->
                    <div class="field">

                        <label>
                            الاسم الإنكليزي
                        </label>

                        <input
                            type="text"
                            name="english_name"
                            maxlength="150"
                            dir="ltr"
                        >

                    </div>


                    <!-- الهوية -->
                    <div
                        class="field"
                        id="addIdentityWrap"
                    >

                        <label>
                            رقم الهوية *
                        </label>

                        <input
                            type="text"
                            id="addIdentity"
                            name="identity_number"
                            maxlength="50"
                            dir="ltr"
                        >

                    </div>


                    <!-- أجنبي -->
                    <div class="field check">

                        <label>

                            <input
                                type="checkbox"
                                name="is_foreign"
                                id="addForeign"
                                value="1"
                            >

                            الشخص أجنبي ولا يملك رقم هوية محلية

                        </label>

                    </div>


                    <!-- الهاتف -->
                    <div class="field">

                        <label>
                            رقم الهاتف
                        </label>

                        <input
                            type="text"
                            name="phone"
                            maxlength="40"
                            dir="ltr"
                        >

                    </div>


                    <!-- العنوان -->
                    <div class="field">

                        <label>
                            العنوان
                        </label>

                        <input
                            type="text"
                            name="address"
                            maxlength="500"
                        >

                    </div>


                    <!-- صور الهوية -->
                    <div class="field full">

                        <label>
                            صور الهوية
                        </label>


                        <div class="images">

                            <div class="imagebox">

                                <strong>
                                    الوجه الأمامي
                                </strong>

                                <input
                                    type="file"
                                    name="identity_image_front"
                                    accept="image/jpeg,image/png,image/webp"
                                >

                            </div>


                            <div class="imagebox">

                                <strong>
                                    الوجه الخلفي
                                </strong>

                                <input
                                    type="file"
                                    name="identity_image_back"
                                    accept="image/jpeg,image/png,image/webp"
                                >

                            </div>

                        </div>


                        <small>
                            للشخص الأجنبي يمكن ترك صور الهوية فارغة.
                        </small>

                    </div>

                </div>


                <!-- الإسطبلات -->
                <div class="stables">

                    <strong>
                        إسطبلات المالك
                    </strong>

                    <p class="reg-inline-2">
                        يمكن إضافة أكثر من إسطبل.
                    </p>


                    <div id="addStables"></div>


                    <button
                        type="button"
                        class="btn secondary addStableButton"
                        data-target="addStables"
                    >
                        + إضافة إسطبل
                    </button>

                </div>

            </div>


            <div class="mfoot">

                <button
                    type="submit"
                    class="btn primary"
                >
                    حفظ المالك
                </button>


                <button
                    type="button"
                    class="btn secondary"
                    data-close-modal="addModal"
                >
                    إلغاء
                </button>

            </div>

        </form>

    </div>

</div>


<!--
|--------------------------------------------------------------------------
| Modal تعديل مالك
|--------------------------------------------------------------------------
-->

<div
    class="modal <?= $editErrors ? 'show' : '' ?>"
    id="editModal"
>

    <div class="box">

        <div class="mhead">

            <strong>
                تعديل بيانات المالك
            </strong>

            <button
                class="closex"
                type="button"
                data-close-modal="editModal"
            >
                ×
            </button>

        </div>


        <form
            method="post"
            enctype="multipart/form-data"
        >
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <input
                type="hidden"
                name="action"
                value="update_owner"
            >

            <input
                type="hidden"
                name="owner_id"
                id="editId"
            >


            <div class="mbody">


                <div class="grid">


                    <!-- الاسم العربي -->
                    <div class="field">

                        <label>
                            الاسم العربي *
                        </label>

                        <input
                            type="text"
                            name="arabic_name"
                            id="editArabic"
                            maxlength="150"
                            required
                        >

                    </div>


                    <!-- الاسم الإنكليزي -->
                    <div class="field">

                        <label>
                            الاسم الإنكليزي
                        </label>

                        <input
                            type="text"
                            name="english_name"
                            id="editEnglish"
                            maxlength="150"
                            dir="ltr"
                        >

                    </div>


                    <!-- الهوية -->
                    <div
                        class="field"
                        id="editIdentityWrap"
                    >

                        <label>
                            رقم الهوية *
                        </label>

                        <input
                            type="text"
                            name="identity_number"
                            id="editIdentity"
                            maxlength="50"
                            dir="ltr"
                        >

                    </div>


                    <!-- أجنبي -->
                    <div class="field check">

                        <label>

                            <input
                                type="checkbox"
                                name="is_foreign"
                                id="editForeign"
                                value="1"
                            >

                            الشخص أجنبي ولا يملك رقم هوية محلية

                        </label>

                    </div>


                    <!-- الهاتف -->
                    <div class="field">

                        <label>
                            الهاتف
                        </label>

                        <input
                            type="text"
                            name="phone"
                            id="editPhone"
                            maxlength="40"
                        >

                    </div>


                    <!-- العنوان -->
                    <div class="field">

                        <label>
                            العنوان
                        </label>

                        <input
                            type="text"
                            name="address"
                            id="editAddress"
                            maxlength="500"
                        >

                    </div>


                    <!-- صور الهوية -->
                    <div class="field full">

                        <label>
                            صور الهوية
                        </label>


                        <div
                            id="currentIdentity"
                            class="existing-stables"
                        ></div>


                        <div class="images">

                            <div class="imagebox">

                                <strong>
                                    استبدال الأمامية
                                </strong>

                                <input
                                    type="file"
                                    name="identity_image_front"
                                    accept="image/jpeg,image/png,image/webp"
                                >

                            </div>


                            <div class="imagebox">

                                <strong>
                                    استبدال الخلفية
                                </strong>

                                <input
                                    type="file"
                                    name="identity_image_back"
                                    accept="image/jpeg,image/png,image/webp"
                                >

                            </div>

                        </div>

                    </div>

                </div>


                <!-- الإسطبلات -->
                <div class="stables">

                    <strong>
                        الإسطبلات الحالية
                    </strong>


                    <div
                        id="existingStables"
                        class="existing-stables"
                    ></div>


                    <strong>
                        إضافة إسطبل جديد
                    </strong>


                    <div id="editStables"></div>


                    <button
                        type="button"
                        class="btn secondary addStableButton"
                        data-target="editStables"
                    >
                        + إضافة إسطبل آخر
                    </button>

                </div>

            </div>


            <div class="mfoot">

                <button
                    type="submit"
                    class="btn primary"
                >
                    حفظ التعديلات
                </button>


                <button
                    type="button"
                    class="btn secondary"
                    data-close-modal="editModal"
                >
                    إلغاء
                </button>

            </div>

        </form>

    </div>

</div>


<!--
|--------------------------------------------------------------------------
| Lightbox
|--------------------------------------------------------------------------
-->

<div
    class="lightbox"
    id="lightbox"
>

    <img
        id="lightImg"
        src=""
        alt="عرض الصورة"
    >

</div>


</div>
<script src="js/owners.js"></script>

</body>

</html>