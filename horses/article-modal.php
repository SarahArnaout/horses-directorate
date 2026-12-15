<?php
declare(strict_types=1);

require __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';


$id = (int)($_GET['id'] ?? 0);

if ($id < 1) {
    http_response_code(404);
    echo '<div class="modal-error">تعذر العثور على الخبر.</div>';
    exit;
}

$stmt = $pdo->prepare("
    SELECT
        id,
        type,
        main_title,
        subtitle,
        content,
        image_url,
        slug,
        published_at

    FROM articles

    WHERE id = ?
      AND status = 'PUBLISHED'

    LIMIT 1
");

$stmt->execute([$id]);

$article =
    $stmt->fetch(
        PDO::FETCH_ASSOC
    );


if (!$article) {

    http_response_code(404);

    echo '
        <div class="modal-error">
            تعذر العثور على الخبر.
        </div>
    ';

    exit;
}
?>


<article class="modal-article">


    <?php if (
        !empty(
            $article['image_url']
        )
    ): ?>

        <div class="modal-article-image">

            <img
                src="<?= e(
                    websiteImageUrl(
                        $article['image_url']
                    )
                ) ?>"
                alt="<?= e(
                    $article['main_title']
                ) ?>"
            >

        </div>

    <?php endif; ?>


    <div class="modal-article-content">


        <div class="modal-article-meta">


            <span>

                <?= $article['type'] === 'NEWS'
                    ? 'خبر'
                    : 'مقال'
                ?>

            </span>


            <?php if (
                !empty(
                    $article['published_at']
                )
            ): ?>

                <time>

                    <?= e(
                        date(
                            'Y-m-d',
                            strtotime(
                                $article['published_at']
                            )
                        )
                    ) ?>

                </time>

            <?php endif; ?>


        </div>


        <h2 id="articleModalTitle">

            <?= e(
                $article['main_title']
            ) ?>

        </h2>


        <?php if (
            !empty(
                $article['subtitle']
            )
        ): ?>

            <h3>

                <?= e(
                    $article['subtitle']
                ) ?>

            </h3>

        <?php endif; ?>


        <div class="modal-article-text">

            <?= nl2br(
                e(
                    $article['content']
                )
            ) ?>

        </div>


        <div class="modal-editorial-footer">
            <a
                class="modal-full-link"
                href="/articles/<?= e($article['slug']) ?>"
            >
                فتح الصفحة الكاملة للموضوع
                <i aria-hidden="true">←</i>
            </a>
        </div>


    </div>


</article>