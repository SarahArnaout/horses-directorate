<?php
declare(strict_types=1);

require __DIR__ . '/common.php';
require_once __DIR__ . '/db.php';

$horseStats = [
    'total_horses' => 0,
    'total_owners' => 0,
    'total_events' => 0,
    'total_locations' => 0,
];

try {
    $horseStats['total_horses'] = (int)$pdo
        ->query("SELECT COUNT(*) FROM horses")
        ->fetchColumn();

    $horseStats['total_owners'] = (int)$pdo
        ->query("SELECT COUNT(*) FROM owners")
        ->fetchColumn();

    $horseStats['total_events'] = (int)$pdo
        ->query("SELECT COUNT(*) FROM events")
        ->fetchColumn();

    $horseStats['total_locations'] = (int)$pdo
        ->query("SELECT COUNT(*) FROM directorate_locations")
        ->fetchColumn();

} catch (Throwable $e) {
    // إبقاء الصفحة متاحة في حال حدوث مشكلة مؤقتة في قاعدة البيانات.
}
renderHeader('about', [
    'title' => 'من نحن | مديرية الخيول',
    'description' => 'تعرف على مديرية الخيول ودورها في تنظيم وتوثيق بيانات الخيول وأنسابها ومجالات عملها وخدماتها.',
    'canonical' => '/about-us',
]);
?>

<section class="about-page-title">
    <div class="container about-page-title-inner">
        <div>
            <!--<span class="eyebrow">مديرية الخيول</span>-->
            <h1>من نحن ...</h1>
            <!--<p>-->
            <!--    مرجع رسمي يعمل على تنظيم بيانات الخيول وتوثيق أنسابها،-->
            <!--    وتقديم المعلومات والخدمات المرتبطة بها ضمن منظومة دقيقة وموثوقة.-->
            <!--</p>-->
        </div>
        <!--<span class="about-page-number" aria-hidden="true">01</span>-->
    </div>
</section>

<section class="home-about" id="about">
    <div class="container">

        <div class="home-section-head">
    <span>مديرية الخيول في سوريا</span>
    <h2>مرجع وطني لتنظيم وتوثيق سجلات الخيول العربية الأصيلة</h2>
    <p>
        تُعنى مديرية الخيول في الجمهورية العربية السورية بتنظيم وتوثيق
        بيانات الخيول العربية الأصيلة، وحفظ سجلاتها وأنسابها، ومتابعة
        المعلومات المرتبطة بها بما يساهم في الحفاظ على أصالة الخيل العربي
        وصون إرثه التاريخي.
    </p>
</div>

<div class="home-about-grid">

<article class="home-about-main">
    <h3>من هي مديرية الخيول؟</h3>
    <p>
        مديرية الخيول هي الجهة المختصة بمتابعة وتنظيم شؤون تسجيل
        الخيول العربية الأصيلة في سوريا، وتوثيق بياناتها وأنسابها
        وملكيتها ضمن سجلات معتمدة، إضافة إلى متابعة الإجراءات
        المرتبطة بالتعريف بالخيول وحفظ معلوماتها بما يضمن دقة
        السجل واستمرارية توثيق الأنساب عبر الأجيال.
    </p>
</article>

<div class="home-vision-grid">

    <article class="home-vision-card">
        <div class="home-icon-box">♞</div>
        <h3>حماية الخيل العربي الأصيل</h3>
        <p>
            المحافظة على الخيول العربية الأصيلة في سوريا وصون
            أنسابها من خلال تسجيل البيانات وتوثيقها ومتابعتها
            وفق السجلات والإجراءات المعتمدة.
        </p>
    </article>

    <article class="home-vision-card">
        <div class="home-icon-box">▤</div>
        <h3>توثيق الأنساب والسجلات</h3>
        <p>
            بناء سجل مترابط للخيول المسجلة وتوثيق بيانات الآباء
            والأمهات والمواليد والملكية والمعلومات التعريفية،
            بما يضمن الحفاظ على تاريخ ونسب كل خيل.
        </p>
    </article>

</div>


</div>

<article class="home-ministry-goal">
    <div>
        <span>رسالتنا</span>
        <h3>ما هدف مديرية الخيول؟</h3>
    </div>
<p>
    تهدف المديرية إلى الحفاظ على الخيل العربي الأصيل في سوريا
    وحماية أنسابه، وتطوير منظومة تسجيل وتوثيق دقيقة وموثوقة،
    وتسهيل الوصول إلى بيانات الخيول وملكياتها وسجلات أنسابها،
    إلى جانب دعم الفعاليات والأنشطة المرتبطة بالخيل وتعزيز
    الخدمات الرقمية المقدمة للمربين والمالكين والمهتمين.
</p>
</article>


        <section class="home-live-stats" aria-labelledby="aboutStatsTitle">
            <div class="home-live-stats-head">
                <h3>إحصائيات السجل</h3>
                <!--<h3 id="aboutStatsTitle">أرقام مباشرة من قاعدة البيانات</h3>-->
                <!--<p>تُحدَّث هذه الأرقام تلقائياً وفق البيانات المسجلة في النظام.</p>-->
            </div>

            <div class="home-live-stats-grid">

                <article>
                    <strong
                        class="js-about-counter"
                        data-count="<?= (int)$horseStats['total_horses'] ?>"
                    >
                        <?= $horseStats['total_horses'] > 0 ? '1' : '0' ?>
                    </strong>
                    <span>عدد الخيول المسجلة</span>
                </article>

                <article>
                    <strong
                        class="js-about-counter"
                        data-count="<?= (int)$horseStats['total_owners'] ?>"
                    >
                        <?= $horseStats['total_owners'] > 0 ? '1' : '0' ?>
                    </strong>
                    <span>عدد المالكين</span>
                </article>
                <article>
    <strong
        class="js-about-counter"
        data-count="<?= (int)$horseStats['total_events'] ?>"
    >
        <?= $horseStats['total_events'] > 0 ? '1' : '0' ?>
    </strong>

    <span>عدد الفعاليات</span>
</article>

                <article>
                    <strong
                        class="js-about-counter"
                        data-count="<?= (int)$horseStats['total_locations'] ?>"
                    >
                        <?= $horseStats['total_locations'] > 0 ? '1' : '0' ?>
                    </strong>
                    <span>عدد أماكن المديرية</span>
                </article>

            </div>
        </section>

    </div>
</section>


<section class="home-work" id="work">
    <div class="container">

        <div class="home-section-head">
            <span>مجالات عملنا</span>

            <h2>ماذا تقوم به المديرية؟</h2>

            <p>
                مجموعة من المهام والخدمات التي تضع التوثيق والدقة
                والحفاظ على النَّسب في صميم العمل.
            </p>
        </div>

        <div class="home-service-cards">

            <article>
                <div class="home-icon-box">▤</div>

                <h3>تسجيل الخيول</h3>

                <p>
                    تنظيم بيانات الخيول المسجلة وحفظ معلوماتها
                    ضمن سجل واضح وموثوق.
                </p>
            </article>

            <article>
                <div class="home-icon-box">⌘</div>

                <h3>توثيق الأنساب</h3>

                <p>
                    ربط معلومات الآباء والأمهات والأجيال
                    وتقديم سجل نسب مترابط لكل خيل.
                </p>
            </article>

            <article>
                <div class="home-icon-box">✓</div>

                <h3>الملكية والبيانات</h3>

                <p>
                    متابعة بيانات الملكية والمعلومات الأساسية
                    المرتبطة بسجلات الخيول.
                </p>
            </article>

            <article>
                <div class="home-icon-box">✦</div>

                <h3>العينات والوشم</h3>

                <p>
                    تنظيم وتوثيق البيانات المرتبطة بالعينات
                    والوشم ضمن السجل المعتمد.
                </p>
            </article>

            <article>
                <div class="home-icon-box">◫</div>

                <h3>الفعاليات والمهرجانات</h3>

                <p>
                    تنظيم بيانات الفعاليات وتوثيق مشاركة الخيول
                    المسجلة والأنشطة المرتبطة بها.
                </p>
            </article>

            <article>
                <div class="home-icon-box">↗</div>

                <h3>الخدمات الرقمية</h3>

                <p>
                    تسهيل الوصول إلى البيانات والخدمات والمعلومات
                    الرسمية عبر منصة رقمية موحدة.
                </p>
            </article>

        </div>

    </div>
</section>


<section class="home-contact" id="contact">
    <div class="container">

        <div class="home-section-head">
            <span>تواصل معنا</span>

            <h2>يسعدنا استقبال استفساراتكم</h2>

            <p>
                للاستفسار عن التسجيل، الأنساب، الفعاليات أو خدمات المديرية،
                اختر وسيلة التواصل المناسبة أو أرسل رسالة عبر النموذج.
            </p>
        </div>

        <div class="home-contact-layout">

            <aside class="home-contact-info">
                <h3>بيانات التواصل</h3>

                <p>
                    يمكنكم التواصل معنا خلال أوقات الدوام الرسمي.
                </p>

                <div class="home-contact-list">

                    <div class="home-contact-item">
                        <b>☎</b>

                        <div>
                            <small>الهاتف</small>
                            <strong dir="ltr">+963 11 5410688</strong>
                        </div>
                    </div>

                    <div class="home-contact-item">
                        <b>✉</b>

                        <div>
                            <small>البريد الإلكتروني</small>
                            <strong dir="ltr">syriasaho@gmail.com</strong>
                        </div>
                    </div>

                    <div class="home-contact-item">
                        <b>⌖</b>

                        <div>
                            <small>الموقع</small>
                            <strong>
                                دمشق - الجمهورية العربية السورية
                            </strong>
                        </div>
                    </div>

                    <div class="home-contact-item">
                        <b>◷</b>

                        <div>
                            <small>ساعات الدوام</small>
                            <strong>
                                الأحد - الخميس | 08:00 - 15:00
                            </strong>
                        </div>
                    </div>

                </div>

                <div class="home-quick-actions">

                    <a href="https://wa.me/963992227206" target="_blank" rel="noopener noreferrer" aria-label="واتساب" title="واتساب">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12.04 2C6.52 2 2.03 6.48 2.03 12c0 1.76.46 3.48 1.34 4.99L2 22l5.14-1.35A9.96 9.96 0 0 0 12.04 22C17.56 22 22.05 17.52 22.05 12S17.56 2 12.04 2Zm0 18.18a8.1 8.1 0 0 1-4.13-1.13l-.3-.18-3.05.8.81-2.97-.19-.31A8.14 8.14 0 0 1 3.94 12c0-4.47 3.64-8.1 8.1-8.1 4.47 0 8.1 3.63 8.1 8.1s-3.63 8.18-8.1 8.18Zm4.44-6.07c-.24-.12-1.44-.71-1.66-.79-.22-.08-.38-.12-.54.12-.16.24-.63.79-.77.95-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.95-1.2a7.3 7.3 0 0 1-1.35-1.68c-.14-.24-.01-.37.11-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.31-.75-1.8-.2-.47-.4-.41-.54-.42h-.46c-.16 0-.42.06-.64.3-.22.24-.85.83-.85 2.03 0 1.19.87 2.35.99 2.51.12.16 1.71 2.61 4.15 3.66.58.25 1.03.4 1.38.51.58.18 1.11.16 1.53.1.47-.07 1.44-.59 1.64-1.15.2-.57.2-1.05.14-1.16-.06-.1-.22-.16-.46-.28Z"/></svg>
                    </a>
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="فيسبوك" title="فيسبوك">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 22v-9h3l.45-3.5H13.5V7.26c0-1.01.28-1.7 1.73-1.7H17V2.43c-.31-.04-1.36-.13-2.59-.13-2.56 0-4.31 1.56-4.31 4.43V9.5H7.2V13h2.9v9h3.4Z"/></svg>
                    </a>
                            </div>
            </aside>


            <div class="home-contact-form">
                <h3>أرسل رسالة</h3>

                <p>
                    أدخل بياناتك وسيتم تجهيز رسالة إلى
                    البريد الرسمي للمديرية.
                </p>

                <form id="contactForm">

                    <div class="home-form-grid">

                        <label>
                            الاسم الكامل *

                            <input
                                id="name"
                                type="text"
                                required
                                placeholder="أدخل الاسم الكامل"
                            >
                        </label>

                        <label>
                            رقم الهاتف

                            <input
                                id="phone"
                                type="tel"
                                placeholder="مثال: 09xxxxxxxx"
                            >
                        </label>

                        <label>
                            البريد الإلكتروني *

                            <input
                                id="email"
                                type="email"
                                required
                                placeholder="name@example.com"
                            >
                        </label>

                        <label>
                            موضوع الاستفسار *

                            <select id="topic" required>
                                <option value="" selected disabled>
                                    اختر موضوع الاستفسار
                                </option>

                                <option value="تسجيل خيل">
                                    تسجيل خيل
                                </option>

                                <option value="بيانات الأنساب">
                                    بيانات الأنساب
                                </option>

                                <option value="الملكية">
                                    الملكية
                                </option>

                                <option value="العينات والوشم">
                                    العينات والوشم
                                </option>

                                <option value="الفعاليات والمهرجانات">
                                    الفعاليات والمهرجانات
                                </option>

                                <option value="خدمات المديرية">
                                    خدمات المديرية
                                </option>

                                <option value="استفسار عام">
                                    استفسار عام
                                </option>
                            </select>
                        </label>

                        <label class="full">
                            الرسالة *

                            <textarea
                                id="message"
                                required
                                placeholder="اكتب تفاصيل استفسارك هنا..."
                            ></textarea>
                        </label>

                    </div>

                    <button
                        class="home-submit"
                        type="submit"
                    >
                        إرسال عبر البريد الإلكتروني
                    </button>

                </form>
            </div>

        </div>

    </div>
</section>


<script src="/assets/js/about-us.js" defer></script>

<?php renderFooter(); ?>
