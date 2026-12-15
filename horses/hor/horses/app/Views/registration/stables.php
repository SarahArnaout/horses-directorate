<?php declare(strict_types=1); ?>
<!doctype html>

<html lang="ar" dir="rtl">

<head>

 <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
     
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>الإسطبلات</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/registration/css/stables.css">

</head>

<body>

<?php require $sidebarFile; ?>

<div class="registration-content">

<div>


    <main class="main">

        <div class="shell">


            <!-- رأس الصفحة -->
            <div class="top">

                <div>

                    <h1>
                        الإسطبلات
                    </h1>
                </div>

            </div>


            <!-- البحث -->
            <form
                class="search"
                method="get"
            >

                <input
                    type="text"
                    name="search"
                    value="<?= e($search) ?>"
                    placeholder="بحث باسم الإسطبل، الموقع أو اسم المالك"
                >

                <button
                    type="submit"
                    class="btn primary"
                >
                    بحث
                </button>

                <a
                    class="btn secondary"
                    href="<?= e(BASE_URL) ?>/registration/stables"
                >
                    مسح
                </a>

            </form>


            <!-- الإسطبلات -->
            <?php if (!$stables): ?>

                <div class="empty">
                    لا توجد إسطبلات مطابقة.
                </div>

            <?php else: ?>

                <div class="grid">

                    <?php foreach ($stables as $stable): ?>

                        <?php

                        $stableId = (int) $stable['id'];

                        $horses = $horsesByStable[$stableId] ?? [];

                        ?>

                        <section class="card">


                            <!-- رأس بطاقة الإسطبل -->
                            <div class="head">

                                <div>

                                    <h2>
                                        <?= e($stable['trade_name']) ?>
                                    </h2>

                                    <div class="meta">

                                        المالك:
                                        <?= e($stable['owner_name_ar']) ?>

                                        <?php if ($stable['location']): ?>

                                            •
                                            <?= e($stable['location']) ?>

                                        <?php endif; ?>

                                    </div>

                                </div>


                                <div class="count">

                                    <?= count($horses) ?>

                                    <small>
                                        خيل
                                    </small>

                                </div>

                            </div>


                            <!-- تفاصيل الإسطبل -->
                            <div class="details">

                                <div class="info">

                                    <div>

                                        <strong>
                                            معرف الإسطبل:
                                        </strong>

                                        <?= $stableId ?>

                                    </div>


                                    <div>

                                        <strong>
                                            معرف المالك:
                                        </strong>

                                        <?= (int) $stable['owner_id'] ?>

                                    </div>


                                    <?php if ($stable['seal_image']): ?>

                                        <div>

                                            <strong>
                                                صورة الختم:
                                            </strong>

                                            <br>

                                            <img
                                                class="seal zoom"
                                                src="<?= e(
                                                    BASE_URL . '/document?path=' . rawurlencode($stable['seal_image'])
                                                ) ?>"
                                                alt="صورة ختم الإسطبل"
                                            >

                                        </div>

                                    <?php endif; ?>

                                </div>


                                <!-- زر إظهار الخيول -->
                                <button
                                    type="button"
                                    class="toggle"
                                >
                                    عرض الخيول الموجودة داخل الإسطبل
                                    (<?= count($horses) ?>)
                                </button>


                                <!-- جدول الخيول -->
                                <div class="horses">

                                    <table>

                                        <thead>

                                            <tr>

                                                <th>#</th>
                                                <th>اسم الخيل</th>
                                                <th>Sample.No</th>
                                                <th>Lab.No</th>
                                                <th>الوشم</th>
                                                <th>الجنس</th>
                                                <th>اللون</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                        <?php if (!$horses): ?>

                                            <tr>

                                                <td class="reg-inline-1"
                                                    colspan="7"
                                                   
                                                >
                                                    لا يوجد خيل مسجل في هذا الإسطبل.
                                                </td>

                                            </tr>

                                        <?php else: ?>

                                            <?php foreach ($horses as $horse): ?>

                                                <tr>

                                                    <td>
                                                        <?= (int) $horse['id'] ?>
                                                    </td>


                                                    <td>

                                                        <strong>
                                                            <?= e($horse['arabic_name']) ?>
                                                        </strong>

                                                        <br>

                                                        <?= e($horse['english_name']) ?>

                                                    </td>


                                                    <td>
                                                        <?= e($horse['sample_number']) ?: '—' ?>
                                                    </td>


                                                    <td>
                                                        <?= e($horse['lab_number']) ?: '—' ?>
                                                    </td>


                                                    <td>
                                                        <?= e($horse['tattoo_number']) ?: '—' ?>
                                                    </td>


                                                    <td>

                                                        <?php if ($horse['gender'] === 'M'): ?>

                                                            ذكر

                                                        <?php else: ?>

                                                            أنثى

                                                        <?php endif; ?>

                                                    </td>


                                                    <td>
                                                        <?= e($horse['color']) ?: '—' ?>
                                                    </td>

                                                </tr>

                                            <?php endforeach; ?>

                                        <?php endif; ?>

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </section>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </main>

</div>


<!-- عارض صورة الختم -->
<div
    class="light"
    id="light"
>

    <img
        id="lightImg"
        src=""
        alt="صورة الختم"
    >

</div>


</div>
<script src="<?= e(BASE_URL) ?>/registration/js/stables.js"></script>

</body>

</html>