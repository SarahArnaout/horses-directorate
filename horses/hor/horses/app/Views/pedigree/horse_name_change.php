<?php declare(strict_types=1); ?>
<!doctype html>

<html lang="ar" dir="rtl">

<head>
    
         <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width,initial-scale=1"
>

<title>
    تغيير اسم الخيل
</title>

<link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
>

<link rel="stylesheet" href="<?= BASE_URL ?>/pedigree/css/horse_name_change.css">
 <link rel="icon" type="image/jpeg" href="/photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="/photo/logo.jpeg">
    
</head>

<body>

<div class="app-layout">

<?php require $sidebarFile; ?>

<div class="pedigree-content">
<main class="page">

    <header class="page-head">

        <div>

            <h1>
                تغيير اسم الخيل
            </h1>
        </div>

    </header>


    <?php if ($message): ?>

        <div
            class="alert <?= e($messageType) ?>"
        >
            <?= e($message) ?>
        </div>

    <?php endif; ?>


    <section class="card search-card">

        <div class="card-head">
            <h2>
                البحث عن الخيل
            </h2>
        </div>

        <div class="card-body">

            <div class="search-wrap">

                <div class="search-row">

                    <input
                        type="text"
                        id="horseSearch"
                        class="search-input"
                        placeholder="اكتب رقم الوشم أو رقم العينة..."
                        autocomplete="off"
                        inputmode="text"
                    >

                </div>

                <div
                    id="searchResults"
                    class="search-results"
                ></div>

            </div>

            <div class="note">
                ابحث برقم الوشم أو رقم العينة، وتظهر أول 20 نتيجة مطابقة أثناء الكتابة.
            </div>

        </div>

    </section>


    <?php if ($horse): ?>

        <section class="card">

            <div class="card-head">
                <h2>
                    معلومات الخيل
                </h2>
            </div>

            <div class="card-body">

                <div class="horse-grid">

                    <div class="info-box">

                        <span>
                            رقم الوشم
                        </span>

                        <strong>
                            <?= e(
                                (string)$horse[
                                    'tattoo_number'
                                ]
                            ) ?>
                        </strong>

                    </div>


                    <div class="info-box">
                        <span>رقم العينة</span>
                        <strong><?= e((string)($horse['sample_number'] ?? '—')) ?></strong>
                    </div>

                    <div class="info-box">
                        <span>رقم المخبري</span>
                        <strong><?= e((string)($horse['lab_number'] ?? '—')) ?></strong>
                    </div>


                    <div class="info-box">

                        <span>
                            الاسم العربي
                        </span>

                        <strong>
                            <?= e(
                                (string)$horse[
                                    'arabic_name'
                                ]
                            ) ?>
                        </strong>

                    </div>


                    <div class="info-box en">

                        <span>
                            الاسم الإنكليزي
                        </span>

                        <strong>
                            <?= e(
                                (string)$horse[
                                    'english_name'
                                ]
                            ) ?>
                        </strong>

                    </div>


                    <div class="info-box">

                        <span>
                            المحافظة
                        </span>

                        <strong>
                            <?= e(
                                (string)(
                                    $horse[
                                        'governorate_name_ar'
                                    ]
                                    ?? '—'
                                )
                            ) ?>
                        </strong>

                    </div>

                </div>

            </div>

        </section>


        <?php if ($isPrinted): ?>

            <div class="alert locked">

                <strong>
                    تعديل الاسم غير مسموح.
                </strong>

                <br>

                هذا الخيل دخل سابقاً في كتاب الأنساب،
                ولذلك تم قفل الاسم والمحافظة نهائياً.

                <ul class="book-list">

                    <?php foreach ($printedBooks as $printedBook): ?>

                        <li>
                            نسخة الكتاب:
                            <?= e(
                                (string)$printedBook[
                                    'book_version'
                                ]
                            ) ?>

                            <?php if (!empty($printedBook['printed_at'])): ?>
                                —
                                تاريخ التسجيل:
                                <?= e(
                                    (string)$printedBook[
                                        'printed_at'
                                    ]
                                ) ?>
                            <?php endif; ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>


        <section class="card">

            <div class="card-head">
                <h2>
                    طلب تغيير الاسم
                </h2>
            </div>

            <div class="card-body">

                <form
                    method="POST"
                    autocomplete="off"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(
                            (string)
                            $_SESSION[
                                'csrf_token'
                            ]
                        ) ?>"
                    >

                    <input
                        type="hidden"
                        name="horse_id"
                        value="<?= (int)$horse['id'] ?>"
                    >

                    <div class="form-grid">

                        <div class="field">

                            <label>
                                رقم الوشم
                            </label>

                            <input
                                type="text"
                                class="locked-field"
                                value="<?= e(
                                    (string)$horse[
                                        'tattoo_number'
                                    ]
                                ) ?>"
                                readonly
                            >

                        </div>


                        <div class="field">

                            <label>
                                المحافظة
                            </label>

                            <select
                                name="new_governorate_id"
                                required
                                <?= $isPrinted
                                    ? 'disabled'
                                    : '' ?>
                            >

                                <option value="">
                                    اختر المحافظة
                                </option>

                                <?php foreach ($governorates as $gov): ?>

                                    <option
                                        value="<?= (int)$gov['id'] ?>"
                                        <?=
                                            (int)$gov['id']
                                            ===
                                            (int)$horse[
                                                'governorate_id'
                                            ]
                                                ? 'selected'
                                                : ''
                                        ?>
                                    >
                                        <?= e(
                                            (string)$gov[
                                                'name_ar'
                                            ]
                                        ) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="field">

                            <label>
                                الاسم العربي الجديد
                            </label>

                            <input
                                type="text"
                                name="new_arabic_name"
                                maxlength="150"
                                value="<?= e(
                                    (string)$horse[
                                        'arabic_name'
                                    ]
                                ) ?>"
                                required
                                <?= $isPrinted
                                    ? 'disabled'
                                    : '' ?>
                            >

                        </div>


                        <div class="field">

                            <label>
                                الاسم الإنكليزي الجديد
                            </label>

                            <input
                                type="text"
                                name="new_english_name"
                                class="en-input"
                                id="newEnglishName"
                                maxlength="150"
                                value="<?= e(
                                    (string)$horse[
                                        'english_name'
                                    ]
                                ) ?>"
                                required
                                <?= $isPrinted
                                    ? 'disabled'
                                    : '' ?>
                            >

                            <div class="note">
                                <span id="englishNameCount">0</span> حرف
                                <span id="englishNameWarning" class="ped-inline-1">
                                    — تنبيه: الاسم الإنكليزي وصل إلى 17 حرفاً أو أكثر.
                                </span>
                            </div>

                        </div>


                        <div class="field">

                            <label>
                                تاريخ تقديم الطلب
                            </label>

                            <input
                                type="date"
                                name="request_date"
                                value="<?= e(
                                    (string)(
                                        $_POST[
                                            'request_date'
                                        ]
                                        ?? date('Y-m-d')
                                    )
                                ) ?>"
                                required
                                <?= $isPrinted
                                    ? 'disabled'
                                    : '' ?>
                            >

                        </div>


                        <div class="field">

                            <label>
                                رقم الإيصال
                            </label>

                            <input
                                type="text"
                                name="receipt_number"
                                maxlength="100"
                                value="<?= e(
                                    (string)(
                                        $_POST[
                                            'receipt_number'
                                        ]
                                        ?? ''
                                    )
                                ) ?>"
                                required
                                <?= $isPrinted
                                    ? 'disabled'
                                    : '' ?>
                            >

                        </div>


                        <div class="field">

                            <label>
                                رقم الكتاب
                            </label>

                            <input
                                type="text"
                                name="official_book_number"
                                maxlength="100"
                                value="<?= e(
                                    (string)(
                                        $_POST[
                                            'official_book_number'
                                        ]
                                        ?? ''
                                    )
                                ) ?>"
                                required
                                <?= $isPrinted
                                    ? 'disabled'
                                    : '' ?>
                            >

                        </div>


                        <div class="field full">

                            <label>
                                ملاحظات
                            </label>

                            <textarea
                                name="notes"
                                <?= $isPrinted
                                    ? 'disabled'
                                    : '' ?>
                            ><?= e(
                                (string)(
                                    $_POST[
                                        'notes'
                                    ]
                                    ?? ''
                                )
                            ) ?></textarea>

                        </div>

                    </div>


                    <div class="actions">

                        <a
                            class="btn btn-secondary"
                            href="<?= BASE_URL ?>/pedigree/horse_name_change"
                        >
                            إلغاء
                        </a>

                        <button
                            type="submit"
                            name="save_name_change"
                            value="1"
                            class="btn btn-primary"
                            <?= $isPrinted
                                ? 'disabled'
                                : '' ?>
                        >
                            حفظ تغيير الاسم
                        </button>

                    </div>

                </form>

            </div>

        </section>

    <?php endif; ?>

</main>
</div>

</div>


<script src="<?= BASE_URL ?>/pedigree/js/horse_name_change.js"></script>

</body>
</html>
