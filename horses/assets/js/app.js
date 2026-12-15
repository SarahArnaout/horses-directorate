document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.main-nav');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            nav.classList.toggle('open');
        });
    }

    const images = [...document.querySelectorAll('.gallery-image')];
    const prev = document.querySelector('.gallery-arrow.prev');
    const next = document.querySelector('.gallery-arrow.next');
    const currentLabel = document.getElementById('galleryCurrent');

    if (images.length > 1) {
        let current = 0;

        const show = (index) => {
            current = (index + images.length) % images.length;

            images.forEach((image, i) => {
                image.classList.toggle('active', i === current);
            });

            if (currentLabel) {
                currentLabel.textContent = String(current + 1);
            }
        };

        prev?.addEventListener('click', () => show(current - 1));
        next?.addEventListener('click', () => show(current + 1));
    }
});
