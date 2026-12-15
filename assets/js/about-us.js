(() => {
    const counters = [...document.querySelectorAll('.js-about-counter')];

    if (!counters.length) return;

    const animateCounter = (element) => {
        const target = Math.max(0, Number(element.dataset.count || 0));

        if (element.dataset.animated === '1') return;
        element.dataset.animated = '1';

        if (target <= 0) {
            element.textContent = '0';
            return;
        }

        const duration = 1400;
        const startTime = performance.now();

        const draw = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const value = Math.max(1, Math.round(target * eased));

            element.textContent = value.toLocaleString('EN-SY');

            if (progress < 1) {
                requestAnimationFrame(draw);
            }
        };

        requestAnimationFrame(draw);
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, instance) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                animateCounter(entry.target);
                instance.unobserve(entry.target);
            });
        }, { threshold: 0.35 });

        counters.forEach((counter) => observer.observe(counter));
    } else {
        counters.forEach(animateCounter);
    }
})();

document
    .getElementById('contactForm')
    ?.addEventListener('submit', function (event) {
        event.preventDefault();

        const name = document
            .getElementById('name')
            .value
            .trim();

        const phone = document
            .getElementById('phone')
            .value
            .trim();

        const email = document
            .getElementById('email')
            .value
            .trim();

        const topic = document
            .getElementById('topic')
            .value;

        const message = document
            .getElementById('message')
            .value
            .trim();

        const subject = `استفسار من الموقع - ${topic}`;

        const body = [
            'السلام عليكم،',
            '',
            `الاسم: ${name}`,
            `رقم الهاتف: ${phone || 'غير مذكور'}`,
            `البريد الإلكتروني: ${email}`,
            `موضوع الاستفسار: ${topic}`,
            '',
            'الرسالة:',
            message
        ].join('\n');

        const mailUrl =
            'mailto:syriasaho@gmail.com'
            + `?subject=${encodeURIComponent(subject)}`
            + `&body=${encodeURIComponent(body)}`;

        window.location.href = mailUrl;
    });
