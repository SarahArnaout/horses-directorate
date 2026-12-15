document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('department-sidebar');
    const toggle = document.getElementById('sidebar-mobile-toggle');
    const overlay = document.getElementById('sidebar-mobile-overlay');
    if (!sidebar || !toggle || !overlay) return;
    const mobile = window.matchMedia('(max-width: 768px)');
    function setOpen(open, restoreFocus = false) {
        document.body.classList.toggle('sidebar-mobile-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        const label = toggle.querySelector('.sidebar-toggle-label');
        if (label) label.textContent = open ? 'إغلاق القائمة' : 'القائمة';
        toggle.setAttribute('aria-label', open ? 'إغلاق القائمة' : 'القائمة');
        if (restoreFocus) toggle.focus();
    }
    document.body.classList.add('sidebar-mobile-ready');
    toggle.addEventListener('click', () => setOpen(!document.body.classList.contains('sidebar-mobile-open')));
    overlay.addEventListener('click', () => setOpen(false, true));
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && document.body.classList.contains('sidebar-mobile-open')) setOpen(false, true); });
    mobile.addEventListener('change', () => setOpen(false));
    sidebar.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setOpen(false)));
const groups = document.querySelectorAll('.sidebar .menu-group');

    groups.forEach(function (group) {
        const button = group.querySelector('.menu-group-title');
        if (!button) return;

        button.addEventListener('click', function () {
            const willOpen = !group.classList.contains('open');

            groups.forEach(function (otherGroup) {
                if (otherGroup !== group) {
                    otherGroup.classList.remove('open');

                    const otherButton = otherGroup.querySelector('.menu-group-title');
                    if (otherButton) {
                        otherButton.setAttribute('aria-expanded', 'false');
                    }
                }
            });

            group.classList.toggle('open', willOpen);
            button.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });
    });
});
