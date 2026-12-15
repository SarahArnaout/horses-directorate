<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';

$stmt = $pdo->query("\n    SELECT id, type, main_title, subtitle, slug, content, image_url, published_at\n    FROM articles\n    WHERE status = 'PUBLISHED'\n    ORDER BY published_at DESC, id DESC\n");
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

renderHeader('articles', [
    'title' => 'الأخبار والمقالات | مديرية الخيول',
    'description' => 'آخر أخبار مديرية الخيول والمقالات والموضوعات المتعلقة بالخيول والفعاليات والخدمات.',
    'canonical' => '/articles',
]);
?>

<section class="editorial-hero">
    <div class="container editorial-hero-inner">
        <div>
            <!--<span class="eyebrow">المركز الإعلامي</span>-->
            <h1>الأخبار والمقالات</h1>
            <!--<p>نافذة المديرية للأخبار الرسمية، التغطيات، والمقالات المتخصصة في شؤون الخيول.</p>-->
        </div>
        <div class="editorial-hero-mark" aria-hidden="true">أخبار</div>
    </div>
</section>

<section class="editorial-section">
    <div class="container">
        <div class="editorial-section-head">
            <span class="editorial-rule"></span>
        </div>

        <?php if (!$articles): ?>
            <div class="empty-state editorial-empty">
                <h2>لا توجد أخبار أو مقالات منشورة حالياً</h2>
                <p>سيظهر المحتوى هنا فور نشره من إدارة الموقع.</p>
            </div>
        <?php else: ?>
            <div class="editorial-grid">
                <?php foreach ($articles as $article): ?>
                    <article class="editorial-card">
                        <a
                            href="/articles/<?= e($article['slug']) ?>"
                            class="editorial-card-link">
                            
                            <div class="editorial-card-media">
                                <?php if (!empty($article['image_url'])): ?>
                                    <img
                                        src="<?= e(websiteImageUrl($article['image_url'])) ?>"
                                        alt="<?= e($article['main_title']) ?>"
                                        loading="lazy"
                                    >
                                <?php else: ?>
                                    <div class="editorial-card-placeholder"><span>مديرية الخيول</span></div>
                                <?php endif; ?>
                                <span class="editorial-kind"><?= $article['type'] === 'NEWS' ? 'خبر' : 'مقال' ?></span>
                            </div>

                            <div class="editorial-card-body">
                                <?php if (!empty($article['published_at'])): ?>
                                    <time class="editorial-date" datetime="<?= e($article['published_at']) ?>">
                                        <?= e(date('Y/m/d', strtotime($article['published_at']))) ?>
                                    </time>
                                <?php endif; ?>

                                <h2><?= e($article['main_title']) ?></h2>

                                <?php if (!empty($article['subtitle'])): ?>
                                    <p><?= e($article['subtitle']) ?></p>
                                <?php endif; ?>

                                <span class="editorial-read">
                                    قراءة الموضوع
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
