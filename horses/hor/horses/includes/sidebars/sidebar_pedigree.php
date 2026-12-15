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
            <span>دائرة  الأنساب</span>
        </div>
    </div>

    <nav class="sidebar-menu">
        <a class="menu-item <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/dashboard">لوحة التحكم</a>
        <a class="menu-item <?= ($activePage ?? '') === 'pedigree-horses' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pedigree/horses">  معلومات الخيول </a>
        <a  class="menu-item <?= ($activePage ?? '') === 'pedigree-structure' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pedigree/pedigree"> تشكيل بيانات الأنساب</a>
        <a  class="menu-item <?= ($activePage ?? '') === 'pedigree-setting' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pedigree/book_settings_db"> تعديل بيانات كتاب الأنساب </a>
        <a  class="menu-item <?= ($activePage ?? '') === 'horse-name-change'? 'active' : '' ?>" href="<?= BASE_URL ?>/pedigree/horse_name_change"> تغير اسم الخيل </a>
         <a  class="menu-item <?= ($activePage ?? '') === 'name-change-book'? 'active' : '' ?>" href="<?= BASE_URL ?>/pedigree/name_change_book">كتاب تثبيت اسماء الخيول </a>
        
        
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
