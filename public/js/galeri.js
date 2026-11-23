document.addEventListener('DOMContentLoaded', function () {
    const grid = document.getElementById('gallery-grid');

    if (!grid) return;

    const cards = Array.from(grid.querySelectorAll('.gallery-card'));
    const filterButtons = document.querySelectorAll('.gallery-filter-btn');
    const searchInput = document.getElementById('gallery-search-input');

    const emptyState = document.getElementById('gallery-empty');
    const resetButton = document.getElementById('gallery-reset');

    const totalCount = document.getElementById('gallery-total-count');
    const visibleCount = document.getElementById('gallery-visible-count');
    const resultsTotal = document.getElementById('gallery-results-total');

    const lightbox = document.getElementById('gallery-lightbox');
    const lightboxImage = document.getElementById('gallery-lightbox-image');
    const lightboxTitle = document.getElementById('gallery-lightbox-title');
    const lightboxDescription = document.getElementById('gallery-lightbox-description');

    const closeButton = document.getElementById('gallery-lightbox-close');
    const previousButton = document.getElementById('gallery-lightbox-prev');
    const nextButton = document.getElementById('gallery-lightbox-next');

    let activeCategory = 'semua';
    let visibleCards = [];
    let currentIndex = 0;
    let previousFocus = null;

    if (resultsTotal) resultsTotal.textContent = cards.length;
    if (totalCount) totalCount.textContent = cards.length;

    function applyFilters() {
        const keyword = (searchInput?.value || '').trim().toLowerCase();

        visibleCards = cards.filter(function (card) {
            const category = card.dataset.category || '';
            const title = card.dataset.title || '';
            const text = card.textContent || '';

            const categoryMatches =
                activeCategory === 'semua' || category === activeCategory;

            const searchMatches =
                `${title} ${text}`.toLowerCase().includes(keyword);

            const matches = categoryMatches && searchMatches;

            card.hidden = !matches;

            return matches;
        });

        if (visibleCount) visibleCount.textContent = visibleCards.length;
        if (emptyState) emptyState.hidden = visibleCards.length > 0;

        if (totalCount) totalCount.textContent = visibleCards.length;

        if (lightbox && !lightbox.hidden) {
            closeLightbox();
        }
    }

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            activeCategory = button.dataset.galleryFilter;

            filterButtons.forEach(function (item) {
                const isActive = item === button;

                item.classList.toggle('active', isActive);
                item.setAttribute('aria-pressed', String(isActive));
            });

            applyFilters();
        });

        button.setAttribute(
            'aria-pressed',
            String(button.dataset.galleryFilter === activeCategory)
        );
    });

    searchInput?.addEventListener('input', applyFilters);

    resetButton?.addEventListener('click', function () {
        activeCategory = 'semua';

        if (searchInput) searchInput.value = '';

        filterButtons.forEach(function (button) {
            const isActive = button.dataset.galleryFilter === 'semua';

            button.classList.toggle('active', isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });

        applyFilters();
    });

    function openLightbox(card) {
        visibleCards = cards.filter(function (item) {
            return !item.hidden;
        });

        currentIndex = visibleCards.indexOf(card);

        if (currentIndex < 0) return;

        previousFocus = document.activeElement;

        showCurrentImage();

        lightbox.hidden = false;
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.classList.add('gallery-lightbox-open');

        closeButton?.focus();
    }

    function showCurrentImage() {
        const card = visibleCards[currentIndex];

        if (!card) return;

        const trigger = card.querySelector('[data-gallery-open]');

        if (!trigger) return;

        lightboxImage.src = trigger.dataset.image || '';
        lightboxImage.alt = trigger.dataset.title || 'Foto galeri';

        lightboxTitle.textContent = trigger.dataset.title || '';
        lightboxDescription.textContent = trigger.dataset.caption || '';

        previousButton.disabled = visibleCards.length < 2;
        nextButton.disabled = visibleCards.length < 2;
    }

    function closeLightbox() {
        if (!lightbox || lightbox.hidden) return;

        lightbox.hidden = true;
        lightbox.setAttribute('aria-hidden', 'true');

        lightboxImage.src = '';

        document.body.classList.remove('gallery-lightbox-open');

        if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus();
        }
    }

    function showPrevious() {
        if (visibleCards.length < 2) return;

        currentIndex =
            (currentIndex - 1 + visibleCards.length) % visibleCards.length;

        showCurrentImage();
    }

    function showNext() {
        if (visibleCards.length < 2) return;

        currentIndex = (currentIndex + 1) % visibleCards.length;

        showCurrentImage();
    }

    grid.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-gallery-open]');

        if (!trigger) return;

        const card = trigger.closest('.gallery-card');

        if (card) openLightbox(card);
    });

    closeButton?.addEventListener('click', closeLightbox);
    previousButton?.addEventListener('click', showPrevious);
    nextButton?.addEventListener('click', showNext);

    lightbox?.addEventListener('click', function (event) {
        if (event.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', function (event) {
        if (!lightbox || lightbox.hidden) return;

        if (event.key === 'Escape') closeLightbox();
        if (event.key === 'ArrowLeft') showPrevious();
        if (event.key === 'ArrowRight') showNext();
    });

    applyFilters();
});
