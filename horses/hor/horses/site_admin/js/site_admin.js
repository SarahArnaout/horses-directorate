document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!form.matches('.site-admin-main form[data-confirm], .faq-admin-page form[data-confirm]')) return;
    if (!window.confirm(form.dataset.confirm)) event.preventDefault();
});
