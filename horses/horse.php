<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';

$horseId = (int)($_GET['id'] ?? 0);

if ($horseId < 1) {
    http_response_code(404);
    renderHeader('horses', ['robots' => 'noindex,follow']);
    echo '<section class="page-hero compact"><div class="container"><h1>الخيل غير موجود</h1></div></section>';
    renderFooter();
    exit;
}

$stmt = $pdo->prepare("
    SELECT
        h.*,
        s.sample_number,
        s.lab_number,
        s.laboratory_result,

        g.name_ar AS governorate_name,

        ha.arabic_name AS halter_name_ar,
        ha.english_name AS halter_name_en,

        o.arabic_name AS owner_name_ar,
        o.english_name AS owner_name_en,

        b.arabic_name AS breeder_name_ar,
        b.english_name AS breeder_name_en

    FROM horses h

    LEFT JOIN samples s
        ON s.id = h.current_sample_id

    LEFT JOIN governorates g
        ON g.id = h.governorate_id

    LEFT JOIN halters ha
        ON ha.id = h.halter_id

    LEFT JOIN owners o
        ON o.id = h.current_owner_id

    LEFT JOIN breeders b
        ON b.id = h.breeder_id

    WHERE h.id = ?
      AND h.tattoo_number REGEXP '^[0-9]+$'
      AND CAST(h.tattoo_number AS UNSIGNED) BETWEEN ? AND ?

    LIMIT 1
");
$stmt->execute([$horseId, PUBLIC_HORSE_TATTOO_MIN, PUBLIC_HORSE_TATTOO_MAX]);
$horse = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$horse) {
    http_response_code(404);
    renderHeader('horses');
    echo '<section class="page-hero compact"><div class="container"><h1>الخيل غير موجود</h1><p>هذا السجل غير متاح للعرض العام.</p></div></section>';
    renderFooter();
    exit;
}

$imagesStmt = $pdo->prepare("
    SELECT image_url, status
    FROM horse_images
    WHERE horse_id = ?
    ORDER BY
        CASE WHEN status = 0 THEN 0 WHEN status = 1 THEN 1 ELSE 2 END,
        id
");
$imagesStmt->execute([$horseId]);
$images = $imagesStmt->fetchAll(PDO::FETCH_ASSOC);

function fetchHorseNode(PDO $pdo, ?int $id): ?array
{
    if (!$id) {
        return null;
    }

    $stmt = $pdo->prepare("
        SELECT
            id,
            arabic_name,
            english_name,
            tattoo_number,
            gender,
            birth_date,
            father_horse_id,
            mother_horse_id
        FROM horses
        WHERE id = ?
        LIMIT 1
    ");
    // Pedigree nodes are already linked to a public horse by trusted foreign keys.
    // Do not apply the public catalogue tattoo-range filter to ancestors, otherwise
    // valid parents/grandparents outside the current catalogue range appear as missing.
    $stmt->execute([$id]);

    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

$father = fetchHorseNode($pdo, !empty($horse['father_horse_id']) ? (int)$horse['father_horse_id'] : null);
$mother = fetchHorseNode($pdo, !empty($horse['mother_horse_id']) ? (int)$horse['mother_horse_id'] : null);

$fatherFather = $father ? fetchHorseNode($pdo, !empty($father['father_horse_id']) ? (int)$father['father_horse_id'] : null) : null;
$fatherMother = $father ? fetchHorseNode($pdo, !empty($father['mother_horse_id']) ? (int)$father['mother_horse_id'] : null) : null;
$motherFather = $mother ? fetchHorseNode($pdo, !empty($mother['father_horse_id']) ? (int)$mother['father_horse_id'] : null) : null;
$motherMother = $mother ? fetchHorseNode($pdo, !empty($mother['mother_horse_id']) ? (int)$mother['mother_horse_id'] : null) : null;

function pedigreeCard(?array $node, string $relation): void
{
?>
<div class="pedigree-card <?= $node ? '' : 'empty' ?>">
    <span class="relation-label"><?= e($relation) ?></span>
    <?php if ($node): ?>
        <strong><?= e($node['arabic_name']) ?></strong>
        <small><?= e($node['english_name']) ?></small>
        <div class="pedigree-meta">
            <span>الوشم: <?= e($node['tattoo_number']) ?: '—' ?></span>
            <span><?= e(genderText($node['gender'])) ?></span>
        </div>
    <?php else: ?>
        <strong>غير مسجل</strong>
    <?php endif; ?>
</div>
<?php
}

renderHeader('horses');
?>

<section class="horse-detail-section">
    <div class="container">

        <a class="back-link" href="horses.php">→ العودة إلى جميع الخيول</a>

        <div class="detail-grid">

            <div class="detail-gallery">
                <div class="gallery-stage">
                    <?php if ($images): ?>
                        <?php foreach ($images as $index => $image): ?>
                            <img
                                class="gallery-image <?= $index === 0 ? 'active' : '' ?>"
                                src="<?= e(websiteImageUrl($image['image_url'])) ?>"
                                alt="<?= e($horse['arabic_name']) ?>"
                                data-gallery-index="<?= $index ?>"
                            >
                        <?php endforeach; ?>

                        <?php if (count($images) > 1): ?>
                            <button class="gallery-arrow prev" type="button" aria-label="الصورة السابقة">
                               ‹ 
                            </button>
                            <button class="gallery-arrow next" type="button" aria-label="الصورة التالية">
                                ›
                                
                            </button>
                            <div class="gallery-counter">
                                <span id="galleryCurrent">1</span>
                                /
                                <span><?= count($images) ?></span>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="detail-placeholder">
                            <span>♞</span>
                            <p>لا توجد صور لهذا الخيل</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-info">
                <span class="eyebrow">بيانات الخيل</span>
                <h1><?= e($horse['arabic_name']) ?></h1>
                <div class="detail-en"><?= e($horse['english_name']) ?></div>

                <div class="detail-highlight">
                    <span>رقم الوشم</span>
                    <strong><?= e($horse['tattoo_number']) ?></strong>
                </div>

                <div class="info-grid">
                    <div><span>الجنس</span><strong><?= e(genderText($horse['gender'])) ?></strong></div>
                    <div><span>اللون</span><strong><?= e($horse['color']) ?></strong></div>
                    <div><span>تاريخ الميلاد</span><strong><?= e($horse['birth_date']) ?></strong></div>
                    <div><span>المحافظة</span><strong><?= e($horse['governorate_name']) ?: '—' ?></strong></div>
                    <div><span>الرسن</span><strong><?= e($horse['halter_name_ar']) ?: '—' ?></strong></div>
                    <div><span>المالك</span><strong><?= e($horse['owner_name_ar']) ?: '—' ?></strong></div>
                    <div><span>المولد</span><strong><?= e($horse['breeder_name_ar']) ?: '—' ?></strong></div>
                    <!--<div><span>رقم العينة</span><strong><?= e($horse['sample_number']) ?: '—' ?></strong></div>-->
                    <!--<div><span>رقم المختبر</span><strong><?= e($horse['lab_number']) ?: '—' ?></strong></div>-->
                    <!--<div><span>نتيجة المطابقة</span><strong><?= e(labResultText($horse['laboratory_result'])) ?></strong></div>-->
                    <!--<div><span>حالة الوشم</span><strong><?= e(tattooStatusText($horse['tattoo_status'])) ?></strong></div>-->
                    <div><span>التصنيف</span><strong><?= $horse['origin_type'] === 'FOREIGN' ? 'أجنبي' : 'عربي' ?></strong></div>
                </div>
            </div>
        </div>

        <section class="pedigree-public">
            <div class="section-heading center">
                <span class="eyebrow">شجرة الأنساب</span>
                <!--<h2>النسب حتى الجيل الثاني</h2>-->
                <!--<p>عرض الأب والأم والأجداد المرتبطين بهذا الخيل.</p>-->
            </div>

            <div class="public-tree">
                <div class="tree-row tree-root">
                    <?php pedigreeCard($horse, 'الخيل'); ?>
                </div>

                <div class="tree-connector vertical"></div>

                <div class="tree-row tree-parents">
                    <?php pedigreeCard($father, 'الأب'); ?>
                    <?php pedigreeCard($mother, 'الأم'); ?>
                </div>

                <div class="tree-connector wide"></div>

                <div class="tree-row tree-grandparents">
                    <?php pedigreeCard($fatherFather, 'أب الأب'); ?>
                    <?php pedigreeCard($fatherMother, 'أم الأب'); ?>
                    <?php pedigreeCard($motherFather, 'أب الأم'); ?>
                    <?php pedigreeCard($motherMother, 'أم الأم'); ?>
                </div>
            </div>
        </section>

    </div>
</section>

<?php renderFooter(); ?>
