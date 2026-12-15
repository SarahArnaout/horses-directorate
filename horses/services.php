<?php
declare(strict_types=1);

require __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';

$stmt = $pdo->query("
    SELECT
        id,
        title,
        short_description,
        slug,
        icon,
        image_url
    FROM services
    WHERE status = 'PUBLISHED'
    ORDER BY sort_order ASC, id DESC
");

$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

renderHeader('services', [
    'title' => 'خدمات مديرية الخيول | وزارة الزراعة',
    'description' => 'تعرّف على الخدمات والإجراءات التي تقدمها مديرية الخيول للمربين والمالكين والمهتمين بقطاع الخيول.',
    'canonical' => '/services',
]);
?>

<section class="services-intro">
    <div class="container services-intro-inner">

        <div class="services-intro-copy">
            <!--<span class="eyebrow">دليل الخدمات</span>-->

            <h1>خدمات مديرية الخيول</h1>

        </div>

        <!--<div class="services-intro-note" aria-label="عدد الخدمات المنشورة">-->
        <!--    <span>خدمات منشورة</span>-->
        <!--    <strong><?= count($services) ?></strong>-->
        <!--</div>-->

    </div>
</section>


<section class="services-catalog">
    <div class="container">

        <?php if (!$services): ?>

            <div class="empty-state">
                <h2>لا توجد خدمات منشورة حالياً</h2>
                <p>سيتم عرض الخدمات هنا بعد نشرها من إدارة الموقع.</p>
            </div>

        <?php else: ?>

            <div class="services-pro-grid">

                <?php foreach ($services as $index => $service): ?>

                    <article class="service-pro-card">

                        <a
                            href="/services/<?= e($service['slug']) ?>"
                            class="service-pro-link"
                        >

                            <div class="service-pro-top">

                        
                                <span class="service-pro-index">
                                    <?= str_pad(
                                        (string)($index + 1),
                                        2,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>
                                </span>

                            </div>


                            <?php if (!empty($service['image_url'])): ?>

                                <div class="service-pro-media">

                                    <img
                                        src="<?= e(
                                            websiteImageUrl(
                                                $service['image_url']
                                            )
                                        ) ?>"
                                        alt="<?= e($service['title']) ?>"
                                        loading="lazy"
                                    >

                                </div>

                            <?php endif; ?>


                            <div class="service-pro-body">

                                <h2>
                                    <?= e($service['title']) ?>
                                </h2>

                                <?php if (!empty($service['short_description'])): ?>

                                    <p>
                                        <?= e(
                                            $service['short_description']
                                        ) ?>
                                    </p>

                                <?php endif; ?>

                                <span class="service-pro-more">
                                    تفاصيل الخدمة
                                    <i aria-hidden="true">←</i>
                                </span>

                            </div>

                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</section>

<?php renderFooter(); ?>