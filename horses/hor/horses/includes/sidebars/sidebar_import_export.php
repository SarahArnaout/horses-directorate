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
            <span>دائرة الاستيراد والتصدير</span>
        </div>
    </div>

    <nav class="sidebar-menu">
        <a class="menu-item <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/dashboard">لوحة التحكم</a>
        <a class="menu-item <?= $activePage === 'parties' ? 'active' : '' ?>" href="<?= BASE_URL ?>/parties/parties">المستوردين والمصدرين</a>
        <a class="menu-item <?= $activePage === 'party-create' ? 'active' : '' ?>" href="<?= BASE_URL ?>/parties/create_operation">إضافة عملية  </a>
        <!--<a class="menu-item <?= $activePage === 'export-create' ? 'active' : '' ?>" href="<?= BASE_URL ?>/exports/create">عملية تصدير</a>-->
        <!--<a class="menu-item <?= $activePage === 'import-create' ? 'active' : '' ?>" href="<?= BASE_URL ?>/imports/create">عملية استيراد</a>-->
        <a class="menu-item <?= $activePage === 'transactions' ? 'active' : '' ?>" href="<?= BASE_URL ?>/parties/operations">سجل العمليات</a>
         <a class="menu-item <?= $activePage === 'audit' ? 'active' : '' ?>" href="<?= BASE_URL ?>/audit_logs_all">سجل المتابعة  </a>
            
        <a class="menu-item <?= $activePage === 'change-password' ? 'active' : '' ?>" href="<?= BASE_URL ?>/change_password">تغيير كلمة المرور</a>
    <a class="menu-item <?= ($activePage ?? '') === 'my-approvals' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/my_approvals">موافقات الدائرة والطلبات المرفوضة</a>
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
