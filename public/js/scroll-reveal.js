document.addEventListener('DOMContentLoaded', () => {
    const elements = document.querySelectorAll('[data-reveal]');

    if (!elements.length) return;

    // Hormati preferensi pengguna yang mengurangi animasi.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        elements.forEach(element => {
            element.classList.add('is-revealed');
        });
        return;
    }

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px'
    });

    elements.forEach(element => {
        observer.observe(element);
    });
});
