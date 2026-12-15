<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" type="image/jpeg" href="/photo/logo.jpeg">
<title>Name Change Request</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/pedigree/css/print_name_change_book.css">
</head>
<body>
<div class="print-page">

<div class="no-print">
    <button type="button" data-ped-print>Print / Save PDF</button>
    <a href="<?= e(BASE_URL) ?>/pedigree/name_change_book.php?<?= e(http_build_query([
        'sample_from'=>$sampleFrom,'sample_to'=>$sampleTo,
        'tattoo_from'=>$tattooFrom,'tattoo_to'=>$tattooTo
    ])) ?>">Back</a>
</div>

<header class="official-header">
    <div class="header-side">
        <div class="title-line">Syrian Arab Republic</div>
        <div class="sub-line">Ministry of Agriculture</div>
        <!--<div class="sub-line">Horses Directorate</div>-->
    </div>

    <div class="header-logo">
        <?php $logoFile = (dirname(__DIR__,3) . '/pedigree') . '/../photo/logo2.png'; ?>
        <?php if (is_file($logoFile)): ?>
            <img src="<?= e(BASE_URL) ?>/photo/logo2.png" alt="Syrian Arab Republic">
        <?php else: ?>
            <div class="logo-fallback">LOGO</div>
        <?php endif; ?>
    </div>

    <div class="header-side header-ar">
        <div class="title-line">الجمهورية العربية السورية</div>
        <div class="sub-line">وزارة الزراعة</div>
        <!--<div class="sub-line">مديرية الخيول</div>-->
    </div>
</header>

<section class="address-row">
    <div class="address-box">
        <strong>Gene Control GmbH</strong>
        Senator_Gerauer_Str.23<br>
        D_85586_Poing_Grub_Germany<br>
        nator_Gerauer_Str.23_D_85586_Poing<br>
        Munchen_ Germany<br>
        Fax_+49 899441969-5<br>
        T_+49 899441969-0
    </div>

    <div class="address-box">
        <strong>Directorate of Arabian Horse Bureau</strong>
        Ministry of Agriculture &amp;<br>
        Agrarian Reform (MAAR)<br>
        Hijaz Square_Damascus_SYRIA<br>
        Fax_+963 112238612<br>
        T_ +963 112213759<br>
        Email:syriasaho@gmail.com
    </div>
</section>

<section class="letter-text">
    <div class="dear">Dear Tomas:</div>
    <p class="compliments">
        The Registering Authority of <strong>Syrian Arab Republic</strong>
        presents its compliments to you and would like to thank you for your cooperation.
    </p>
    <div class="request-line">We kindly ask you to correct name of the undermentioned horse:</div>
</section>

<table>
<thead>
<tr>
    <th class="w-id">Serial (ID)</th>
    <th class="w-sample">Sample.No</th>
    <th class="w-lab">Lab.No</th>
    <th class="w-name">Old Name</th>
    <th class="w-name">New Name</th>
</tr>
</thead>
<tbody>
<?php if (!$items): ?>
<tr><td colspan="5">No records.</td></tr>
<?php else: ?>
<?php foreach ($items as $item): ?>
<tr>
    <td><?= (int)$item['id'] ?></td>
    <td><?= e((string)($item['sample_number'] ?: '-')) ?></td>
    <td><?= e((string)($item['lab_number'] ?: '-')) ?></td>
    <td><?= e((string)($item['old_english_name'] ?: $item['old_arabic_name'] ?: '-')) ?></td>
    <td><?= e((string)($item['new_english_name'] ?: $item['new_arabic_name'] ?: '-')) ?></td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>

<footer class="print-footer">
    <div>Then send us parentage and DNA cards of the recent name</div>
    <!--<div class="regards">With Kind Regards</div>-->
    <div class="manager">Manager Horses Directorate:</div>
    <div class="doctor">Dr.Abd Al-Razzak Dahrouj</div>
</footer>

</div>
<script src="<?= BASE_URL ?>/pedigree/js/print_name_change_book.js"></script>
</body>
</html>
