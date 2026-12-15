<?php
declare(strict_types=1);

require __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';


$slug =
    trim(
        (string)(
            $_GET['slug']
            ?? ''
        )
    );

if ($slug === '' || !preg_match('/^[A-Za-z0-9-]{1,160}$/', $slug)) {
    http_response_code(404);
    renderHeader('articles', [
        'title' => 'الموضوع غير موجود | مديرية الخيول',
        'robots' => 'noindex,follow',
    ]);
    echo '<section class="page-hero compact"><div class="container"><h1>الموضوع غير موجود</h1></div></section>';
    renderFooter();
    exit;
}

$stmt = $pdo->prepare("
    SELECT
        *
    FROM articles

    WHERE slug = ?
      AND status = 'PUBLISHED'

    LIMIT 1
");

$stmt->execute([$slug]);

$article =
    $stmt->fetch(
        PDO::FETCH_ASSOC
    );


if (!$article) {

    http_response_code(404);

    renderHeader('articles');

    echo '
        <section class="page-hero compact">
            <div class="container">
                <h1>
                    الموضوع غير موجود
                </h1>
            </div>
        </section>
    ';

    renderFooter();

    exit;
}


$seoTitle = trim((string)$article['main_title']) . ' | مديرية الخيول';
$descriptionSource = trim((string)($article['subtitle'] ?? ''));
if ($descriptionSource === '') { $descriptionSource = trim((string)$article['content']); }
$seoDescription = trim(preg_replace('/\s+/u', ' ', strip_tags($descriptionSource)) ?? '');
if (mb_strlen($seoDescription, 'UTF-8') > 155) { $seoDescription = rtrim(mb_substr($seoDescription, 0, 154, 'UTF-8')) . '…'; }
$schema = [
    '@context' => 'https://schema.org',
    '@type' => $article['type'] === 'NEWS' ? 'NewsArticle' : 'Article',
    'headline' => $article['main_title'],
    'description' => $seoDescription,
    'datePublished' => $article['published_at'] ?: null,
    'dateModified' => $article['updated_at'] ?? $article['published_at'] ?? null,
    'mainEntityOfPage' => absoluteWebsiteUrl('/articles/' . $article['slug']),
    'publisher' => [
        '@type' => 'GovernmentOrganization',
        'name' => 'مديرية الخيول - وزارة الزراعة',
    ],
];
if (!empty($article['image_url'])) {
    $schema['image'] = [absoluteWebsiteUrl('/' . ltrim((string)$article['image_url'], '/'))];
}


$latestStmt = $pdo->prepare("
    SELECT id, type, main_title, subtitle, slug, image_url, published_at
    FROM articles
    WHERE status = 'PUBLISHED'
      AND id <> ?
    ORDER BY COALESCE(published_at, created_at) DESC, id DESC
    LIMIT 3
");
$latestStmt->execute([(int)$article['id']]);
$latestArticles = $latestStmt->fetchAll(PDO::FETCH_ASSOC);

$articleUrl = absoluteWebsiteUrl('/articles/' . $article['slug']);
$whatsappShareUrl = 'https://wa.me/?text=' . rawurlencode(
    trim((string)$article['main_title']) . "\n" . $articleUrl
);
$facebookShareUrl = 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($articleUrl);

renderHeader('articles', [
    'title' => $seoTitle,
    'description' => $seoDescription,
    'canonical' => '/articles/' . $article['slug'],
    'image' => $article['image_url'] ?: '/assets/logo.jpeg',
    'og_type' => 'article',
    'schema' => $schema,
]);
?>


<main class="article-detail-pro">
    <div class="container article-detail-pro-shell">

        <!--<a class="article-detail-pro-back" href="/articles">-->
        <!--    العودة إلى الأخبار والمقالات-->
        <!--    <span aria-hidden="true">←</span>-->
        <!--</a>-->

        <article class="article-detail-pro-card">
            <header class="article-detail-pro-header">
                <div class="article-detail-pro-meta">
                    <span class="article-detail-pro-kind">
                        <?= $article['type'] === 'NEWS' ? 'خبر' : 'مقال' ?>
                    </span>

                    <?php if (!empty($article['published_at'])): ?>
                        <time datetime="<?= e($article['published_at']) ?>">
                            <?= e(date('Y/m/d', strtotime($article['published_at']))) ?>
                        </time>
                    <?php endif; ?>
                </div>

                <h1><?= e($article['main_title']) ?></h1>

                <?php if (!empty($article['subtitle'])): ?>
                    <p class="article-detail-pro-subtitle">
                        <?= e($article['subtitle']) ?>
                    </p>
                <?php endif; ?>
            </header>

            <?php if (!empty($article['image_url'])): ?>
                <figure class="article-detail-pro-cover">
                    <img
                        src="<?= e(websiteImageUrl($article['image_url'])) ?>"
                        alt="<?= e($article['main_title']) ?>"
                    >
                </figure>
            <?php endif; ?>

            <div class="article-detail-pro-content">
                <?= nl2br(e($article['content'])) ?>
            </div>

            <footer class="article-detail-pro-footer">
                <div class="article-detail-pro-source">
                    <span>المصدر</span>
                    <strong>مديرية الخيول</strong>
                </div>

                <div class="article-detail-pro-share">
                    <span>مشاركة الموضوع</span>
                    <div>
                        <a
                            href="<?= e($whatsappShareUrl) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="مشاركة عبر واتساب"
                            title="مشاركة عبر واتساب"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path fill="currentColor" d="M12.04 2C6.52 2 2.03 6.48 2.03 12c0 1.76.46 3.48 1.34 4.99L2 22l5.14-1.35A9.96 9.96 0 0 0 12.04 22C17.56 22 22.05 17.52 22.05 12S17.56 2 12.04 2Zm0 18.18a8.1 8.1 0 0 1-4.13-1.13l-.3-.18-3.05.8.81-2.97-.19-.31A8.14 8.14 0 0 1 3.94 12c0-4.47 3.64-8.1 8.1-8.1 4.47 0 8.1 3.63 8.1 8.1s-3.63 8.18-8.1 8.18Zm4.44-6.07c-.24-.12-1.44-.71-1.66-.79-.22-.08-.38-.12-.54.12-.16.24-.63.79-.77.95-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.95-1.2a7.3 7.3 0 0 1-1.35-1.68c-.14-.24-.01-.37.11-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.31-.75-1.8-.2-.47-.4-.41-.54-.42h-.46c-.16 0-.42.06-.64.3-.22.24-.85.83-.85 2.03 0 1.19.87 2.35.99 2.51.12.16 1.71 2.61 4.15 3.66.58.25 1.03.4 1.38.51.58.18 1.11.16 1.53.1.47-.07 1.44-.59 1.64-1.15.2-.57.2-1.05.14-1.16-.06-.1-.22-.16-.46-.28Z"/>
                            </svg>
                        </a>

                        <a
                            href="<?= e($facebookShareUrl) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="مشاركة عبر فيسبوك"
                            title="مشاركة عبر فيسبوك"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path fill="currentColor" d="M13.5 22v-9h3l.45-3.5H13.5V7.26c0-1.01.28-1.7 1.73-1.7H17V2.43c-.31-.04-1.36-.13-2.59-.13-2.56 0-4.31 1.56-4.31 4.43V9.5H7.2V13h2.9v9h3.4Z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </footer>
        </article>

        <?php if ($latestArticles): ?>
            <section class="article-latest-pro" aria-labelledby="articleLatestTitle">
                <div class="article-latest-pro-head">
                    <div>
                        <span>تابع القراءة</span>
                        <h2 id="articleLatestTitle">أحدث المقالات والأخبار</h2>
                    </div>

                    <a href="/articles">عرض جميع الأخبار والمقالات</a>
                </div>

                <div class="article-latest-pro-grid">
                    <?php foreach ($latestArticles as $latest): ?>
                        <article class="article-latest-pro-card">
                            <a href="/articles/<?= e($latest['slug']) ?>">
                                <div class="article-latest-pro-media">
                                    <?php if (!empty($latest['image_url'])): ?>
                                        <img
                                            src="<?= e(websiteImageUrl($latest['image_url'])) ?>"
                                            alt="<?= e($latest['main_title']) ?>"
                                            loading="lazy"
                                        >
                                    <?php else: ?>
                                        <div class="article-latest-pro-placeholder">
                                            مديرية الخيول
                                        </div>
                                    <?php endif; ?>

                                    <span>
                                        <?= $latest['type'] === 'NEWS' ? 'خبر' : 'مقال' ?>
                                    </span>
                                </div>

                                <div class="article-latest-pro-body">
                                    <?php if (!empty($latest['published_at'])): ?>
                                        <time datetime="<?= e($latest['published_at']) ?>">
                                            <?= e(date('Y/m/d', strtotime($latest['published_at']))) ?>
                                        </time>
                                    <?php endif; ?>

                                    <h3><?= e($latest['main_title']) ?></h3>

                                    <?php if (!empty($latest['subtitle'])): ?>
                                        <p><?= e($latest['subtitle']) ?></p>
                                    <?php endif; ?>

                                    <strong>
                                        قراءة الموضوع
                                        <i aria-hidden="true">←</i>
                                    </strong>
                                </div>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

    </div>
</main>

<?php renderFooter(); ?>