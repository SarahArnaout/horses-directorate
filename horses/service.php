<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';

$slug = trim((string)($_GET['slug'] ?? ''));
if ($slug === '' || !preg_match('/^[A-Za-z0-9-]+$/', $slug)) {
    http_response_code(404);
    renderHeader('services', ['title' => 'الخدمة غير موجودة | مديرية الخيول', 'robots' => 'noindex,follow']);
    echo '<section class="page-hero compact"><div class="container"><h1>الخدمة غير موجودة</h1></div></section>';
    renderFooter();
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM services WHERE slug = ? AND status = 'PUBLISHED' LIMIT 1");
$stmt->execute([$slug]);
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$service) {
    http_response_code(404);
    renderHeader('services', ['title' => 'الخدمة غير موجودة | مديرية الخيول', 'robots' => 'noindex,follow']);
    echo '<section class="page-hero compact"><div class="container"><h1>الخدمة غير موجودة</h1><p>قد تكون الخدمة غير منشورة أو تم تغيير رابطها.</p></div></section>';
    renderFooter();
    exit;
}

$title = trim((string)$service['title']) . ' | مديرية الخيول';
$descriptionSource = trim((string)($service['short_description'] ?? '')) ?: trim((string)$service['content']);
$description = trim(preg_replace('/\s+/u', ' ', strip_tags($descriptionSource)) ?? '');
if (mb_strlen($description, 'UTF-8') > 155) $description = rtrim(mb_substr($description, 0, 154, 'UTF-8')) . '…';
if ($description === '') $description = 'تفاصيل خدمة ' . $service['title'] . ' المقدمة من مديرية الخيول.';

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'GovernmentService',
    'name' => $service['title'],
    'description' => $description,
    'provider' => ['@type' => 'GovernmentOrganization', 'name' => 'مديرية الخيول - وزارة الزراعة'],
];

renderHeader('services', [
    'title' => $title,
    'description' => $description,
    'canonical' => '/services/' . $service['slug'],
    'image' => $service['image_url'] ?: '/assets/logo.jpeg',
    'schema' => $schema,
]);

function serviceLines(?string $value): array {
    $value = trim((string)$value);
    if ($value === '') return [];
    return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $value) ?: [])));
}
?>

<section class="service-page-hero">
    <div class="container service-page-hero-grid">
        <div class="service-page-heading">
            <a href="/services" class="service-page-back">العودة إلى خدمات مديرية الخيول 
            </a>
            <!--<span class="eyebrow">خدمات المديرية</span>-->
            <h1><?= e($service['title']) ?></h1>
            <?php if (!empty($service['short_description'])): ?>
                <p><?= e($service['short_description']) ?></p>
            <?php endif; ?>
        </div>

        <?php if (!empty($service['image_url'])): ?>
            <div class="service-page-visual">
                <img src="<?= e(websiteImageUrl($service['image_url'])) ?>" alt="<?= e($service['title']) ?>">
            </div>
        <?php else: ?>
            <div class="service-page-symbol" aria-hidden="true"><?= e($service['icon'] ?: '◈') ?></div>
        <?php endif; ?>
    </div>
</section>

<section class="service-page-section">
    <div class="container service-page-layout">
        <article class="service-page-content">
            <section class="service-page-block service-page-intro-block">
                <div class="service-page-block-head">
                    <span>01</span>
                    <h2>نبذة عن الخدمة</h2>
                </div>
                <div class="service-page-rich"><?= nl2br(e($service['content'])) ?></div>
            </section>

            <?php if (!empty($service['beneficiaries'])): ?>
                <section class="service-page-block">
                    <div class="service-page-block-head"><span>02</span><h2>المستفيدون من الخدمة</h2></div>
                    <div class="service-page-rich"><?= nl2br(e($service['beneficiaries'])) ?></div>
                </section>
            <?php endif; ?>

            <?php foreach ([
                ['requirements', 'الشروط والمتطلبات', '03'],
                ['documents', 'الوثائق المطلوبة', '04'],
                ['steps', 'خطوات الحصول على الخدمة', '05'],
            ] as [$field, $heading, $number]): ?>
                <?php $lines = serviceLines($service[$field] ?? null); if ($lines): ?>
                    <section class="service-page-block">
                        <div class="service-page-block-head"><span><?= $number ?></span><h2><?= e($heading) ?></h2></div>
                        <ol class="service-page-list">
                            <?php foreach ($lines as $line): ?>
                                <li><span><?= e($line) ?></span></li>
                            <?php endforeach; ?>
                        </ol>
                    </section>
                <?php endif; ?>
            <?php endforeach; ?>

            <?php if (!empty($service['notes'])): ?>
                <section class="service-page-block service-page-note">
                    <div class="service-page-block-head"><span>!</span><h2>ملاحظات</h2></div>
                    <div class="service-page-rich"><?= nl2br(e($service['notes'])) ?></div>
                </section>
            <?php endif; ?>
        </article>

        <aside class="service-page-sidebar">
            <div class="service-info-card">
                <span class="service-info-kicker">معلومات الخدمة</span>
                <h2>معلومات سريعة</h2>
                <div class="service-info-row">
                    <span>المدة المتوقعة</span>
                    <strong><?= e($service['duration_text'] ?: 'حسب الإجراء') ?></strong>
                </div>
                <div class="service-info-row">
                    <span>الرسوم</span>
                    <strong><?= e($service['fees_text'] ?: 'تُحدد حسب الخدمة') ?></strong>
                </div>
                <div class="service-info-row">
                    <span>الجهة المقدمة</span>
                    <strong>مديرية الخيول</strong>
                </div>
                <a href="/services" class="service-info-link">عرض جميع الخدمات ←</a>
            </div>
        </aside>
    </div>
</section>

<?php renderFooter(); ?>
