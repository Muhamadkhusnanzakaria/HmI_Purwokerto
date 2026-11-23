document.addEventListener('DOMContentLoaded', () => {
    const elements = document.querySelectorAll('[data-reveal]');

    if (!elements.length) {
        return;
    }

    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (reduceMotion || !('IntersectionObserver' in window)) {
        elements.forEach((element) => {
            element.classList.add('is-visible');
        });

        return;
    }

    document.documentElement.classList.add('motion-ready');

    const observer = new IntersectionObserver(
        (entries, currentObserver) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');

                currentObserver.unobserve(entry.target);
            });
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -35px 0px'
        }
    );

    elements.forEach((element) => {
        observer.observe(element);
    });
});

/* =========================================
   COUNT-UP ANIMATION
   HMI CABANG PURWOKERTO DIGITAL HUB
========================================= */

document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('[data-count]');

    if (!counters.length) {
        return;
    }

    const prefersReducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    function animateCounter(counter) {
        const target = Number(counter.dataset.count);
        const suffix = counter.dataset.suffix || '';
        const prefix = counter.dataset.prefix || '';

        if (!Number.isFinite(target)) {
            return;
        }

        if (prefersReducedMotion) {
            counter.textContent =
                prefix + target.toLocaleString('id-ID') + suffix;
            return;
        }

        const duration = 1800;
        const startTime = performance.now();

        function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);

            // Efek perlambatan menjelang angka akhir
            const easedProgress = 1 - Math.pow(1 - progress, 4);

            const currentValue = Math.floor(
                target * easedProgress
            );

            counter.textContent =
                prefix +
                currentValue.toLocaleString('id-ID') +
                suffix;

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent =
                    prefix +
                    target.toLocaleString('id-ID') +
                    suffix;
            }
        }

        requestAnimationFrame(updateCounter);
    }

    if (!('IntersectionObserver' in window)) {
        counters.forEach(animateCounter);
        return;
    }

    const observer = new IntersectionObserver(
        (entries, currentObserver) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                animateCounter(entry.target);
                currentObserver.unobserve(entry.target);
            });
        },
        {
            threshold: 0.5
        }
    );

    counters.forEach((counter) => {
        observer.observe(counter);
    });
});
