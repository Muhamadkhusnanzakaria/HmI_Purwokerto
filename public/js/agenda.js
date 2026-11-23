document.addEventListener('DOMContentLoaded', function () {
    const grid = document.getElementById('upcoming-agenda-grid');

    if (!grid) return;

    const cards = Array.from(
        grid.querySelectorAll('.upcoming-agenda-card')
    );

    const filters = document.querySelectorAll(
        '.upcoming-agenda-filter'
    );

    const searchInput = document.getElementById('agenda-search-input');
    const emptyState = document.getElementById('agenda-empty');
    const resetButton = document.getElementById('agenda-reset');

    const totalCount = document.getElementById('agenda-total-count');
    const visibleCount = document.getElementById('agenda-visible-count');
    const resultsTotal = document.getElementById('agenda-results-total');

    let activeCategory = 'semua';

    if (totalCount) totalCount.textContent = cards.length;
    if (resultsTotal) resultsTotal.textContent = cards.length;

    function applyFilters() {
        const keyword = (searchInput?.value || '')
            .trim()
            .toLowerCase();

        let count = 0;

        cards.forEach(function (card) {
            const category = card.dataset.category || '';
            const title = card.dataset.title || '';
            const text = card.textContent || '';

            const categoryMatches =
                activeCategory === 'semua' ||
                category === activeCategory;

            const searchMatches =
                `${title} ${text}`.toLowerCase().includes(keyword);

            const visible = categoryMatches && searchMatches;

            card.hidden = !visible;

            if (visible) count++;
        });

        if (visibleCount) visibleCount.textContent = count;
        if (totalCount) totalCount.textContent = count;

        if (emptyState) {
            emptyState.hidden = count > 0;
        }
    }

    filters.forEach(function (button) {
        button.addEventListener('click', function () {
            activeCategory = button.dataset.agendaFilter;

            filters.forEach(function (item) {
                const active = item === button;

                item.classList.toggle('active', active);
                item.setAttribute('aria-pressed', String(active));
            });

            applyFilters();
        });
    });

    searchInput?.addEventListener('input', applyFilters);

    resetButton?.addEventListener('click', function () {
        activeCategory = 'semua';

        if (searchInput) searchInput.value = '';

        filters.forEach(function (button) {
            const active = button.dataset.agendaFilter === 'semua';

            button.classList.toggle('active', active);
            button.setAttribute('aria-pressed', String(active));
        });

        applyFilters();
    });

    applyFilters();
});
