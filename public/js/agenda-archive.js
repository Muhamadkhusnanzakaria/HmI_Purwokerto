document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('archiveSearch');
    const categorySelect = document.getElementById('archiveCategory');
    const archiveGrid = document.getElementById('archiveGrid');
    const emptyState = document.getElementById('archiveEmpty');

    if (!searchInput || !categorySelect || !archiveGrid || !emptyState) {
        return;
    }

    const cards = Array.from(
        archiveGrid.querySelectorAll('.archive-card')
    );

    function filterArchives() {
        const keyword = searchInput.value
            .trim()
            .toLowerCase();

        const selectedCategory = categorySelect.value;
        let visibleCount = 0;

        cards.forEach(function (card) {
            const title = card.dataset.title || '';
            const category = card.dataset.category || '';

            const matchesKeyword = title.includes(keyword);

            const matchesCategory =
                selectedCategory === 'all' ||
                category === selectedCategory;

            const isVisible = matchesKeyword && matchesCategory;

            card.hidden = !isVisible;

            if (isVisible) {
                visibleCount++;
            }
        });

        emptyState.hidden = visibleCount > 0;
    }

    searchInput.addEventListener('input', filterArchives);
    categorySelect.addEventListener('change', filterArchives);
});
