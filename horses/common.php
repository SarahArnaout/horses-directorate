<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function websiteImageUrl(?string $path): string
{
    $path = trim((string)$path);

    if ($path === '') {
        return '';
    }

    if (preg_match('~^https://~i', $path)) {
        return filter_var($path, FILTER_VALIDATE_URL) ? $path : '';
    }

    // Do not emit mixed-content or unexpected schemes from database values.
    if (preg_match('~^[a-z][a-z0-9+.-]*://~i', $path)) {
        return '';
    }

    $path = str_replace('\\', '/', $path);
    $path = preg_replace('~^(?:\.\./)+~', '', $path) ?? $path;
    $path = ltrim($path, '/');

    $decodedPath = rawurldecode($path);
    if (str_contains($decodedPath, "\0") || preg_match('~(?:^|/)\.\.(?:/|$)~', $decodedPath)) {
        return '';
    }

    // Database image references are expected to point only to public assets/uploads.
    if (!preg_match('~^(?:assets|uploads)/~', $decodedPath)) {
        return '';
    }

    return '/' . $path;
}

function absoluteWebsiteUrl(string $path = '/'): string
{
    $baseUrl = APP_URL;

    // Never trust the request Host header when generating canonical/share URLs.
    return $baseUrl . '/' . ltrim($path, '/');
}

function genderText(?string $gender): string
{
    return $gender === 'M'
        ? 'حصان'
        : ($gender === 'F' ? 'فرس' : '—');
}

function tattooStatusText(?string $status): string
{
    return match ($status) {
        'TATTOOED' => 'تم الوشم',
        'PENDING_TATTOO' => 'قيد الوشم',
        'NOT_TATTOOED' => 'لم يتم الوشم',
        default => '—',
    };
}

function labResultText(?string $result): string
{
    return match ($result) {
        'BOTH_PARENTS_MATCH' => 'مطابق للأبوين',
        'MOTHER_EXCLUDED' => 'مستبعد الأم',
        'FATHER_EXCLUDED' => 'مستبعد الأب',
        'BOTH_PARENTS_EXCLUDED' => 'مستبعد الأبوين',
        'UNDER_TEST' => 'قيد الاختبار',
        default => '—',
    };
}

function navClass(string $current, string $page): string
{
    return $current === $page ? 'active' : '';
}

function renderHeader(
    string $current = 'home',
    array $seo = []
): void {

    $defaultTitle = 'مديرية الخيول - وزارة الزراعة';

    $defaultDescription =
        'البوابة الرسمية لمديرية الخيول - وزارة الزراعة في الجمهورية العربية السورية، لعرض الخيول المسجلة وأنسابها وفعالياتها وخدمات المديرية.';

    $title = trim(
        (string)($seo['title'] ?? $defaultTitle)
    );

    $description = trim(
        (string)($seo['description'] ?? $defaultDescription)
    );

    $canonicalPath = (string)(
        $seo['canonical']
        ?? ($_SERVER['REQUEST_URI'] ?? '/')
    );

    $canonicalPath = explode(
        '?',
        $canonicalPath,
        2
    )[0];

    $canonical = absoluteWebsiteUrl(
        $canonicalPath
    );

    $robots = trim(
        (string)($seo['robots'] ?? 'index,follow')
    );

    $image = (string)(
        $seo['image']
        ?? '/assets/logo.jpeg'
    );

    $imageUrl = preg_match(
        '~^https?://~i',
        $image
    )
        ? $image
        : absoluteWebsiteUrl($image);

    $ogType = (string)(
        $seo['og_type']
        ?? 'website'
    );

    $schema = $seo['schema'] ?? null;
?>
<!doctype html>

<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width,initial-scale=1"
    >

    <title><?= e($title) ?></title>

    <meta
        name="description"
        content="<?= e($description) ?>"
    >

    <meta
        name="robots"
        content="<?= e($robots) ?>"
    >

    <link
        rel="canonical"
        href="<?= e($canonical) ?>"
    >

    <link
        rel="icon"
        type="image/jpeg"
        href="/assets/logo.jpeg"
    >

    <link
        rel="shortcut icon"
        type="image/jpeg"
        href="/assets/logo.jpeg"
    >

    <!-- Open Graph -->

    <meta
        property="og:title"
        content="<?= e($title) ?>"
    >

    <meta
        property="og:description"
        content="<?= e($description) ?>"
    >

    <meta
        property="og:type"
        content="<?= e($ogType) ?>"
    >

    <meta
        property="og:url"
        content="<?= e($canonical) ?>"
    >

    <meta
        property="og:image"
        content="<?= e($imageUrl) ?>"
    >

    <meta
        property="og:image:alt"
        content="<?= e($title) ?>"
    >

    <meta
        property="og:site_name"
        content="مديرية الخيول"
    >

    <meta
        property="og:locale"
        content="ar_SY"
    >

    <!-- Twitter -->

    <meta
        name="twitter:card"
        content="summary_large_image"
    >

    <meta
        name="twitter:title"
        content="<?= e($title) ?>"
    >

    <meta
        name="twitter:description"
        content="<?= e($description) ?>"
    >

    <meta
        name="twitter:image"
        content="<?= e($imageUrl) ?>"
    >

    <!-- Fonts -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- Main CSS -->

    <link rel="stylesheet" href="/assets/css/common.css?v=<?= @filemtime(__DIR__ . '/assets/css/common.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/header.css?v=<?= @filemtime(__DIR__ . '/assets/css/header.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/home-hero.css?v=<?= @filemtime(__DIR__ . '/assets/css/home-hero.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/buttons.css?v=<?= @filemtime(__DIR__ . '/assets/css/buttons.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/home-hero-details.css?v=<?= @filemtime(__DIR__ . '/assets/css/home-hero-details.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/home-about.css?v=<?= @filemtime(__DIR__ . '/assets/css/home-about.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/contact.css?v=<?= @filemtime(__DIR__ . '/assets/css/contact.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/footer.css?v=<?= @filemtime(__DIR__ . '/assets/css/footer.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/page-hero.css?v=<?= @filemtime(__DIR__ . '/assets/css/page-hero.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/horses.css?v=<?= @filemtime(__DIR__ . '/assets/css/horses.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/horse.css?v=<?= @filemtime(__DIR__ . '/assets/css/horse.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/events.css?v=<?= @filemtime(__DIR__ . '/assets/css/events.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/responsive-shared.css?v=<?= @filemtime(__DIR__ . '/assets/css/responsive-shared.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/articles.css?v=<?= @filemtime(__DIR__ . '/assets/css/articles.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/editorial-services.css?v=<?= @filemtime(__DIR__ . '/assets/css/editorial-services.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/services.css?v=<?= @filemtime(__DIR__ . '/assets/css/services.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/locations.css?v=<?= @filemtime(__DIR__ . '/assets/css/locations.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/home-hero-overrides.css?v=<?= @filemtime(__DIR__ . '/assets/css/home-hero-overrides.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/header-overrides.css?v=<?= @filemtime(__DIR__ . '/assets/css/header-overrides.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/home-sections.css?v=<?= @filemtime(__DIR__ . '/assets/css/home-sections.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/home-about-shared.css?v=<?= @filemtime(__DIR__ . '/assets/css/home-about-shared.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/about-us.css?v=<?= @filemtime(__DIR__ . '/assets/css/about-us.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/about-responsive-shared.css?v=<?= @filemtime(__DIR__ . '/assets/css/about-responsive-shared.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/article.css?v=<?= @filemtime(__DIR__ . '/assets/css/article.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/home-events.css?v=<?= @filemtime(__DIR__ . '/assets/css/home-events.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/404.css?v=<?= @filemtime(__DIR__ . '/assets/css/404.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/home-faq.css?v=<?= @filemtime(__DIR__ . '/assets/css/home-faq.css') ?: time() ?>">
    <link rel="stylesheet" href="/assets/css/home-services.css?v=<?= @filemtime(__DIR__ . '/assets/css/home-services.css') ?: time() ?>">

    <?php if (is_array($schema)): ?>

        <script type="application/ld+json" nonce="<?= e(securityCspNonce()) ?>">
            <?= json_encode(
                $schema,
                JSON_UNESCAPED_UNICODE
                | JSON_UNESCAPED_SLASHES
                | JSON_HEX_TAG
                | JSON_HEX_AMP
                | JSON_HEX_APOS
                | JSON_HEX_QUOT
                | JSON_INVALID_UTF8_SUBSTITUTE
            ) ?>
        </script>

    <?php endif; ?>

</head>

<body>

<header class="site-header">

    <div class="container nav-shell">

        <!-- Logo -->

        <a class="brand" href="/">

            <span class="brand-mark">

                <img
                    src="/assets/logo.jpeg"
                    alt="شعار مديرية الخيول"
                >

            </span>

            <span>

                <strong>
                    الجمهورية العربية السورية
                </strong>

                <small>
                    مديرية الخيول - وزارة الزراعة
                </small>

            </span>

        </a>


        <!-- Mobile menu -->

        <button
            class="nav-toggle"
            type="button"
            aria-label="فتح القائمة"
        >
            ☰
        </button>


        <!-- Navigation -->

        <nav
            class="main-nav"
            aria-label="التنقل الرئيسي"
        >

            <!-- الرئيسية -->

            <a
                class="<?= navClass($current, 'home') ?>"
                href="/"
            >
                الرئيسية
            </a>


            <!-- الخيول -->

            <a
                class="<?= navClass($current, 'horses') ?>"
                href="/horses.php"
            >
                الخيول
            </a>


            <!-- أماكن المديرية -->

            <a
                class="<?= navClass($current, 'locations') ?>"
                href="/locations"
            >
                أماكن المديرية
            </a>


            <!-- من نحن -->

            <div class="nav-dropdown">

                <button
                    class="nav-dropdown-toggle <?= in_array(
                        $current,
                        ['aboutus', 'faq'],
                        true
                    ) ? 'active' : '' ?>"
                    type="button"
                    aria-haspopup="true"
                >

                    من نحن

                    <span
                        class="dropdown-arrow"
                        aria-hidden="true"
                    ></span>

                </button>


                <div class="nav-dropdown-menu">

                    <a
                        class="<?= navClass(
                            $current,
                            'aboutus'
                        ) ?>"
                        href="/about-us"
                    >
                        من نحن
                    </a>


                    <a href="/#faq">
                        الأسئلة الشائعة
                    </a>

                </div>

            </div>


            <!-- المركز الإعلامي -->

            <a
                class="<?= navClass($current, 'articles') ?>"
                href="/articles"
            >
                المركز الإعلامي
            </a>


            <!-- فعاليات & خدمات -->

            <div class="nav-dropdown">

                <button
                    class="nav-dropdown-toggle <?= in_array(
                        $current,
                        ['events', 'services'],
                        true
                    ) ? 'active' : '' ?>"
                    type="button"
                    aria-haspopup="true"
                >

                    فعاليات &amp; خدمات

                    <span
                        class="dropdown-arrow"
                        aria-hidden="true"
                    ></span>

                </button>


                <div class="nav-dropdown-menu">

                    <a
                        class="<?= navClass($current, 'events') ?>"
                        href="/events.php"
                    >
                        الفعاليات والمهرجانات
                    </a>

                    <a
                        class="<?= navClass($current, 'services') ?>"
                        href="/services"
                    >
                        خدمات المديرية
                    </a>

                </div>

            </div>


            <!-- تواصل معنا -->

           <a href="/about-us#contact">
    تواصل معنا
</a>

        </nav>

    </div>

</header>

<main>

<?php
}


function renderFooter(): void
{
?>

</main>


<footer class="site-footer">

    <div class="container footer-grid">

        <div>

            <div class="footer-brand">
                مديرية الخيول
            </div>

        </div>


        <div class="footer-links">

            <a href="/">
                الرئيسية
            </a>

            <a href="/horses.php">
                 الخيول
            </a>

            <a href="/services">
                خدمات المديرية
            </a>

            <a href="/locations">
                أماكن المديرية
            </a>

            <a href="/about-us">
                من نحن
            </a>

            <a href="/#faq">
                الأسئلة الشائعة
            </a>

            <a href="/articles">
                الأخبار والمقالات
            </a>

            <a href="/events.php">
                الفعاليات
            </a>

            <a href="/#contact">
                تواصل معنا
            </a>

        </div>

    </div>


    <div class="copyright">

        الموقع حاليًا في المرحلة التجريبية،
        وجميع البيانات المعروضة افتراضية
        ومخصصة لأغراض الاختبار والعرض فقط،
        وذلك لحين الإطلاق الرسمي للموقع.

    </div>

</footer>


<script
    src="/assets/js/app.js?v=<?= @filemtime(__DIR__ . '/assets/js/app.js') ?: time() ?>"
></script>

</body>
</html>

<?php
}