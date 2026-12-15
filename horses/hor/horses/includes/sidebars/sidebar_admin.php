<link rel="stylesheet" 
    href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/includes/sidebars/sidebar.css?v=3">
<button type="button" 
        class="sidebar-mobile-toggle" 
        id="sidebar-mobile-toggle" 
        aria-label="القائمة"
        aria-controls="department-sidebar" 
        aria-expanded="false">
        <span aria-hidden="true">☰</span>
</button>
<button type="button" 
        class="sidebar-mobile-overlay"  
        id="sidebar-mobile-overlay" 
        aria-label="إغلاق القائمة" 
        tabindex="-1">
</button>
<aside class="sidebar" id="department-sidebar">
    <div class="sidebar-brand">
        <div class="brand-mark">H</div>
        <div>
            <strong>نظام إدارة الخيول</strong>
            <span>مدير النظام</span>
        </div>
    </div>

    <nav class="sidebar-menu">

        <a class="menu-item <?= $activePage === 'dashboard' ? 'active' : '' ?>"
           href="<?= BASE_URL ?>/dashboard">لوحة التحكم</a>

        <?php $adminPages = ['users','activity','audit','create-website-admin']; ?>
        <div class="menu-group <?= in_array(($activePage ?? ''), $adminPages, true) ? 'open' : '' ?>">
            <button type="button" class="menu-group-title"
                    aria-expanded="<?= in_array(($activePage ?? ''), $adminPages, true) ? 'true' : 'false' ?>">
                <span>إدارة النظام</span><span class="arrow">⌄</span>
            </button>
            <div class="menu-group-items">
                <a class="menu-item <?= $activePage === 'users' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/users">إدارة المستخدمين</a>
                <a class="menu-item <?= $activePage === 'create-website-admin' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/create_website_admin">إضافة مدير موقع</a>
                <a class="menu-item <?= $activePage === 'activity' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/activity">نشاط المستخدمين</a>
                <a class="menu-item <?= $activePage === 'audit' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/audit_logs">سجل التعديلات</a>
                <a class="menu-item <?= $activePage === 'approvals' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/approvals">مركز الموافقات</a>
            </div>
        </div>

        <?php $registrationPages = ['owners','breeders','halters','horses','ownership-create']; ?>
        <div class="menu-group <?= in_array(($activePage ?? ''), $registrationPages, true) ? 'open' : '' ?>">
            <button type="button" class="menu-group-title"
                    aria-expanded="<?= in_array(($activePage ?? ''), $registrationPages, true) ? 'true' : 'false' ?>">
                <span>دائرة التسجيل</span><span class="arrow">⌄</span>
            </button>
            <div class="menu-group-items">
                <a class="menu-item <?= $activePage === 'owners' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/owners">المالكين</a>
                <a class="menu-item <?= $activePage === 'breeders' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/breeders">المولدين</a>
                <a class="menu-item <?= $activePage === 'halters' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/halters">الرسن</a>
                <a class="menu-item <?= $activePage === 'horses' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/all_horses">جميع الخيول</a>
                <a class="menu-item <?= $activePage === 'ownership-create' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/ownership_transfer">نقل الملكية</a>
            </div>
        </div>

        <?php $samplesPages = ['horse-create','samples','lab-results','excluded','resend','profile','reports']; ?>
        <div class="menu-group <?= in_array(($activePage ?? ''), $samplesPages, true) ? 'open' : '' ?>">
            <button type="button" class="menu-group-title"
                    aria-expanded="<?= in_array(($activePage ?? ''), $samplesPages, true) ? 'true' : 'false' ?>">
                <span>دائرة العينات</span><span class="arrow">⌄</span>
            </button>
            <div class="menu-group-items">
                <a class="menu-item <?= $activePage === 'horse-create' ? 'active' : '' ?>" href="<?= BASE_URL ?>/horses/create">إدخال خيل جديد</a>
                <a class="menu-item <?= $activePage === 'samples' ? 'active' : '' ?>" href="<?= BASE_URL ?>/samples/all_hores">الخيول والعينات</a>
                <a class="menu-item <?= $activePage === 'lab-results' ? 'active' : '' ?>" href="<?= BASE_URL ?>/samples/results">نتائج المخبر</a>
                <a class="menu-item <?= $activePage === 'excluded' ? 'active' : '' ?>" href="<?= BASE_URL ?>/samples/excluded">العينات المستبعدة</a>
                <a class="menu-item <?= $activePage === 'resend' ? 'active' : '' ?>" href="<?= BASE_URL ?>/samples/resend">إعادة الإرسال للمخبر</a>
                <a class="menu-item <?= $activePage === 'profile' ? 'active' : '' ?>" href="<?= BASE_URL ?>/horses/profile">الذاتية</a>
                <a class="menu-item <?= $activePage === 'reports' ? 'active' : '' ?>" href="<?= BASE_URL ?>/samples/reports">التقارير والطباعة</a>
            </div>
        </div>

        <?php $pedigreePages = ['pedigree-horses','pedigree-structure','pedigree-setting','horse-name-change']; ?>
        <div class="menu-group <?= in_array(($activePage ?? ''), $pedigreePages, true) ? 'open' : '' ?>">
            <button type="button" class="menu-group-title"
                    aria-expanded="<?= in_array(($activePage ?? ''), $pedigreePages, true) ? 'true' : 'false' ?>">
                <span>دائرة الأنساب</span><span class="arrow">⌄</span>
            </button>
            <div class="menu-group-items">
                <a class="menu-item <?= ($activePage ?? '') === 'pedigree-horses' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pedigree/horses">معلومات الخيول</a>
                <a class="menu-item <?= ($activePage ?? '') === 'pedigree-structure' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pedigree/pedigree">تشكيل بيانات الأنساب</a>
                <a class="menu-item <?= ($activePage ?? '') === 'pedigree-setting' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pedigree/book_settings_db">تعديل بيانات كتاب الأنساب</a>
                <a class="menu-item <?= ($activePage ?? '') === 'horse-name-change' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pedigree/horse_name_change">تغيير اسم الخيل</a>
            </div>
        </div>

        <?php $importExportPages = ['parties','party-create','transactions']; ?>
        <div class="menu-group <?= in_array(($activePage ?? ''), $importExportPages, true) ? 'open' : '' ?>">
            <button type="button" class="menu-group-title"
                    aria-expanded="<?= in_array(($activePage ?? ''), $importExportPages, true) ? 'true' : 'false' ?>">
                <span>دائرة الاستيراد والتصدير</span><span class="arrow">⌄</span>
            </button>
            <div class="menu-group-items">
                <a class="menu-item <?= $activePage === 'parties' ? 'active' : '' ?>" href="<?= BASE_URL ?>/parties/parties">المستوردين والمصدرين</a>
                <a class="menu-item <?= $activePage === 'party-create' ? 'active' : '' ?>" href="<?= BASE_URL ?>/parties/create_operation">إضافة عملية</a>
                <a class="menu-item <?= $activePage === 'transactions' ? 'active' : '' ?>" href="<?= BASE_URL ?>/parties/operations">سجل العمليات</a>
            </div>
        </div>

        <?php $eventsPages = ['events','event-create','event-horses']; ?>
        <div class="menu-group <?= in_array(($activePage ?? ''), $eventsPages, true) ? 'open' : '' ?>">
            <button type="button" class="menu-group-title"
                    aria-expanded="<?= in_array(($activePage ?? ''), $eventsPages, true) ? 'true' : 'false' ?>">
                <span>دائرة المهرجانات والفعاليات</span><span class="arrow">⌄</span>
            </button>
            <div class="menu-group-items">
                <a class="menu-item <?= $activePage === 'events' ? 'active' : '' ?>" href="<?= BASE_URL ?>/events/events">الفعاليات</a>
                <a class="menu-item <?= $activePage === 'event-create' ? 'active' : '' ?>" href="<?= BASE_URL ?>/events/create_event">إضافة فعالية</a>
                <a class="menu-item <?= $activePage === 'event-horses' ? 'active' : '' ?>" href="<?= BASE_URL ?>/events/event_horses">المشاركون</a>
            </div>
        </div>

        <div class="menu-divider"></div>

        <a class="menu-item <?= $activePage === 'change-password' ? 'active' : '' ?>"
           href="<?= BASE_URL ?>/change_password">تغيير كلمة المرور</a>

    </nav>

    <div class="sidebar-user">
        <div class="user-avatar"><?= htmlspecialchars(mb_substr($currentUser['full_name'], 0, 1), ENT_QUOTES, 'UTF-8') ?></div>
        <div class="user-info">
            <strong><?= htmlspecialchars($currentUser['full_name'], ENT_QUOTES, 'UTF-8') ?></strong>
            <span><?= htmlspecialchars($currentUser['role_name_ar'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <a class="logout-btn" href="<?= BASE_URL ?>/logout">خروج</a>
    </div>
</aside>
<script defer src="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/includes/sidebars/sidebar.js?v=3"></script>
