<?php
declare(strict_types=1);

require __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';


/* =========================================================
   FILTERS
========================================================= */

$governorateId = isset($_GET['governorate'])
    ? max(0, min(1000, (int)$_GET['governorate']))
    : 0;

$ageInput = trim((string)($_GET['age'] ?? ''));

$age = null;

if (
    $ageInput !== ''
    && ctype_digit($ageInput)
) {
    $parsedAge = (int)$ageInput;
    if ($parsedAge >= 0 && $parsedAge <= 80) {
        $age = $parsedAge;
    }
}


/* =========================================================
   GET GOVERNORATES
========================================================= */

$governoratesStmt = $pdo->query("
    SELECT
        id,
        name_ar
    FROM governorates
    ORDER BY name_ar
");

$governorates =
    $governoratesStmt->fetchAll(
        PDO::FETCH_ASSOC
    );


/* =========================================================
   GET HORSES
========================================================= */

$sql = "
    SELECT

        h.id,
        h.arabic_name,
        h.english_name,
        h.tattoo_number,
        h.gender,
        h.birth_date,

        TIMESTAMPDIFF(
            YEAR,
            h.birth_date,
            CURDATE()
        ) AS age_years,

        g.id AS governorate_id,
        g.name_ar AS governorate_name,

        (
            SELECT
                hi.image_url

            FROM horse_images hi

            WHERE hi.horse_id = h.id

            ORDER BY

                CASE
                    WHEN hi.status = 0
                    THEN 0
                    ELSE 1
                END,

                hi.id

            LIMIT 1

        ) AS main_image


    FROM horses h


    LEFT JOIN governorates g
        ON g.id = h.governorate_id


    WHERE

        h.tattoo_number
            REGEXP '^[0-9]+$'

        AND CAST(
            h.tattoo_number AS UNSIGNED
        ) BETWEEN ? AND ?
";


$params = [PUBLIC_HORSE_TATTOO_MIN, PUBLIC_HORSE_TATTOO_MAX];


/* =========================================================
   GOVERNORATE FILTER
========================================================= */

if ($governorateId > 0) {

    $sql .= "
        AND h.governorate_id = ?
    ";

    $params[] = $governorateId;
}


/* =========================================================
   AGE FILTER
========================================================= */

if ($age !== null) {

    $sql .= "
        AND TIMESTAMPDIFF(
            YEAR,
            h.birth_date,
            CURDATE()
        ) = ?
    ";

    $params[] = $age;
}


/* =========================================================
   ORDER
========================================================= */

$sql .= "
    ORDER BY
        CAST(
            h.tattoo_number AS UNSIGNED
        )
";


$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$horses =
    $stmt->fetchAll(
        PDO::FETCH_ASSOC
    );


/* =========================================================
   SELECTED GOVERNORATE NAME
========================================================= */

$selectedGovernorate = '';

if ($governorateId > 0) {

    foreach ($governorates as $gov) {

        if (
            (int)$gov['id']
            === $governorateId
        ) {

            $selectedGovernorate =
                (string)$gov['name_ar'];

            break;
        }
    }
}


/* =========================================================
   HEADER
========================================================= */

renderHeader('horses');

?>


<!-- =======================================================
     PAGE HEADER
======================================================== -->

<section class="page-hero compact">

    <div class="container">

        <h1>
            جميع الخيول
        </h1>

        <p>
            استعرض الخيول المسجلة وابحث حسب المحافظة أو العمر
        </p>

    </div>

</section>



<!-- =======================================================
     FILTERS
======================================================== -->

<section class="horse-filter-section">

    <div class="container">

        <form
            method="get"
            action="horses.php"
            class="horse-filter-form"
        >


            <div class="filter-title">

                <span>
                    تصفية النتائج
                </span>

                <strong>
                    البحث عن الخيول
                </strong>

            </div>


            <div class="filter-fields">


                <!-- GOVERNORATE -->

                <div class="filter-field">

                    <label for="governorate">
                        المحافظة
                    </label>

                    <select
                        name="governorate"
                        id="governorate"
                    >

                        <option value="">
                            جميع المحافظات
                        </option>


                        <?php foreach ($governorates as $gov): ?>

                            <option
                                value="<?= (int)$gov['id'] ?>"
                                <?= $governorateId
                                    === (int)$gov['id']
                                    ? 'selected'
                                    : ''
                                ?>
                            >

                                <?= e(
                                    $gov['name_ar']
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- AGE -->

                <div class="filter-field age-field">

                    <label for="age">
                        العمر
                    </label>

                    <div class="age-input-wrap">

                        <input
                            type="number"
                            name="age"
                            id="age"
                            min="0"
                            max="80"
                            step="1"
                            placeholder="مثال: 5"
                            value="<?= $age !== null
                                ? (int)$age
                                : ''
                            ?>"
                        >

                        <span>
                            سنة
                        </span>

                    </div>

                </div>


                <!-- SEARCH BUTTON -->

                <button
                    type="submit"
                    class="horse-filter-button"
                >
                    بحث
                </button>


                <!-- RESET -->

                <?php if (
                    $governorateId > 0
                    || $age !== null
                ): ?>

                    <a
                        href="horses.php"
                        class="clear-filter"
                    >
                        إلغاء الفلاتر
                    </a>

                <?php endif; ?>


            </div>

        </form>

    </div>

</section>



<!-- =======================================================
     HORSES
======================================================== -->

<section class="horses-section">

    <div class="container">


        <!-- RESULTS HEADER -->

        <div class="horses-result-head">

            <div class="result-count">

                <span>
                    عدد النتائج
                </span>

                <strong>
                    <?= count($horses) ?>
                </strong>

            </div>


            <?php if (
                $governorateId > 0
                || $age !== null
            ): ?>

                <div class="active-filters">


                    <?php if (
                        $governorateId > 0
                        && $selectedGovernorate !== ''
                    ): ?>

                        <span class="active-filter-chip">

                            المحافظة:

                            <strong>
                                <?= e(
                                    $selectedGovernorate
                                ) ?>
                            </strong>

                        </span>

                    <?php endif; ?>


                    <?php if ($age !== null): ?>

                        <span class="active-filter-chip">

                            العمر:

                            <strong>
                                <?= (int)$age ?>
                                سنة
                            </strong>

                        </span>

                    <?php endif; ?>


                </div>

            <?php endif; ?>

        </div>



        <?php if (!$horses): ?>


            <!-- EMPTY -->

            <div class="empty-state">

                <span>
                    ♞
                </span>

                <h2>
                    لا توجد نتائج
                </h2>

                <p>
                    لا توجد خيول مطابقة
                    لمعايير البحث المحددة.
                </p>

                <a
                    href="horses.php"
                    class="btn btn-primary"
                >
                    عرض جميع الخيول
                </a>

            </div>


        <?php else: ?>


            <!-- GRID -->

            <div class="horse-grid">


                <?php foreach ($horses as $horse): ?>


                    <article class="horse-card">


                        <!-- IMAGE -->

                        <a
                            class="horse-image-link"
                            href="horse.php?id=<?= (int)$horse['id'] ?>"
                        >


                            <?php if (
                                !empty(
                                    $horse['main_image']
                                )
                            ): ?>


                                <img
                                    src="<?= e(
                                        websiteImageUrl(
                                            $horse['main_image']
                                        )
                                    ) ?>"
                                    alt="<?= e(
                                        $horse['arabic_name']
                                    ) ?>"
                                >


                            <?php else: ?>


                                <div class="card-placeholder">

                                    <span>
                                        ♞
                                    </span>

                                    <small>
                                        لا توجد صورة
                                    </small>

                                </div>


                            <?php endif; ?>


                            <!-- GENDER -->

                            <span class="horse-gender">

                                <?= e(
                                    genderText(
                                        $horse['gender']
                                    )
                                ) ?>

                            </span>


                        </a>



                        <!-- CARD BODY -->

                        <div class="horse-card-body">


                            <h2>

                                <?= e(
                                    $horse['arabic_name']
                                ) ?>

                            </h2>


                            <p class="english-name">

                                <?= e(
                                    $horse['english_name']
                                ) ?>

                            </p>



                            <!-- GOVERNORATE + AGE -->

                            <div class="horse-card-meta">


                                <div class="horse-meta-item">

                                    <span class="horse-meta-label">
                                        المحافظة
                                    </span>

                                    <strong>

                                        <?= !empty(
                                            $horse[
                                                'governorate_name'
                                            ]
                                        )
                                            ? e(
                                                $horse[
                                                    'governorate_name'
                                                ]
                                            )
                                            : 'غير محددة'
                                        ?>

                                    </strong>

                                </div>


                                <div class="horse-meta-divider">
                                </div>


                                <div class="horse-meta-item">

                                    <span class="horse-meta-label">
                                        العمر
                                    </span>

                                    <strong>

                                        <?= $horse[
                                            'age_years'
                                        ] !== null
                                            ? (
                                                (int)$horse[
                                                    'age_years'
                                                ]
                                                . ' سنة'
                                            )
                                            : '—'
                                        ?>

                                    </strong>

                                </div>


                            </div>



                            <!-- MORE -->

                            <a
                                class="more-link"
                                href="horse.php?id=<?= (int)$horse['id'] ?>"
                            >

                                المزيد

                                <span>
                                    ←
                                </span>

                            </a>


                        </div>


                    </article>


                <?php endforeach; ?>


            </div>


        <?php endif; ?>


    </div>

</section>


<?php renderFooter(); ?>