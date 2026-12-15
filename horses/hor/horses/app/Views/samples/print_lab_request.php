<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="en">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Laboratory Request</title>

<link rel="stylesheet" href="<?= BASE_URL ?>/samples/css/print_lab_request.css">
</head>

<body>

<div class="print-page">

<div class="print-actions">
    <button type="button" data-print-page>Print</button>
</div>

<header class="print-header">

    <div class="line-1">
        Syrian Arab Republic
    </div>

    <div class="line-2">
        Ministry of Agriculture &amp; Agrarian Reform
    </div>

    <div class="line-3">
        Arabian Horses Office
    </div>

</header>

<?php if (!$horses): ?>

<div class="no-data">
    No records found.
</div>

<?php else: ?>

<table>

<thead>

<tr>

    <th class="col-sample">
        Sample No.
    </th>

    <th class="col-name">
        Horse Name
    </th>

    <th class="col-gender">
        Sex
    </th>

    <th class="col-birth">
        Date of Birth
    </th>

    <th class="col-parent-name">
        Dam Name
    </th>

    <th class="col-parent-sample">
        Dam Sample No.
    </th>

    <th class="col-parent-lab">
        Dam Lab No.
    </th>

    <th class="col-parent-name">
        Sire Name
    </th>

    <th class="col-parent-sample">
        Sire Sample No.
    </th>

    <th class="col-parent-lab">
        Sire Lab No.
    </th>

    <th class="col-type">
        Type
    </th>

    <th class="col-material">
        Material
    </th>

</tr>

</thead>

<tbody>

<?php foreach ($horses as $horse): ?>

<tr>

    <td>
        <?= e($horse['sample_number']) ?: '-' ?>
    </td>

    <td>
        <?= e($horse['english_name']) ?: '-' ?>
    </td>

    <td>
        <?= $horse['gender'] === 'M' ? 'M' : 'F' ?>
    </td>

    <td>
        <?= e($horse['birth_date']) ?: '-' ?>
    </td>

    <td>
        <?= e($horse['mother_name_en']) ?: '-' ?>
    </td>

    <td>
        <?= e($horse['mother_sample_number']) ?: '-' ?>
    </td>

    <td>
        <?= e($horse['mother_lab_number']) ?: '-' ?>
    </td>

    <td>
        <?= e($horse['father_name_en']) ?: '-' ?>
    </td>

    <td>
        <?= e($horse['father_sample_number']) ?: '-' ?>
    </td>

    <td>
        <?= e($horse['father_lab_number']) ?: '-' ?>
    </td>

    <td>
        <?= e($horse['horse_type']) ?>
    </td>

    <td>
        <?= e(requestMaterial($horse['horse_type'])) ?>
    </td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<?php endif; ?>


<footer class="footer-notes">

    <div class="request-row">
        <span class="request-label">Request </span>
        <span> - A : DNA Parentage Verifacation</span>
    </div>

    <div class="request-row">
        <span class="request-label"></span>
        <span>- B : DNA Tayping Verification by Blood Typing</span>
    </div>

    <div class="request-row">
        <span class="request-label"></span>
        <span>- C : DNA Tayping .</span>
    </div>

</footer>

</div>

<script src="<?= BASE_URL ?>/samples/js/print_lab_request.js"></script>

</body>
</html>
