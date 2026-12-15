<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';

$stmt = $pdo->query("
    SELECT
        e.id,
        e.arabic_name,
        e.english_name,
        e.event_type,
        e.location,
        e.start_date,
        e.end_date,
        e.notes
    FROM events e
    ORDER BY e.start_date ASC, e.id ASC
");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);


/*
 * صور ثابتة للفعاليات.
 * ضعي الصور داخل:
 * public_html/assets/events/
 *
 * event-1.jpg
 * event-2.jpg
 * event-3.jpg
 *
 * ويتم تكرارها بالترتيب على الفعاليات:
 * 1 ثم 2 ثم 3 ثم 1 ثم 2 ثم 3 ...
 */
$eventDisplayImages = [
    '/assets/event2.jpg',
    '/assets/event1.jpg',
    '/assets/event3.jpg',
];

$horsesStmt = $pdo->prepare("
    SELECT
        h.id,
        h.arabic_name,
        h.english_name,
        h.tattoo_number,
        (
            SELECT hi.image_url
            FROM horse_images hi
            WHERE hi.horse_id = h.id
            ORDER BY
                CASE WHEN hi.status = 0 THEN 0 ELSE 1 END,
                hi.id
            LIMIT 1
        ) AS main_image
    FROM event_horses eh
    INNER JOIN horses h
        ON h.id = eh.horse_id
    WHERE eh.event_id = ?
      AND h.tattoo_number REGEXP '^[0-9]+$'
      AND CAST(h.tattoo_number AS UNSIGNED) BETWEEN ? AND ?
    ORDER BY h.arabic_name
");

renderHeader('events', [
    'title' => 'الفعاليات والمهرجانات | مديرية الخيول',
    'description' => 'استعرض فعاليات ومهرجانات الخيول ومواعيدها والخيل المشاركة فيها.',
    'canonical' => '/events',
]);
?>

<section class="page-hero compact">
    <div class="container">
        <!--<span class="eyebrow">المناسبات الرسمية</span>-->
        <h1>الفعاليات والمهرجانات</h1>
        <!--<p>استعرض مواعيد الفعاليات والخيل المشاركة في كل فعالية.</p>-->
    </div>
</section>

<section class="events-section">
    <div class="container event-list">

        <?php if (!$events): ?>
            <div class="empty-state">
                <span>◫</span>
                <h2>لا توجد فعاليات مسجلة</h2>
            </div>
        <?php endif; ?>

        <?php foreach ($events as $eventIndex => $event): ?>
            <?php
            $horsesStmt->execute([(int)$event['id'], PUBLIC_HORSE_TATTOO_MIN, PUBLIC_HORSE_TATTOO_MAX]);
            $eventHorses = $horsesStmt->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <article class="event-card">
                <div class="event-main">

                    <div class="event-date-box">
                        <?php
                        $eventImage = $eventDisplayImages[
                            $eventIndex % count($eventDisplayImages)
                        ];
                        ?>
                        <img
                            src="<?= e($eventImage) ?>"
                            alt="<?= e($event['arabic_name']) ?>"
                            loading="lazy"
                        >
                    </div>

                    <div class="event-copy">
                        <div class="event-type"><?= e($event['event_type']) ?: 'فعالية خيول' ?></div>

                        <h2><?= e($event['arabic_name']) ?></h2>

                        <?php if (!empty($event['english_name'])): ?>
                            <p class="event-en"><?= e($event['english_name']) ?></p>
                        <?php endif; ?>

                        <div class="event-meta">
                            <span>
                                المكان:
                                <strong><?= e($event['location']) ?: '—' ?></strong>
                            </span>
                        </div>

                        <?php if (!empty($event['notes'])): ?>
                            <p class="event-notes"><?= e($event['notes']) ?></p>
                        <?php endif; ?>
                    </div>

                    <aside class="event-date-panel" aria-label="موعد الفعالية">
                        <span>موعد الفعالية</span>

                        <strong>
                            <?= e(date('d', strtotime($event['start_date']))) ?>
                        </strong>

                        <b>
                            <?= e(date('m / Y', strtotime($event['start_date']))) ?>
                        </b>

                        <?php if (!empty($event['end_date'])): ?>
                            <small>
                                حتى
                                <?= e(date('d / m / Y', strtotime($event['end_date']))) ?>
                            </small>
                        <?php endif; ?>
                    </aside>

                </div>

                <div class="event-horses">
                    <h3>الخيول المشاركة</h3>

                    <div class="event-horse-grid">
                        <?php foreach ($eventHorses as $horse): ?>
                            <a class="event-horse" href="/horse.php?id=<?= (int)$horse['id'] ?>">
                                <?php if (!empty($horse['main_image'])): ?>
                                    <img src="<?= e(websiteImageUrl($horse['main_image'])) ?>" alt="<?= e($horse['arabic_name']) ?>">
                                <?php else: ?>
                                    <div class="event-horse-placeholder">♞</div>
                                <?php endif; ?>

                                <span>
                                    <strong><?= e($horse['arabic_name']) ?></strong>
                                    <small>وشم <?= e($horse['tattoo_number']) ?></small>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </article>

        <?php endforeach; ?>

    </div>
</section>

<?php renderFooter(); ?>
