<?php
declare(strict_types=1);

require __DIR__ . '/common.php';

http_response_code(404);

renderHeader('', [
    'title' => 'الصفحة غير موجودة | مديرية الخيول',
    'description' => 'الصفحة المطلوبة غير موجودة أو تم نقلها.',
    'robots' => 'noindex,follow',
]);
?>

<main class="error-404-page">
    <div class="container error-404-shell">
        <section class="error-404-card" aria-labelledby="error404Title">
            <div class="error-404-code" aria-hidden="true">404</div>
            <span class="error-404-label">خطأ في الوصول</span>
            <h1 id="error404Title">الصفحة المطلوبة غير موجودة</h1>

            <p>
                قد يكون الرابط غير صحيح، أو تم نقل الصفحة، أو أنها لم تعد متاحة.
                يمكنك العودة إلى الصفحة الرئيسية أو متابعة تصفح الموقع.
            </p>

            <div class="error-404-actions">
                <a class="error-404-primary" href="/">العودة إلى الرئيسية</a>
                <a class="error-404-secondary" href="/horses.php">استعراض الخيول</a>
                <a class="error-404-secondary" href="/services">خدمات المديرية</a>
            </div>

            <div class="error-404-note">
                إذا كنت تعتقد أن هذا الرابط يجب أن يعمل، يمكنك التواصل مع المديرية.
            </div>
        </section>
    </div>
</main>

<?php renderFooter(); ?>
