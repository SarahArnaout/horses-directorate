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
            <span>دائرة التسجيل</span>
        </div>
    </div>

    <nav class="sidebar-menu">
        <a class="menu-item <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/dashboard">لوحة التحكم</a>
        <a class="menu-item <?= $activePage === 'horse-create' ? 'active' : '' ?>" href="<?= BASE_URL ?>/horses/create">إدخال خيل جديد</a>
        <a class="menu-item <?= $activePage === 'owners' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/owners">المالكين</a>
        <a class="menu-item <?= $activePage === 'stables' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/stables">الإسطبلات والمربط</a>
        <!--<a class="menu-item <?= $activePage === 'owner-create' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/owner_create">إضافة مالك</a>-->
        <a class="menu-item <?= $activePage === 'breeders' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/breeders">المولدين</a>
        <!--<a class="menu-item <?= $activePage === 'breeder-create' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/breeder_create">إضافة مولد</a>-->
        <a class="menu-item <?= $activePage === 'halters' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/halters">الرسن</a>
        <a class="menu-item <?= $activePage === 'horses' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/all_horses">جميع الخيول</a>
        <a class="menu-item <?= $activePage === 'ownership-create' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/ownership_transfer">نقل الملكية</a>
        <!--<a class="menu-item <?= $activePage === 'ownership-history' ? 'active' : '' ?>" href="<?= BASE_URL ?>/registration/ownership_transfer_with_history">تاريخ الملكية</a>-->
        <a class="menu-item <?= $activePage === 'profile' ? 'active' : '' ?>" href="<?= BASE_URL ?>/horses/profile">الذاتية</a>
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
