<?php
declare(strict_types=1);

require __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';


$homeUpcomingEvents = [];

try {
    $homeEventsStmt = $pdo->query("
        SELECT
            id,
            arabic_name,
            english_name,
            event_type,
            location,
            start_date,
            end_date,
            notes
        FROM events
        WHERE start_date >= CURDATE()
        ORDER BY start_date ASC, id ASC
        LIMIT 3
    ");

    $homeUpcomingEvents = $homeEventsStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $homeUpcomingEvents = [];
}

/*
 * صور ثابتة لبطاقات الفعاليات في الصفحة الرئيسية.
 * ضعي الصور بهذه الأسماء داخل:
 * public_html/assets/events/
 *
 * home-event-1.jpg
 * home-event-2.jpg
 * home-event-3.jpg
 */
$homeEventImages = [
    '/assets/event2.jpg',
    '/assets/event1.jpg',
    '/assets/event3.jpg',
];


$homeServices = [];

try {
    $homeServicesStmt = $pdo->query("
        SELECT
            id,
            title,
            short_description,
            image_url,
            slug,
            sort_order
        FROM services
        WHERE status = 'PUBLISHED'
        ORDER BY sort_order ASC, id DESC
        LIMIT 3
    ");

    $homeServices = $homeServicesStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $homeServices = [];
}


$homeFaqs = [];

try {
    $homeFaqStmt = $pdo->query("
        SELECT
            id,
            question,
            answer
        FROM faqs
        WHERE status = 'PUBLISHED'
        ORDER BY sort_order ASC, id DESC
        LIMIT 6
    ");

    $homeFaqs = $homeFaqStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $homeFaqs = [];
}

renderHeader('home');
?>

<section class="hero-section">
    <div class="container hero-grid">

        <div class="hero-copy">
            <!--<span class="eyebrow">السجل الرسمي للخيول</span>-->

            <h1>أصالةٌ تُوثَّق، ونَسَبٌ يُحفظ للأجيال</h1>

            <p>
                نعتز بإرث الخيل الأصيل، ونعمل على صون أنسابه والحفاظ على مكانته
                <br>
                وقيمته للأجيال القادمة.
            </p>

            <div class="hero-actions">
                <a class="btn btn-primary" href="horses.php">
                    استعراض الخيول
                </a>

                <a class="btn btn-light" href="events.php">
                    الفعاليات القادمة
                </a>
            </div>
        </div>

        <div class="hero-media">
            <img src="assets/logo.jpg" alt="مديرية الخيول">

           
        </div>

    </div>
</section>

<section class="home-about-preview" id="about">
    <div class="container home-about-preview-grid">

        <div class="home-about-preview-media">
            <img src="assets/about us.jpeg" alt="مديرية الخيول - وزارة الزراعة">
        </div>

        <div class="home-about-preview-copy">
            <!--<span class="eyebrow">من نحن</span>-->
            <h2>مديرية الخيول - وزارة الزراعة</h2>

            <p>
                نعمل على تنظيم وتوثيق بيانات الخيول وأنسابها ضمن سجل رسمي موحد ودقيق،
                بما يحفظ هويتها ويعزز موثوقية المعلومات للمربين والمالكين والجهات المختصة.
            </p>

            <a class="home-about-more" href="/about-us">
                <span>المزيد عن المديرية</span>
                <b aria-hidden="true">←</b>
            </a>
        </div>

    </div>
</section>

<section class="home-faq" id="faq" aria-labelledby="homeFaqTitle">
    <div class="container">

        <div class="home-faq-head">
            <div>
                <span>الأسئلة الشائعة</span>
                <h2 id="homeFaqTitle">أسئلة قد تهمك</h2>
                <p>
                    إجابات مختصرة على أكثر الاستفسارات التي ترد إلى مديرية الخيول.
                </p>
            </div>
        </div>

        <?php if ($homeFaqs): ?>
            <div class="home-faq-list">
                <?php foreach ($homeFaqs as $faqIndex => $faq): ?>
                    <details class="home-faq-item" <?= $faqIndex === 0 ? 'open' : '' ?>>
                        <summary>
                            <span><?= e($faq['question']) ?></span>
                            <b aria-hidden="true">+</b>
                        </summary>

                        <div class="home-faq-answer">
                            <?= nl2br(e($faq['answer'])) ?>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="home-faq-empty">
                لا توجد أسئلة منشورة حالياً.
            </div>
        <?php endif; ?>

    </div>
</section>

<section class="home-upcoming-events" aria-labelledby="homeUpcomingEventsTitle">
    <div class="container">

        <div class="home-upcoming-events-head">
            <div>
                <span>الفعاليات القادمة</span>
                <h2 id="homeUpcomingEventsTitle">أقرب الفعاليات والمهرجانات</h2>
            </div>
        </div>

        <?php if ($homeUpcomingEvents): ?>
            <div class="home-upcoming-events-grid">
                <?php foreach ($homeUpcomingEvents as $eventIndex => $event): ?>
                    <article class="home-upcoming-event-card">
                        <a href="/events.php">
                            <div class="home-upcoming-event-media">
                                <img
                                    src="<?= e($homeEventImages[$eventIndex] ?? $homeEventImages[0]) ?>"
                                    alt="<?= e($event['arabic_name']) ?>"
                                    loading="lazy">
                                    
                                <span>
                                    <?= e($event['event_type'] ?: 'فعالية') ?>
                                </span>
                            </div>

                            <div class="home-upcoming-event-body">
                                <time datetime="<?= e($event['start_date']) ?>">
                                    <?= e(date('Y/m/d', strtotime($event['start_date']))) ?>
                                </time>

                                <h3><?= e($event['arabic_name']) ?></h3>

                                <?php if (!empty($event['location'])): ?>
                                    <p><?= e($event['location']) ?></p>
                                <?php elseif (!empty($event['notes'])): ?>
                                    <p><?= e($event['notes']) ?></p>
                                <?php endif; ?>

                                <strong>
                                    عرض باقي الفعاليات
                                    <i aria-hidden="true">←</i>
                                </strong>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="home-upcoming-events-empty">
                لا توجد فعاليات قادمة حالياً.
            </div>
        <?php endif; ?>

    </div>
</section>

<section class="home-services-showcase" aria-labelledby="homeServicesTitle">
    <div class="container">

        <div class="home-services-showcase-head">
            <div>
                <span>خدمات المديرية</span>
                <h2 id="homeServicesTitle">أبرز الخدمات المقدمة</h2>
                <p>
                    مجموعة من الخدمات الرسمية التي تقدمها مديرية الخيول
                    للمربين والمالكين والجهات ذات الصلة.
                </p>
            </div>

            <a href="/services">
                عرض جميع الخدمات
                <i aria-hidden="true">←</i>
            </a>
        </div>

        <?php if ($homeServices): ?>
            <div class="home-services-showcase-grid">

                <?php foreach ($homeServices as $service): ?>
                    <article class="home-service-showcase-card">

                        <a
                            class="home-service-showcase-media"
                            href="/services/<?= e($service['slug']) ?>"
                            aria-label="<?= e($service['title']) ?>"
                        >
                            <?php if (!empty($service['image_url'])): ?>
                                <img
                                    src="<?= e(websiteImageUrl($service['image_url'])) ?>"
                                    alt="<?= e($service['title']) ?>"
                                    loading="lazy"
                                >
                            <?php else: ?>
                                <div>
                                    <span>خدمة</span>
                                </div>
                            <?php endif; ?>
                        </a>

                        <div class="home-service-showcase-body">
                            <h3>
                                <a href="/services/<?= e($service['slug']) ?>">
                                    <?= e($service['title']) ?>
                                </a>
                            </h3>

                            <?php if (!empty($service['short_description'])): ?>
                                <p><?= e($service['short_description']) ?></p>
                            <?php endif; ?>

                            <a
                                class="home-service-showcase-link"
                                href="/services/<?= e($service['slug']) ?>"
                            >
                                تفاصيل الخدمة
                                <i aria-hidden="true">←</i>
                            </a>
                        </div>

                    </article>
                <?php endforeach; ?>

            </div>

            <div class="home-services-showcase-all">
                <a href="/services">
                    عرض جميع خدمات المديرية
                    <i aria-hidden="true">←</i>
                </a>
            </div>
        <?php else: ?>
            <div class="home-services-showcase-empty">
                لا توجد خدمات منشورة حالياً.
            </div>
        <?php endif; ?>

    </div>
</section>

<section class="contact-section" id="contact">
    <div class="container contact-card">

        <div class="contact-copy">
            <span class="eyebrow light-eyebrow">تواصل معنا</span>

            <h2>يسعدنا استقبال استفساراتكم</h2>

            <p>
                للاستفسار عن تسجيل الخيول، بيانات الأنساب، الفعاليات أو الخدمات
                المقدمة من المديرية، يمكن التواصل معنا عبر المعلومات التالية.
            </p>
        </div>

        <div class="contact-items">

            <div class="contact-item">
                <span>الهاتف</span>
                <strong> 5410688  (00963-11)</strong>
                
                <!--<strong>316 020 962 963+</strong>-->
                <!--<strong>+963 962 020 316</strong>-->
            </div>

            <div class="contact-item">
                <span>البريد الإلكتروني</span>
                <strong>syriasaho@gmail.com</strong>
            </div>

            <div class="contact-item">
                <span>الموقع</span>
                <strong>دمشق - الجمهورية العربية السورية</strong>
            </div>

            <div class="contact-item">
                <span>ساعات الدوام</span>
                <strong>الأحد - الخميس | 08:00 - 15:00</strong>
            </div>

        </div>

    </div>
</section>

<?php renderFooter(); ?>
