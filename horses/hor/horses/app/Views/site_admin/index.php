<?php
renderWebsiteAdminHead('لوحة المحتوى');

require $sidebarFile;
?>

<main class="site-admin-main">

    <div class="page-head">

        <div>
            <h1>إدارة الموقع</h1>

            <!--<p>-->
            <!--    إدارة المحتوى الظاهر على الموقع العام-->
            <!--    بشكل مستقل عن بيانات نظام الخيول.-->
            <!--</p>-->
        </div>

        <a
            class="btn-admin light"
            href="/"
            target="_blank"
        >
            فتح الموقع العام
        </a>

    </div>


    <div class="stats">

        <div class="stat">
            <span>الأخبار والمقالات</span>
            <strong><?= $totalArticles ?></strong>
        </div>

        <div class="stat">
            <span>المحتوى المنشور</span>
            <strong><?= $publishedArticles ?></strong>
        </div>

        <div class="stat">
            <span>خدمات المديرية</span>
            <strong><?= $totalServices ?></strong>
        </div>

        <div class="stat">
            <span>الخدمات المنشورة</span>
            <strong><?= $publishedServices ?></strong>
        </div>

        <div class="stat">
            <span>أماكن المديرية</span>
            <strong><?= $totalLocations ?></strong>
        </div>

        <div class="stat">
            <span>الأماكن المنشورة</span>
            <strong><?= $publishedLocations ?></strong>
        </div>

    </div>


    <div class="panel">

        <div class="panel-body">

            <h2
                data-page-style="index-local-style-1"
            >
                إجراءات سريعة
            </h2>

            <div class="actions">

                <a
                    class="btn-admin"
                    href="<?= BASE_URL ?>/site_admin/article_form"
                >
                    إضافة خبر / مقال
                </a>

                <a
                    class="btn-admin"
                    href="<?= BASE_URL ?>/site_admin/service_form"
                >
                    إضافة خدمة
                </a>

                <a
                    class="btn-admin"
                    href="<?= BASE_URL ?>/site_admin/location_form"
                >
                    إضافة مكان
                </a>

                <a
                    class="btn-admin light"
                    href="<?= BASE_URL ?>/site_admin/articles"
                >
                    إدارة الأخبار
                </a>

                <a
                    class="btn-admin light"
                    href="<?= BASE_URL ?>/site_admin/services"
                >
                    إدارة الخدمات
                </a>

                <a
                    class="btn-admin light"
                    href="<?= BASE_URL ?>/site_admin/locations"
                >
                    إدارة الأماكن
                </a>

            </div>

        </div>

    </div>

</main>

<?php renderWebsiteAdminFooter(); ?>
