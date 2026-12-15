<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
 <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<title><?= e($batch['batch_code']) ?> - Re-test Request</title>

<link rel="stylesheet" href="<?= BASE_URL ?>/samples/css/print_resend_batch.css">
</head>

<body>

<div class="print-page">

<div class="no-print">
    <button type="button" data-print-page>Print</button>

    <a href="<?= BASE_URL ?>/samples/resend">
        Back
    </a>
</div>

<!-- =========================================================
     OFFICIAL HEADER
========================================================= -->

<header class="official-header">

    <div class="header-side">

        <div class="title-line">
            Syrian Arab Republic
        </div>

        <div class="sub-line">
            Ministry of Agriculture
        </div>

        <div class="sub-line">
            Horses Directorate
        </div>

    </div>


    <div class="header-logo">

        <?php
        /*
         * ضع صورة الشعار في:
         * public_html/horses/photo/eagle.png
         */
        $logoFile = (dirname(__DIR__,3) . '/samples') . '/../photo/logo2.png';
        ?>

        <?php if (is_file($logoFile)): ?>

            <img
                src="<?= BASE_URL ?>/photo/logo2.png"
                alt="Syrian Arab Republic"
            >

        <?php else: ?>

            <div class="logo-fallback">
                LOGO
            </div>

        <?php endif; ?>

    </div>


    <div class="header-side header-ar">

        <div class="title-line">
            الجمهورية العربية السورية
        </div>

        <div class="sub-line">
            وزارة الزراعة
        </div>

        <div class="sub-line">
            مديرية الخيول
        </div>

    </div>

</header>


<!-- =========================================================
     ADDRESS BLOCKS
========================================================= -->

<section class="address-row">

    <div class="address-box">

        <strong>
            Gene Control GmbH
        </strong>

        Senator Gerauer Str.23<br>

        D_85586 Poing_ Grub Germany<br>

        Senator Gerauer_ Str.23_ D_85586_ Poing<br>

        Munchen_ Germany<br>

        Fax_ +49 899441969-5<br>

        T_ +49 899441969-0

    </div>


    <div class="address-box">

        <strong>
            Directorate of Arabian Horse Bureau
        </strong>

        Ministry of Agriculture &amp;<br>

        Agrarian Reform (MAAR)<br>

        Hijaz Square_ Damascus_ SYRIA<br>

        Fax_ +963 112238612<br>

        T_ +963 112213759<br>

        Email:syriasaho@gmail.com

    </div>

</section>


<!-- =========================================================
     LETTER
========================================================= -->

<section class="letter-text">

    <div class="dear">
        Dear Tomas:
    </div>

    <p class="compliments">
        The Registering Authority of
        <strong>Syrian Arab Republic</strong>
        presents its compliments to you and would like to thank you for your cooperation.
    </p>

    <div class="retest-line">
        We kindly ask you to Re-test the following samples:
    </div>

</section>


<!-- =========================================================
     TABLE
========================================================= -->

<table>

<thead>

<tr>

    <th class="w-name">
        Sample Name
    </th>

    <th class="w-small">
        S.No
    </th>

    <th class="w-small">
        Lab.No
    </th>

    <th class="w-parent">
        New Sire
    </th>

    <th class="w-small">
        S.No
    </th>

    <th class="w-small">
        Lab.No
    </th>

    <th class="w-parent">
        New Dam
    </th>

    <th class="w-small">
        S.No
    </th>

    <th class="w-small">
        Lab.No
    </th>

</tr>

</thead>


<tbody>

<?php if (!$items): ?>

<tr>
    <td colspan="9">
        No records.
    </td>
</tr>

<?php else: ?>

<?php foreach ($items as $item): ?>

<tr>

    <td>
        <?= e($item['sample_name']) ?: '-' ?>
    </td>

    <td>
        <?= e($item['horse_sample_number']) ?: '-' ?>
    </td>

    <td>
        <?= e($item['horse_lab_number']) ?: '-' ?>
    </td>

    <td>
        <?= e($item['new_sire_name']) ?: '-' ?>
    </td>

    <td>
        <?= e($item['new_sire_sample_number']) ?: '-' ?>
    </td>

    <td>
        <?= e($item['new_sire_lab_number']) ?: '-' ?>
    </td>

    <td>
        <?= e($item['new_dam_name']) ?: '-' ?>
    </td>

    <td>
        <?= e($item['new_dam_sample_number']) ?: '-' ?>
    </td>

    <td>
        <?= e($item['new_dam_lab_number']) ?: '-' ?>
    </td>

</tr>

<?php endforeach; ?>

<?php endif; ?>

</tbody>

</table>


<!-- =========================================================
     FOOTER
========================================================= -->

<footer class="print-footer">

    <div>
        Then forward the outcome
    </div>

    <div class="regards">
        With Kind Regards
    </div>

    <div class="manager">
        Manager Horses Directorate:
    </div>

    <div class="doctor">
        Dr.Abd Al-Razzak Dahrouj
    </div>

</footer>

</div>


<script src="<?= BASE_URL ?>/samples/js/print_resend_batch.js"></script>

</body>
</html>
