<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/jpeg" href="../photo/logo.jpeg">

    <link rel="shortcut icon" type="image/jpeg" href="../photo/logo.jpeg">
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>كتاب أنساب الخيول العربية الأصيلة</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= BASE_URL ?>/pedigree/css/book_print.css">

<?php if ($isPdfRender): ?>
<link rel="stylesheet" href="<?= BASE_URL ?>/pedigree/css/book_print-pdf.css">
<?php endif; ?>

</head>

<body class="lang-<?= e($bookLang) ?>">

<?php if (!$isPdfRender): ?>
<div class="print-toolbar">

    <button type="button" data-ped-download>
        <?= $isEnglishBook ? 'Download English PDF' : 'تنزيل PDF العربي' ?>
    </button>

    <a href="?<?= e(http_build_query([
        'tattoo_from' => $tattooFrom,
        'tattoo_to' => $tattooTo,
        'generation' => $generation,
        'lang' => $isEnglishBook ? 'ar' : 'en'
    ])) ?>">
        <?= $isEnglishBook ? 'العربية' : 'English' ?>
    </a>

    <button type="button" data-ped-print>
        <?= $isEnglishBook ? 'Print English' : 'طباعة العربي' ?>
    </button>

    <a href="<?= BASE_URL ?>/pedigree/pedigree?<?= e(http_build_query([
        'tattoo_from' => $tattooFrom,
        'tattoo_to' => $tattooTo,
        'generation' => $generation
    ])) ?>">
        <?= $isEnglishBook ? 'Back to Pedigree' : 'رجوع إلى الأنساب' ?>
    </a>

</div>
<?php endif; ?>

<main class="book book-ar">

<!-- =====================================================
     الصفحة 1 - الغلاف
===================================================== -->
<section class="page cover">

    <div class="cover-government">
        <div>الجمهورية العربية السورية</div>
        <div>وزارة الزراعة</div>
        <div>مديرية الخيول</div>
    </div>

    <div class="cover-logo-wrap">
        <?php $logoFile = dirname((dirname(__DIR__,3) . '/pedigree')) . '/photo/logo.jpeg';?>

        <?php if (is_file($logoFile)): ?>
            <img class="cover-logo" src="<?= BASE_URL ?>/photo/logo.jpeg" alt="شعار مديرية الخيول">
        <?php else: ?>
            <div class="logo-missing">
                ضع شعار مديرية الخيول في
                photo/horse_directorate_logo.png
            </div>
        <?php endif; ?>
    </div>

    <div class="cover-title">
        كتاب أنساب الخيول العربية الأصيلة
    </div>

    <div class="cover-edition">
        <?= e((string)$bookSettings['edition_title']) ?>
    </div>

    <div class="cover-range">
        <?= e($rangeText) ?>
    </div>
    <div class="page-number"><?= e(arabicDigits((string)$pageNumbers['cover'])) ?></div>
</section>
<!-- =====================================================
     الصفحة 2 - فارغة
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     الصفحة 3 - الآية والحديث
===================================================== -->
<section class="page religious">
   <div class="basmala">
        بسم الله الرحمن الرحيم
    </div>

    <div class="quran">
        وَالْعَادِيَاتِ ضَبْحًا (١)
        فَالْمُورِيَاتِ قَدْحًا (٢)
        فَالْمُغِيرَاتِ صُبْحًا (٣)
        فَأَثَرْنَ بِهِ نَقْعًا (٤)
        فَوَسَطْنَ بِهِ جَمْعًا (٥)
    </div>

    <div class="quran-source">
        صدق الله العظيم<br>
        قرآن كريم سورة العاديات
    </div>
    <div class="hadith-label">
        قال رسول الله صلى الله عليه وسلم :
    </div>
    <div class="hadith">
        "الخيل معقود في نواصيها الخير إلى يوم القيامة"
    </div>
    <div class="hadith-source">
        حديث شريف
    </div>
    <div class="page-number"><?= e(arabicDigits((string)$pageNumbers['religious'])) ?></div>
</section>

<!-- =====================================================
     الصفحة 4 - فارغة
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     الصفحة 5 - معلومات النشر
===================================================== -->
<section class="page publication">
    <div class="publication-note">
        <?= nl2br(e((string)$bookSettings['publication_note'])) ?>
    </div>
    <div class="publication-center">
        وزارة الزراعة<br>
        مديرية الخيول<br>
        الجمهورية العربية السورية<br>
        دمشق
        <br><br>
        توجه كافة المراسلات إلى:<br>
٥٤١٠٦٨٨(١١-٠٠٩٦٣) 
        <br>
        <span class="publication-email">
            E-mail: syriasaho@gmail.com
        </span>
        <br>
        تاريخ الإصدار: <?= e((string)$bookSettings['edition_year']) ?>
    </div>
    <div class="page-number"><?= e(arabicDigits((string)$pageNumbers['publication'])) ?></div>
</section>
<!-- =====================================================
     الصفحة 6 - فارغة
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     الصفحة 7 - الفهرس
===================================================== -->
<section class="page contents">

    <h1>المحتويات</h1>
    <div class="toc-head">
        <div></div>
        <div class="toc-page"> رقم الصفحة</div>
    </div>

    <?php foreach ($toc as $item): ?>
        <div class="toc-row">
            <div>
                <?= e($item['title']) ?>
            </div>

            <div class="toc-page">
                <?php if ($item['page'] !== null): ?>
                    <?= e(arabicDigits((string)$item['page'])) ?>
                <?php else: ?>
                    —
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="page-number"><?= e(arabicDigits((string)$pageNumbers['contents'])) ?></div>
</section>

<!-- =====================================================
     الصفحة 8 - فارغة
===================================================== -->
<section class="page blank-page"></section>

<!-- =====================================================
     المقدمة - تتوزع تلقائياً على عدة صفحات
===================================================== -->

<?php foreach ($introductionPages as $introIndex => $introText): ?>

<section class="page ped-inline-1" <?= $introIndex === 0 ? 'id="introduction-section"' : '' ?>>

    <?php if ($introIndex === 0): ?>

        <h1 class="ped-inline-2">
            <?= e((string)$bookSettings['introduction_title']) ?>
        </h1>

        <?php if ($introductionImageExists): ?>
            <div class="introduction-image-wrap">
                <img class="introduction-image" src="<?= BASE_URL ?>/<?= e(ltrim($introductionImage,'/')) ?>" alt="صورة المقدمة">
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div  class="ped-inline-3"><?= e($introText) ?>
    </div>

    <div class="page-number">
    <?=e(arabicDigits((string)$pageNumbers['introduction_' . ($introIndex + 1)]))?>
    </div>
</section>

<?php endforeach; ?>
<!-- =====================================================
     الصفحة التالية للمقدمة - فارغة
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     الدراسة الإحصائية
===================================================== -->
<section class="page ped-inline-4"id="statistics-section">
    <div class="ped-inline-5">
        الدراسة الإحصائية للخيول المذكورة فقط في هذا الإصدار
    </div>

    <div class="ped-inline-6">

        <?php foreach ($statistics as $stat): ?>
            <div class="ped-inline-7">
                <div>
                    <?= e($stat['label']) ?>
                </div>

                <div class="ped-inline-8">
                    <?php  if ($stat['value'] === null || (int)$stat['value'] === 0): ?>
                        -
                    <?php else: ?>
                        <?= e(arabicDigits((string)$stat['value'])) ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="page-number"><?= e(arabicDigits((string)$statisticsPage)) ?></div>
</section>
<!-- =====================================================
     صفحة فارغة بعد الدراسة الإحصائية
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     التبويب حسب السلالات
===================================================== -->
<section class="page section-title-page" id="breeds-section">
    <h1> التبويب حسب السلالات</h1>

    <div class="page-number">
    <?=e(arabicDigits((string)$breedsSectionPage))?>
    </div>
</section>
<!-- =====================================================
     صفحة فارغة بعد عنوان التبويب حسب السلالات
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     جداول الرسن - مرتبة أبجدياً
===================================================== -->

<?php foreach ($halterPages as $halterPageIndex => $pageRows): ?>
<section class="page halter-book-page">
    <?php if (!$pageRows): ?>
        <div class="no-halter-data">
            لا توجد خيول مرتبطة برسن ضمن مجال أرقام الوشم المحدد.
        </div>
    <?php else: ?>
        <table class="halter-table">
            <thead>
                <tr>
                    <th>اسم الخيل</th>
                    <th class="number-cell">رقم الوشم</th>
                    <th>اسم الأم</th>
                    <th class="number-cell">رقم وشم الأم</th>
                    <th>اسم الأب</th>
                    <th class="number-cell">رقم وشم الأب</th>
                </tr>
            </thead>
            <tbody>
            <?php $lastHalterId = null;?>
            <?php foreach ($pageRows as $row): ?>
                <?php
                if ($lastHalterId === null || (int)$lastHalterId !== (int)$row['halter_id'] ): $lastHalterId = (int)$row['halter_id'];?>

                    <tr class="halter-group-row">
                        <td colspan="6">
                            <?= e($row['halter_name']) ?>
                        </td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <td class="name-cell">
                        <?= e($row['arabic_name']) ?: '—' ?>
                    </td>
                    <td class="number-cell">
                        <?=$row['tattoo_number'] !== null && $row['tattoo_number'] !== '' ? e(arabicDigits((string)$row['tattoo_number'])): '—'?>
                    </td>
                    <td class="name-cell">
                        <?= e($row['mother_name']) ?: '—' ?>
                    </td>
                    <td class="number-cell">
                        <?=$row['mother_tattoo_number'] !== null&& $row['mother_tattoo_number'] !== ''? e(arabicDigits( (string)$row['mother_tattoo_number'])): '—'?>
                    </td>
                    <td class="name-cell">
                        <?= e($row['father_name']) ?: '—' ?>
                    </td>
                    <td class="number-cell">
                        <?=$row['father_tattoo_number'] !== null&& $row['father_tattoo_number'] !== ''? e(arabicDigits((string)$row['father_tattoo_number'])): '—'?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <div class="page-number">
        <?=e(arabicDigits((string)$pageNumbers['halter_page_'. ($halterPageIndex + 1)]))?>
    </div>
</section>
<?php endforeach; ?>
<!-- =====================================================
     صفحة فارغة بعد انتهاء جداول الرسن
===================================================== -->
<section class="page blank-page"></section>

<!-- =====================================================
     التبويب الأبجدي
===================================================== -->
<section class="page section-title-page" id="alphabetical-section">

    <h1>  التبويب الأبجدي</h1>

    <div class="page-number">
        <?=e(arabicDigits((string)$alphabeticalSectionPage))?>
    </div>
</section>

<!-- =====================================================
     جداول الخيول حسب الترتيب الأبجدي العربي
===================================================== -->
<?php foreach ($alphabeticalPages as $alphaPageIndex => $alphaRows): ?>
<section class="page alphabetical-book-page">
    <?php if (!$alphaRows): ?>
        <div class="no-alphabetical-data">
            لا توجد خيول ضمن مجال أرقام الوشم المحدد.
        </div>
    <?php else: ?>
        <?php
        $half =(int)ceil(count($alphaRows) / 2);
        $rightRows =array_slice($alphaRows,0,$half);
        $leftRows =array_slice($alphaRows,$half);

        $rowCount =max(count($rightRows),count($leftRows));?>
        <table class="alphabetical-table">
            <thead>
                <tr>
                    <th class="alpha-name">
                        الاسم
                    </th>
                    <th class="alpha-number middle-border">
                        الرقم
                    </th>
                    <th class="alpha-name">
                        الاسم
                    </th>
                    <th class="alpha-number">
                        الرقم
                    </th>
                </tr>
            </thead>
            <tbody>
            <?php for ($rowIndex = 0; $rowIndex < $rowCount; $rowIndex++): ?>
                <?php
                $rightHorse =$rightRows[$rowIndex]?? null;
                $leftHorse =$leftRows[$rowIndex]?? null;?>
                <tr>
                    <td class="alpha-name">
                        <?=$rightHorse? e($rightHorse['arabic_name']): ''?>
                    </td>
                    <td class="alpha-number middle-border">
                        <?php
                        if (
                            $rightHorse
                            && $rightHorse['tattoo_number'] !== null
                            && $rightHorse['tattoo_number'] !== ''
                        ):?>
                            <?= e(arabicDigits((string)$rightHorse['tattoo_number'])) ?>
                        <?php endif; ?>
                    </td>

                    <td class="alpha-name">
                        <?=$leftHorse? e($leftHorse['arabic_name']): ''?>
                    </td>
                    <td class="alpha-number">
                        <?php
                        if ( $leftHorse
                            && $leftHorse['tattoo_number'] !== null 
                            && $leftHorse['tattoo_number'] !== ''):?>
                            <?= e(arabicDigits((string)$leftHorse['tattoo_number'])) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endfor; ?>
            </tbody>
        </table>

    <?php endif; ?>
    <div class="page-number">
        <?=e(arabicDigits( (string)$pageNumbers['alphabetical_page_'. ($alphaPageIndex + 1)]))?>
    </div>

</section>
<?php endforeach; ?>

<!-- =====================================================
     صفحة فارغة بعد انتهاء التبويب الأبجدي
===================================================== -->
<section class="page blank-page"></section>

<!-- =====================================================
     الأفحل المسجلة وإنتاجها
===================================================== -->
<section class="page section-title-page" id="stallions-section">

    <h1>    الأفحل المسجلة وإنتاجها</h1>
    <div class="page-number">
        <?=e(arabicDigits((string)$stallionsSectionPage))?>
    </div>

</section>

<!-- =====================================================
     جداول الأفحل وإنتاجها
===================================================== -->

<?php foreach ($stallionPages as $stallionPageIndex => $stallionPageRows): ?>
<section class="page stallions-book-page">
    <?php if (!$stallionPageRows): ?>
        <div class="no-stallion-data">
            لا توجد بيانات أفحل وإنتاج ضمن مجال أرقام الوشم المحدد.
        </div>
    <?php else: ?>
        <table class="stallions-table">
<thead><tr><th>اسم الجواد</th><th class="number-cell">رقم التسجيل</th><th class="year-cell">تاريخ الميلاد</th></tr></thead>
<tbody>
<?php foreach ($stallionPageRows as $row): ?>
<?php if (!empty($row['_sire_header'])): ?>
<tr class="stallion-group-row"><td class="name-cell"><?=e((string)$row['sire_name'])?></td>
<td class="number-cell"><?=!empty($row['sire_tattoo_number']) ? e(arabicDigits((string)$row['sire_tattoo_number'])) : '—'?></td>
<td class="year-cell"><?=!empty($row['sire_birth_date']) ? e(arabicDigits(substr((string)$row['sire_birth_date'],0,4))) : '—'?></td></tr>
<?php else: ?>
<tr><td class="name-cell"><?=e((string)$row['child_name'])?></td>
<td class="number-cell"><?=!empty($row['child_tattoo_number']) ? e(arabicDigits((string)$row['child_tattoo_number'])) : '—'?></td>
<td class="year-cell"><?=!empty($row['child_birth_date']) ? e(arabicDigits(substr((string)$row['child_birth_date'],0,4))) : '—'?></td></tr>
<?php endif; ?>
<?php endforeach; ?>
</tbody></table>
    <?php endif; ?>
    <div class="page-number">
        <?=e(arabicDigits((string)$pageNumbers['stallion_page_'. ($stallionPageIndex + 1)]))?>
    </div>
</section>
<?php endforeach; ?>

<!-- =====================================================
     صفحة فارغة بعد الأفحل المسجلة وإنتاجها
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     الاستيراد والتصدير
===================================================== -->
<?php if ($hasImportExport): ?>
<section class="page section-title-page" id="import-export-section-done">
    <h1>الاستيراد والتصدير</h1>

    <div class="page-number">
        <?=e(arabicDigits((string)$importExportSectionPage))?>
    </div>
</section>
<!-- =====================================================
     جداول الاستيراد والتصدير
===================================================== -->
<?php foreach ($importExportPages as $iePageIndex => $ieRows): ?>

<section class="page import-export-book-page">
    <?php if (!$ieRows): ?>
        <div class="no-import-export-data">
            لا توجد عمليات استيراد أو تصدير ضمن مجال أرقام الوشم المحدد.
        </div>
    <?php else: ?>
        <table class="import-export-table">
            <thead>
                <tr>
                    <th class="tattoo-cell">رقم الوشم</th>
                    <th>اسم الخيل</th>
                    <th>الرسن</th>
                    <th class="gender-cell">الجنس</th>
                    <th>اللون</th>
                    <th class="date-cell">تاريخ الميلاد</th>
                    <th class="date-cell">تاريخ التصدير</th>
                    <th>المصدر</th>
                    <th>المستورد</th>
                    <th class="country-cell">دولة الاستيراد</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($ieRows as $row): ?>
                <tr>
                    <td class="tattoo-cell">
                        <?=!empty($row['tattoo_number'])? e(arabicDigits( (string)$row['tattoo_number'])): '—'?>
                    </td>
                    <td class="name-cell">
                        <?= e($row['arabic_name']) ?: '—' ?>
                    </td>
                    <td>
                        <?= e($row['halter_name']) ?: '—' ?>
                    </td>
                    <td class="gender-cell">
                        <?=$row['gender'] === 'M'? 'حصان': ($row['gender'] === 'F'    ? 'فرس': '—')?>
                    </td>
                    <td>
                        <?= e($row['color']) ?: '—' ?>
                    </td>
                    <td class="date-cell">
                        <?=!empty($row['birth_date'])? e(arabicDigits((string)$row['birth_date'])): '—' ?>
                    </td>

                    <td class="date-cell">
                        <?=!empty($row['export_date'])? e( arabicDigits((string)$row['export_date'])): '—'?>
                    </td>
                    <td>
                        <?= e($row['exporter_name']) ?: '—' ?>
                    </td>
                    <td>
                        <?= e($row['importer_name']) ?: '—' ?>
                    </td>
                    <td class="country-cell">
                        <?php $countryCode =trim((string)($row['import_country_code']?? ''));?>
                        <?=$countryCode !== ''? e($countries[$countryCode]?? $countryCode): '—'?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="page-number">
        <?=e(arabicDigits( (string)$pageNumbers[ 'import_export_page_' . ($iePageIndex + 1)]))?>
    </div>
</section>
<?php endforeach; ?>
<!-- =====================================================
     صفحة فارغة بعد الاستيراد والتصدير
===================================================== -->
<section class="page blank-page"></section>
<?php endif; ?>

<!-- =====================================================
     مخططات الأنساب
===================================================== -->
<section class="page section-title-page" id="pedigree-charts-section">
    <h1>
        مخططات الأنساب
    </h1>
    <div class="page-number">
        <?=e(arabicDigits((string)$pedigreeChartsSectionPage))?>
    </div>

</section>
<!-- =====================================================
     صفحة مخطط نسب لكل خيل
===================================================== -->

<?php if (!$pedigreeRoots): ?>

<section class="page pedigree-chart-page">
    <div class="no-pedigree-data">
        لا توجد خيول ضمن مجال أرقام الوشم المحدد.
    </div>
    <div class="page-number"><?=e(arabicDigits((string)$pageNumbers['pedigree_chart_1']) )?>
    </div>
</section>
<?php else: ?>
<?php
$pedigreeRootPairs = array_chunk($pedigreeRoots,  2);?>

<?php foreach ($pedigreeRootPairs as $pedigreePageIndex => $horsePair): ?>

<section class="page pedigree-chart-page">
    <?php foreach ($horsePair as $rootHorse): ?>
        <?php
        $pedigreeGenerations =buildBookPedigreeGenerations( $rootHorse, $pedigreeHorseMap,4);
        $birthYear =!empty($rootHorse['birth_date'])? substr((string)$rootHorse['birth_date'],0,4 ): '';?>
        <div class="pedigree-horse-block">
            <!-- معلومات الخيل -->
            <table class="horse-book-info">
                <tr>
                    <td class="info-right">
                        <strong> <?= e($rootHorse['arabic_name']) ?: '—' ?> </strong>
                        <?php if (!empty($rootHorse['governorate_name'])): ?>
                            -
                            <?= e($rootHorse['governorate_name']) ?>
                        <?php endif; ?>
                    </td>

                    <td class="info-center">
                        <?= $rootHorse['gender'] === 'M' ? 'حصان' : ( $rootHorse['gender'] === 'F'? 'فرس': '—')?>
                    </td>
                    <td class="info-left">
                        <?=!empty($rootHorse['tattoo_number']) ? e(arabicDigits((string)$rootHorse['tattoo_number'] )): '—'?>   .أ
                    </td>
                </tr>
                <tr>
                    <td class="info-right">
                        <?= e($rootHorse['halter_name']) ?: '—' ?>
                    </td>

                    <td class="info-center">
                        <?= e($rootHorse['color']) ?: '—' ?>
                        <?php if ($birthYear !== ''): ?>
                            &nbsp;&nbsp;  <?= e( arabicDigits( $birthYear) ) ?>
                        <?php endif; ?>
                    </td>

                    <td class="info-left">
                        <?= e($rootHorse['owner_name']) ?: '—' ?>
                    </td>
                </tr>
            </table>
            <!-- مخطط الأنساب حتى الجيل الرابع -->
            <div class="pedigree-chart">
                <?php for ($generationLevel = 1; $generationLevel <= 4; $generationLevel++): ?>
                    <div class="pedigree-generation g<?= $generationLevel ?>">
                        <?php $generationNodes =$pedigreeGenerations[ $generationLevel ] ?? []; ?>

                        <?php foreach ($generationNodes as $node): ?>
                            <?php $ancestor = $node['horse']; ?>
                            <div class="pedigree-person <?= !$ancestor ? 'empty' : '' ?>">
                                <?php if ($ancestor): ?>
                                    <div class="ped-name">
                                        <?= e($ancestor['arabic_name']) ?: '—' ?>
                                    </div>
                                    <div class="ped-number">
                                        <?=!empty($ancestor['tattoo_number']) ?  e(arabicDigits((string)$ancestor['tattoo_number']) ): '—'?>   .أ  
                                    </div>
                                <?php else: ?>
                                    <div class="ped-name"> — </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="page-number"><?=
        e(arabicDigits((string)$pageNumbers['pedigree_chart_' . ($pedigreePageIndex + 1)] ) )?>
    </div>
</section>
<?php endforeach; ?>
<?php endif; ?>
</main>

<!--<div class="english-version-label">English Version</div>-->
<main class="book book-en">

<!-- =====================================================
     الصفحة 1 - الغلاف
===================================================== -->
<section class="page cover">

    <div class="cover-government">
        <div>Syrian Arab Republic</div>
        <div>Ministry of Agriculture</div>
        <div>Directorate of Horses</div>
    </div>

    <div class="cover-logo-wrap">
        <?php $logoFile = dirname((dirname(__DIR__,3) . '/pedigree')) . '/photo/logo.jpeg';?>

        <?php if (is_file($logoFile)): ?>
            <img class="cover-logo" src="<?= BASE_URL ?>/photo/logo.jpeg" alt="شعار مديرية الخيول">
        <?php else: ?>
            <div class="logo-missing">
                ضع شعار مديرية الخيول في
                photo/horse_directorate_logo.png
            </div>
        <?php endif; ?>
    </div>

    <div class="cover-title">
        Arabian Horse Stud Book
    </div>

    <div class="cover-edition">
        <?= e((string)($bookSettings['edition_title_en'] ?? 'Twenty-Fourth Edition')) ?>
    </div>

    <div class="cover-range">
        <?= e($rangeTextEn) ?>
    </div>
    <div class="page-number"><?= e(westernDigits((string)$pageNumbers['cover'])) ?></div>
</section>
<!-- =====================================================
     الصفحة 2 - فارغة
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     الصفحة 3 - الآية والحديث
===================================================== -->
<section class="page religious">
   <div class="basmala">
        بسم الله الرحمن الرحيم
    </div>

    <div class="quran">
        وَالْعَادِيَاتِ ضَبْحًا (١)
        فَالْمُورِيَاتِ قَدْحًا (٢)
        فَالْمُغِيرَاتِ صُبْحًا (٣)
        فَأَثَرْنَ بِهِ نَقْعًا (٤)
        فَوَسَطْنَ بِهِ جَمْعًا (٥)
    </div>

    <div class="quran-source">
        صدق الله العظيم<br>
        قرآن كريم سورة العاديات
    </div>
    <div class="hadith-label">
        قال رسول الله صلى الله عليه وسلم :
    </div>
    <div class="hadith">
        "الخيل معقود في نواصيها الخير إلى يوم القيامة"
    </div>
    <div class="hadith-source">
        حديث شريف
    </div>
    <div class="page-number"><?= e(westernDigits((string)$pageNumbers['religious'])) ?></div>
</section>

<!-- =====================================================
     الصفحة 4 - فارغة
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     الصفحة 5 - معلومات النشر
===================================================== -->
<section class="page publication">
    <div class="publication-note">
        <?= nl2br(e((string)($bookSettings['publication_note_en'] ?? ''))) ?>
    </div>
    <div class="publication-center">
        Ministry of Agriculture<br>
        Directorate of Horses<br>
        Syrian Arab Republic<br>
        Damascus
        <br><br>
        All correspondence should be addressed to:<br>
+963-11-5410688 
        <br>
        <span class="publication-email">
            E-mail: syriasaho@gmail.com
        </span>
        <br>
        Edition Year: <?= e((string)($bookSettings['edition_year_en'] ?? '')) ?>
    </div>
    <div class="page-number"><?= e(westernDigits((string)$pageNumbers['publication'])) ?></div>
</section>
<!-- =====================================================
     الصفحة 6 - فارغة
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     الصفحة 7 - الفهرس
===================================================== -->
<section class="page contents">

    <h1>Contents</h1>
    <div class="toc-head">
        <div></div>
        <div class="toc-page">Page</div>
    </div>

    <?php foreach ($tocEn as $item): ?>
        <div class="toc-row">
            <div>
                <?= e($item['title']) ?>
            </div>

            <div class="toc-page">
                <?php if ($item['page'] !== null): ?>
                    <?= e(westernDigits((string)$item['page'])) ?>
                <?php else: ?>
                    —
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="page-number"><?= e(westernDigits((string)$pageNumbers['contents'])) ?></div>
</section>

<!-- =====================================================
     الصفحة 8 - فارغة
===================================================== -->
<section class="page blank-page"></section>

<!-- =====================================================
     المقدمة - تتوزع تلقائياً على عدة صفحات
===================================================== -->

<?php foreach ($introductionPagesEn as $introIndex => $introText): ?>

<section class="page ped-inline-1" <?= $introIndex === 0 ? 'id="introduction-section"' : '' ?>>

    <?php if ($introIndex === 0): ?>

        <h1 class="ped-inline-2">
            <?= e((string)($bookSettings['introduction_title_en'] ?? 'Introduction')) ?>
        </h1>

        <?php if ($introductionImageExists): ?>
            <div class="introduction-image-wrap">
                <img class="introduction-image" src="<?= BASE_URL ?>/<?= e(ltrim($introductionImage,'/')) ?>" alt="Introduction image">
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div  class="ped-inline-3"><?= e($introText) ?>
    </div>

    <div class="page-number">
    <?=e(westernDigits((string)$pageNumbers['introduction_' . ($introIndex + 1)]))?>
    </div>
</section>

<?php endforeach; ?>
<!-- =====================================================
     الصفحة التالية للمقدمة - فارغة
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     الدراسة الإحصائية
===================================================== -->
<section class="page ped-inline-4"id="statistics-section">
    <div class="ped-inline-5">
        Statistical Study for Horses Included in This Edition
    </div>

    <div class="ped-inline-6">

        <?php foreach ($statisticsEn as $stat): ?>
            <div class="ped-inline-7">
                <div>
                    <?= e($stat['label']) ?>
                </div>

                <div class="ped-inline-8">
                    <?php  if ($stat['value'] === null || (int)$stat['value'] === 0): ?>
                        -
                    <?php else: ?>
                        <?= e(westernDigits((string)$stat['value'])) ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="page-number"><?= e(westernDigits((string)$statisticsPage)) ?></div>
</section>
<!-- =====================================================
     صفحة فارغة بعد الدراسة الإحصائية
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     التبويب حسب السلالات
===================================================== -->
<section class="page section-title-page" id="breeds-section">
    <h1>Classification by Strains</h1>

    <div class="page-number">
    <?=e(westernDigits((string)$breedsSectionPage))?>
    </div>
</section>
<!-- =====================================================
     صفحة فارغة بعد عنوان التبويب حسب السلالات
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     جداول الرسن - مرتبة أبجدياً
===================================================== -->

<?php foreach ($halterPages as $halterPageIndex => $pageRows): ?>
<section class="page halter-book-page">
    <?php if (!$pageRows): ?>
        <div class="no-halter-data">
            No horses with strain data were found in the selected tattoo-number range.
        </div>
    <?php else: ?>
        <table class="halter-table">
            <thead>
                <tr>
                    <th>Horse Name</th>
                    <th class="number-cell">Tattoo No.</th>
                    <th>Dam</th>
                    <th class="number-cell">Tattoo No.</th>
                    <th>Sire</th>
                    <th class="number-cell">Tattoo No.</th>
                </tr>
            </thead>
            <tbody>
            <?php $lastHalterId = null;?>
            <?php foreach ($pageRows as $row): ?>
                <?php
                if ($lastHalterId === null || (int)$lastHalterId !== (int)$row['halter_id'] ): $lastHalterId = (int)$row['halter_id'];?>

                    <tr class="halter-group-row">
                        <td colspan="6">
                            <?= e((string)($row['halter_name_en'] ?: $row['halter_name'])) ?>
                        </td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <td class="name-cell">
                        <?= e((string)($row['english_name'] ?: $row['arabic_name'])) ?: '—' ?>
                    </td>
                    <td class="number-cell">
                        <?=$row['tattoo_number'] !== null && $row['tattoo_number'] !== '' ? e(westernDigits((string)$row['tattoo_number'])): '—'?>
                    </td>
                    <td class="name-cell">
                        <?= e((string)($row['mother_name_en'] ?: $row['mother_name'])) ?: '—' ?>
                    </td>
                    <td class="number-cell">
                        <?=$row['mother_tattoo_number'] !== null&& $row['mother_tattoo_number'] !== ''? e(westernDigits( (string)$row['mother_tattoo_number'])): '—'?>
                    </td>
                    <td class="name-cell">
                        <?= e((string)($row['father_name_en'] ?: $row['father_name'])) ?: '—' ?>
                    </td>
                    <td class="number-cell">
                        <?=$row['father_tattoo_number'] !== null&& $row['father_tattoo_number'] !== ''? e(westernDigits((string)$row['father_tattoo_number'])): '—'?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <div class="page-number">
        <?=e(westernDigits((string)$pageNumbers['halter_page_'. ($halterPageIndex + 1)]))?>
    </div>
</section>
<?php endforeach; ?>
<!-- =====================================================
     صفحة فارغة بعد انتهاء جداول الرسن
===================================================== -->
<section class="page blank-page"></section>

<!-- =====================================================
     التبويب الأبجدي
===================================================== -->
<section class="page section-title-page" id="alphabetical-section">

    <h1>Alphabetical Index</h1>

    <div class="page-number">
        <?=e(westernDigits((string)$alphabeticalSectionPage))?>
    </div>
</section>

<!-- =====================================================
     جداول الخيول حسب الترتيب الأبجدي العربي
===================================================== -->
<?php foreach ($alphabeticalPages as $alphaPageIndex => $alphaRows): ?>
<section class="page alphabetical-book-page">
    <?php if (!$alphaRows): ?>
        <div class="no-alphabetical-data">
            No horses were found in the selected tattoo-number range.
        </div>
    <?php else: ?>
        <?php
        $half =(int)ceil(count($alphaRows) / 2);
        $rightRows =array_slice($alphaRows,0,$half);
        $leftRows =array_slice($alphaRows,$half);

        $rowCount =max(count($rightRows),count($leftRows));?>
        <table class="alphabetical-table">
            <thead>
                <tr>
                    <th class="alpha-name">
                        Horse Name
                    </th>
                    <th class="alpha-number middle-border">
                        No.
                    </th>
                    <th class="alpha-name">
                        Name
                    </th>
                    <th class="alpha-number">
                        No
                    </th>
                </tr>
            </thead>
            <tbody>
            <?php for ($rowIndex = 0; $rowIndex < $rowCount; $rowIndex++): ?>
                <?php
                $rightHorse =$rightRows[$rowIndex]?? null;
                $leftHorse =$leftRows[$rowIndex]?? null;?>
                <tr>
                    <td class="alpha-name">
                        <?=$rightHorse? e((string)($rightHorse['english_name'] ?: $rightHorse['arabic_name'])): ''?>
                    </td>
                    <td class="alpha-number middle-border">
                        <?php
                        if (
                            $rightHorse
                            && $rightHorse['tattoo_number'] !== null
                            && $rightHorse['tattoo_number'] !== ''
                        ):?>
                            <?= e(westernDigits((string)$rightHorse['tattoo_number'])) ?>
                        <?php endif; ?>
                    </td>

                    <td class="alpha-name">
                        <?=$leftHorse? e((string)($leftHorse['english_name'] ?: $leftHorse['arabic_name'])): ''?>
                    </td>
                    <td class="alpha-number">
                        <?php
                        if ( $leftHorse
                            && $leftHorse['tattoo_number'] !== null 
                            && $leftHorse['tattoo_number'] !== ''):?>
                            <?= e(westernDigits((string)$leftHorse['tattoo_number'])) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endfor; ?>
            </tbody>
        </table>

    <?php endif; ?>
    <div class="page-number">
        <?=e(westernDigits( (string)$pageNumbers['alphabetical_page_'. ($alphaPageIndex + 1)]))?>
    </div>

</section>
<?php endforeach; ?>

<!-- =====================================================
     صفحة فارغة بعد انتهاء التبويب الأبجدي
===================================================== -->
<section class="page blank-page"></section>

<!-- =====================================================
     الأفحل المسجلة وإنتاجها
===================================================== -->
<section class="page section-title-page" id="stallions-section">

    <h1>Registered Stallions and Their Progeny</h1>
    <div class="page-number">
        <?=e(westernDigits((string)$stallionsSectionPage))?>
    </div>

</section>

<!-- =====================================================
     جداول الأفحل وإنتاجها
===================================================== -->

<?php foreach ($stallionPages as $stallionPageIndex => $stallionPageRows): ?>
<section class="page stallions-book-page">
    <?php if (!$stallionPageRows): ?>
        <div class="no-stallion-data">
            No registered stallion/progeny data were found in the selected tattoo-number range.
        </div>
    <?php else: ?>
        <table class="stallions-table">
<thead><tr><th>Horse Name</th><th class="number-cell">Registration No.</th><th class="year-cell">Birth Year</th></tr></thead>
<tbody>
<?php foreach ($stallionPageRows as $row): ?>
<?php if (!empty($row['_sire_header'])): ?>
<tr class="stallion-group-row"><td class="name-cell"><?=e((string)($row['sire_name_en'] ?: $row['sire_name']))?></td>
<td class="number-cell"><?=!empty($row['sire_tattoo_number']) ? e(westernDigits((string)$row['sire_tattoo_number'])) : '—'?></td>
<td class="year-cell"><?=!empty($row['sire_birth_date']) ? e(westernDigits(substr((string)$row['sire_birth_date'],0,4))) : '—'?></td></tr>
<?php else: ?>
<tr><td class="name-cell"><?=e((string)($row['child_name_en'] ?: $row['child_name']))?></td>
<td class="number-cell"><?=!empty($row['child_tattoo_number']) ? e(westernDigits((string)$row['child_tattoo_number'])) : '—'?></td>
<td class="year-cell"><?=!empty($row['child_birth_date']) ? e(westernDigits(substr((string)$row['child_birth_date'],0,4))) : '—'?></td></tr>
<?php endif; ?>
<?php endforeach; ?>
</tbody></table>
    <?php endif; ?>
    <div class="page-number">
        <?=e(westernDigits((string)$pageNumbers['stallion_page_'. ($stallionPageIndex + 1)]))?>
    </div>
</section>

<?php endforeach; ?>

<!-- =====================================================
     صفحة فارغة بعد الأفحل المسجلة وإنتاجها
===================================================== -->
<section class="page blank-page"></section>
<!-- =====================================================
     الاستيراد والتصدير
===================================================== -->
<?php if ($hasImportExport): ?>
<section class="page section-title-page" id="import-export-section-done">
    <h1>Import and Export</h1>

    <div class="page-number">
        <?=e(westernDigits((string)$importExportSectionPage))?>
    </div>
</section>
<!-- =====================================================
     جداول الاستيراد والتصدير
===================================================== -->
<?php foreach ($importExportPages as $iePageIndex => $ieRows): ?>

<section class="page import-export-book-page">
    <?php if (!$ieRows): ?>
        <div class="no-import-export-data">
            No import/export operations were found in the selected tattoo-number range.
        </div>
    <?php else: ?>
        <table class="import-export-table">
            <thead>
                <tr>
                    <th class="tattoo-cell">Tattoo No.</th>
                    <th>Horse Name</th>
                    <th>Strain</th>
                    <th class="gender-cell">Sex</th>
                    <th>Color</th>
                    <th class="date-cell">Birth Date</th>
                    <th class="date-cell">Export Date</th>
                    <th>Exporter</th>
                    <th>Importer</th>
                    <th class="country-cell">Import Country</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($ieRows as $row): ?>
                <tr>
                    <td class="tattoo-cell">
                        <?=!empty($row['tattoo_number'])? e(westernDigits( (string)$row['tattoo_number'])): '—'?>
                    </td>
                    <td class="name-cell">
                        <?= e((string)($row['english_name'] ?: $row['arabic_name'])) ?: '—' ?>
                    </td>
                    <td>
                        <?= e((string)($row['halter_name_en'] ?: $row['halter_name'])) ?: '—' ?>
                    </td>
                    <td class="gender-cell">
                        <?=$row['gender'] === 'M'? 'Stallion': ($row['gender'] === 'F'    ? 'Mare': '—')?>
                    </td>
                    <td>
                        <?= e(horseColorEn($row['color'])) ?: '—' ?>
                    </td>
                    <td class="date-cell">
                        <?=!empty($row['birth_date'])? e(westernDigits((string)$row['birth_date'])): '—' ?>
                    </td>

                    <td class="date-cell">
                        <?=!empty($row['export_date'])? e( westernDigits((string)$row['export_date'])): '—'?>
                    </td>
                    <td>
                        <?= e($row['exporter_name']) ?: '—' ?>
                    </td>
                    <td>
                        <?= e($row['importer_name']) ?: '—' ?>
                    </td>
                    <td class="country-cell">
                        <?php $countryCode =trim((string)($row['import_country_code']?? ''));?>
                        <?=$countryCode !== ''? e($countriesEn[$countryCode]?? $countryCode): '—'?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="page-number">
        <?=e(westernDigits( (string)$pageNumbers[ 'import_export_page_' . ($iePageIndex + 1)]))?>
    </div>
</section>
<?php endforeach; ?>
<!-- =====================================================
     صفحة فارغة بعد الاستيراد والتصدير
===================================================== -->
<section class="page blank-page"></section>
<?php endif; ?>

<!-- =====================================================
     Pedigree Charts
===================================================== -->
<section class="page section-title-page" id="pedigree-charts-section">
    <h1>
        Pedigree Charts
    </h1>
    <div class="page-number">
        <?=e(westernDigits((string)$pedigreeChartsSectionPage))?>
    </div>

</section>
<!-- =====================================================
     صفحة مخطط نسب لكل خيل
===================================================== -->

<?php if (!$pedigreeRoots): ?>

<section class="page pedigree-chart-page">
    <div class="no-pedigree-data">
        No horses were found in the selected tattoo-number range.
    </div>
    <div class="page-number"><?=e(westernDigits((string)$pageNumbers['pedigree_chart_1']) )?>
    </div>
</section>
<?php else: ?>
<?php
$pedigreeRootPairs = array_chunk($pedigreeRoots,  2);?>

<?php foreach ($pedigreeRootPairs as $pedigreePageIndex => $horsePair): ?>

<section class="page pedigree-chart-page">
    <?php foreach ($horsePair as $rootHorse): ?>
        <?php
        $pedigreeGenerations =buildBookPedigreeGenerations( $rootHorse, $pedigreeHorseMap,4);
        $birthYear =!empty($rootHorse['birth_date'])? substr((string)$rootHorse['birth_date'],0,4 ): '';?>
        <div class="pedigree-horse-block">
            <!-- معلومات الخيل -->
            <table class="horse-book-info">
                <tr>
                    <td class="info-right">
                        <strong> <?= e((string)($rootHorse['english_name'] ?: $rootHorse['arabic_name'])) ?: '—' ?> </strong>
                        <?php if (!empty($rootHorse['governorate_name'])): ?>
                            -
                            <?= e((string)($rootHorse['governorate_name_en'] ?: $rootHorse['governorate_name'])) ?>
                        <?php endif; ?>
                    </td>

                    <td class="info-center">
                        <?= $rootHorse['gender'] === 'M' ? 'Stallion' : ( $rootHorse['gender'] === 'F'? 'Mare': '—')?>
                    </td>
                    <td class="info-left">
                        <?=!empty($rootHorse['tattoo_number']) ? e(westernDigits((string)$rootHorse['tattoo_number'] )): '—'?>   .أ
                    </td>
                </tr>
                <tr>
                    <td class="info-right">
                        <?= e((string)($rootHorse['halter_name_en'] ?: $rootHorse['halter_name'])) ?: '—' ?>
                    </td>

                    <td class="info-center">
                        <?= e(horseColorEn($rootHorse['color'])) ?: '—' ?>
                        <?php if ($birthYear !== ''): ?>
                            &nbsp;&nbsp;  <?= e( westernDigits( $birthYear) ) ?>
                        <?php endif; ?>
                    </td>

                    <td class="info-left">
                        <?= e((string)($rootHorse['owner_name_en'] ?: $rootHorse['owner_name'])) ?: '—' ?>
                    </td>
                </tr>
            </table>
            <!-- مخطط الأنساب حتى الجيل الرابع -->
            <div class="pedigree-chart">
                <?php for ($generationLevel = 1; $generationLevel <= 4; $generationLevel++): ?>
                    <div class="pedigree-generation g<?= $generationLevel ?>">
                        <?php $generationNodes =$pedigreeGenerations[ $generationLevel ] ?? []; ?>

                        <?php foreach ($generationNodes as $node): ?>
                            <?php $ancestor = $node['horse']; ?>
                            <div class="pedigree-person <?= !$ancestor ? 'empty' : '' ?>">
                                <?php if ($ancestor): ?>
                                    <div class="ped-name">
                                        <?= e((string)($ancestor['english_name'] ?: $ancestor['arabic_name'])) ?: '—' ?>
                                    </div>
                                    <div class="ped-number">
                                        <?=!empty($ancestor['tattoo_number']) ?  e(westernDigits((string)$ancestor['tattoo_number']) ): '—'?>  A. 
                                    </div>
                                <?php else: ?>
                                    <div class="ped-name"> — </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="page-number"><?=
        e(westernDigits((string)$pageNumbers['pedigree_chart_' . ($pedigreePageIndex + 1)] ) )?>
    </div>
</section>
<?php endforeach; ?>
<?php endif; ?>
</main>


<script src="<?= BASE_URL ?>/pedigree/js/book_print.js"></script>

</body>
</html>
