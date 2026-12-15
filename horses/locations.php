<?php
declare(strict_types=1);

require __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';

$stmt = $pdo->query("
    SELECT
        dl.id,
        dl.place_name,
        dl.supervisor_name,
        dl.phone,
        dl.address,
        dl.notes,
        dl.sort_order,
        g.name_ar AS governorate_name,
        g.name_en AS governorate_name_en
    FROM directorate_locations dl
    INNER JOIN governorates g
        ON g.id = dl.governorate_id
    WHERE dl.status = 'PUBLISHED'
    ORDER BY
        dl.sort_order ASC,
        g.name_ar ASC,
        dl.id ASC
");

$locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* SEO تلقائي */
$schemaItems = [];

foreach ($locations as $index => $location) {
    $item = [
        '@type' => 'GovernmentOffice',
        'name' => $location['place_name'],
        'telephone' => $location['phone'],
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => $location['governorate_name'],
            'addressCountry' => 'SY',
        ],
    ];

    if (!empty($location['address'])) {
        $item['address']['streetAddress'] = $location['address'];
    }

    $schemaItems[] = [
        '@type' => 'ListItem',
        'position' => $index + 1,
        'item' => $item,
    ];
}

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => 'أماكن مديرية الخيول في المحافظات',
    'description' => 'أماكن ونقاط عمل مديرية الخيول في المحافظات مع بيانات المشرفين وأرقام التواصل.',
    'mainEntity' => [
        '@type' => 'ItemList',
        'itemListElement' => $schemaItems,
    ],
];

renderHeader('locations', [
    'title' => 'أماكن مديرية الخيول في المحافظات | مديرية الخيول',
    'description' => 'أماكن ونقاط عمل مديرية الخيول في المحافظات، مع اسم المكان والمشرف والعنوان ورقم التواصل.',
    'canonical' => '/locations',
    'schema' => $schema,
]);
?>

<section class="locations-hero">
    <div class="container locations-hero-inner">
        <div>
            <span class="eyebrow">أماكن المديرية</span>
            <h1>أماكن مديرية الخيول في المحافظات</h1>
            <p>
                دليل مواقع ونقاط عمل مديرية الخيول في المحافظات، مع بيانات المشرفين
                والعناوين وأرقام التواصل.
            </p>
        </div>

        <div class="locations-count" aria-label="عدد المواقع المنشورة">
            <span>عدد المواقع</span>
            <strong><?= count($locations) ?></strong>
        </div>
    </div>
</section>


<section class="locations-section">
    <div class="container">

        <?php if (!$locations): ?>

            <div class="empty-state locations-empty">
                <h2>لا توجد أماكن منشورة حالياً</h2>
                <p>سيتم عرض أماكن المديرية هنا بعد إضافتها من إدارة الموقع.</p>
            </div>

        <?php else: ?>

            <div class="locations-grid">

                <?php foreach ($locations as $index => $location): ?>
                    <?php
                    $phoneHref = preg_replace('/[^\d+]/', '', (string)$location['phone']) ?? '';
                    ?>

                    <article class="location-card">

                        <div class="location-card-head">
                            <div>
                                <span class="location-label">المحافظة</span>
                                <h2><?= e($location['governorate_name']) ?></h2>
                            </div>

                            <span class="location-number">
                                <?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?>
                            </span>
                        </div>

                        <div class="location-place">
                            <span>المكان</span>
                            <strong><?= e($location['place_name']) ?></strong>
                        </div>

                        <div class="location-info-grid">

                            <div class="location-info-item">
                                <span>المشرف</span>
                                <strong><?= e($location['supervisor_name']) ?></strong>
                            </div>

                            <div class="location-info-item">
                                <span>رقم التواصل</span>
                                <?php if ($phoneHref !== ''): ?>
                                    <a href="tel:<?= e($phoneHref) ?>" dir="ltr">
                                        <?= e($location['phone']) ?>
                                    </a>
                                <?php else: ?>
                                    <strong><?= e($location['phone']) ?></strong>
                                <?php endif; ?>
                            </div>

                        </div>

                        <?php if (!empty($location['address'])): ?>
                            <div class="location-address">
                                <span>العنوان</span>
                                <p><?= e($location['address']) ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($location['notes'])): ?>
                            <div class="location-notes">
                                <?= nl2br(e($location['notes'])) ?>
                            </div>
                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</section>

<?php renderFooter(); ?>
