<section class="commissariat-directory" id="direktori-komisariat">
    <div class="commissariat-directory-container">

        {{-- Header direktori --}}
        <div class="directory-header">
            <div class="directory-intro" data-reveal>
                <span class="directory-eyebrow">JARINGAN ORGANISASI</span>

                <h2>Daftar Komisariat</h2>

                <p>
                    Kenali jaringan komisariat HMI Cabang Purwokerto di
                    berbagai perguruan tinggi. Temukan informasi komisariat
                    berdasarkan nama, perguruan tinggi, atau lokasi.
                </p>
            </div>

            <div class="directory-tools">

                {{-- Pencarian --}}
                <form
                    class="directory-search"
                    id="commissariat-search-form"
                    role="search"
                    data-reveal>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 4.5 4.5"></path>
                    </svg>

                    <input
                        type="search"
                        id="commissariat-search"
                        placeholder="Cari komisariat, kampus, atau lokasi..."
                        aria-label="Cari komisariat, kampus, atau lokasi">

                    <button type="submit" aria-label="Cari komisariat">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="10.8" cy="10.8" r="6.8"></circle>
                            <path d="m16 16 4.5 4.5"></path>
                        </svg>
                    </button>
                </form>

                {{-- Filter jenis perguruan tinggi --}}
                <div
                    class="directory-filters"
                    aria-label="Filter jenis perguruan tinggi"
                    data-reveal>
                    <button
                        class="directory-filter is-active"
                        type="button"
                        data-filter="semua"
                        aria-pressed="true">
                        Semua
                    </button>

                    <button
                        class="directory-filter"
                        type="button"
                        data-filter="universitas"
                        aria-pressed="false">
                        Universitas
                    </button>

                    <button
                        class="directory-filter"
                        type="button"
                        data-filter="institut"
                        aria-pressed="false">
                        Institut
                    </button>

                    <button
                        class="directory-filter"
                        type="button"
                        data-filter="politeknik"
                        aria-pressed="false">
                        Politeknik
                    </button>

                    <button
                        class="directory-filter"
                        type="button"
                        data-filter="sekolah-tinggi"
                        aria-pressed="false">
                        Sekolah Tinggi
                    </button>
                </div>

            </div>
        </div>

        {{-- Informasi direktori --}}
        <div class="directory-notice" data-reveal>
            <span class="directory-notice-icon" aria-hidden="true">i</span>
            <p>
                Direktori menampilkan data komisariat aktif yang terdaftar
                pada sistem HMI Cabang Purwokerto.
            </p>
        </div>

        {{-- Daftar komisariat dari database --}}
        <div
            class="directory-grid"
            id="commissariat-grid"
            data-reveal>
            @forelse ($commissariates as $commissariat)

            @php
            $name = $commissariat->organization_name;

            $campus = $commissariat->university ?: 'Perguruan tinggi belum diisi';
            $location = $commissariat->address ?: 'Lokasi belum diisi';

            $campusLower = strtolower($campus);
            $type = 'lainnya';

            if (
            strpos($campusLower, 'universitas') !== false ||
            strpos($campusLower, 'unsoed') !== false ||
            strpos($campusLower, 'amikom') !== false ||
            strpos($campusLower, 'uin') !== false
            ) {
            $type = 'universitas';
            } elseif (strpos($campusLower, 'institut') !== false) {
            $type = 'institut';
            } elseif (strpos($campusLower, 'politeknik') !== false) {
            $type = 'politeknik';
            } elseif (strpos($campusLower, 'sekolah tinggi') !== false) {
            $type = 'sekolah-tinggi';
            }

            $typeLabels = [
            'universitas' => 'Universitas',
            'institut' => 'Institut',
            'politeknik' => 'Politeknik',
            'sekolah-tinggi' => 'Sekolah Tinggi',
            'lainnya' => 'Jenis kampus belum ditentukan',
            ];

            $words = preg_split('/\s+/', trim($name));
            $initial = '';

            foreach ($words as $word) {
            if ($word !== '') {
            $initial .= strtoupper(substr($word, 0, 1));
            }

            if (strlen($initial) >= 2) {
            break;
            }
            }
            @endphp


            <article
                class="directory-card"
                data-name="{{ mb_strtolower($name) }}"
                data-campus="{{ mb_strtolower($campus) }}"
                data-location="{{ mb_strtolower($location) }}"
                data-type="{{ $type }}">

                {{-- Placeholder foto kampus --}}
                <div class="directory-card-image">
                    @if (!empty($commissariat->photo))
                    <img
                        src="{{ asset('storage/' . $commissariat->photo) }}"
                        alt="Foto {{ $name }}"
                        loading="lazy">
                    @else
                    <div class="directory-image-placeholder">
                        <span class="placeholder-building">▥</span>
                        <span>Foto kampus</span>
                    </div>
                    @endif

                    <div class="directory-card-logo">
                        {{ $initial ?: 'HMI' }}
                    </div>
                </div>

                {{-- Informasi komisariat --}}
                <div class="directory-card-body">

                    <span class="directory-card-campus">
                        {{ $campus }}
                    </span>

                    <h3>{{ $name }}</h3>

                    <p class="directory-card-location">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path>
                            <circle cx="12" cy="10" r="2.5"></circle>
                        </svg>

                        {{ $location }}
                    </p>

                    <span class="directory-card-type">
                        {{ $typeLabels[$type] }}
                    </span>

                    @if ($commissariat->organization_slug)
                    <a
                        href="{{ url('/komisariat/' . $commissariat->organization_slug) }}"
                        class="directory-card-link"
                        aria-label="Lihat profil {{ $name }}">
                        Lihat profil
                        <span aria-hidden="true">→</span>
                    </a>
                    @else
                    <span class="directory-card-link">
                        Profil segera tersedia
                        <span aria-hidden="true">→</span>
                    </span>
                    @endif

                </div>
            </article>

            @empty

            <div class="directory-empty">
                <div class="directory-empty-icon" aria-hidden="true">
                    ⌕
                </div>

                <h3>Belum Ada Komisariat</h3>

                <p>
                    Belum ada data komisariat aktif yang dapat ditampilkan.
                    Silakan periksa kembali nanti.
                </p>
            </div>

            @endforelse
        </div>

        {{-- Pesan jika pencarian tidak menemukan hasil --}}
        <div class="directory-empty" id="directory-empty" hidden>
            <div class="directory-empty-icon" aria-hidden="true">⌕</div>

            <h3>Komisariat tidak ditemukan</h3>

            <p>
                Coba gunakan kata kunci lain atau pilih filter yang berbeda.
            </p>

            <button type="button" id="directory-reset">
                Reset pencarian
            </button>
        </div>

        {{-- Informasi jumlah hasil --}}
        <div class="directory-results" aria-live="polite">
            Menampilkan
            <strong id="directory-result-count">0</strong>
            komisariat.
        </div>

    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchForm = document.getElementById('commissariat-search-form');
        const searchInput = document.getElementById('commissariat-search');
        const filterButtons = document.querySelectorAll('.directory-filter');
        const cards = document.querySelectorAll(
            '#commissariat-grid .directory-card'
        );
        const grid = document.getElementById('commissariat-grid');
        const emptyState = document.getElementById('directory-empty');
        const resetButton = document.getElementById('directory-reset');
        const resultCount = document.getElementById('directory-result-count');

        if (
            !searchForm ||
            !searchInput ||
            !grid ||
            !emptyState ||
            !resetButton ||
            !resultCount
        ) {
            return;
        }

        let activeFilter = 'semua';

        function filterCommissariats() {
            const keyword = searchInput.value
                .trim()
                .toLocaleLowerCase('id');

            let visibleCount = 0;

            cards.forEach(function(card) {
                const name = card.dataset.name || '';
                const campus = card.dataset.campus || '';
                const location = card.dataset.location || '';
                const type = card.dataset.type || '';

                const searchableText = `${name} ${campus} ${location}`;

                const matchesSearch = searchableText.includes(keyword);

                const matchesFilter =
                    activeFilter === 'semua' ||
                    type === activeFilter;

                const isVisible = matchesSearch && matchesFilter;

                card.hidden = !isVisible;

                if (isVisible) {
                    visibleCount++;
                }
            });

            resultCount.textContent = visibleCount;

            /*
             * Pesan kosong hanya muncul jika memang tidak ada kartu
             * yang cocok dengan pencarian/filter.
             */
            emptyState.hidden = visibleCount !== 0;

            /*
             * Jika database tidak memiliki kartu, tampilkan pesan kosong
             * yang sudah disediakan oleh template Blade.
             */
            const noDatabaseCards = cards.length === 0;

            if (noDatabaseCards) {
                grid.hidden = false;
                emptyState.hidden = true;
            }
        }

        searchForm.addEventListener('submit', function(event) {
            event.preventDefault();
            filterCommissariats();
        });

        searchInput.addEventListener('input', filterCommissariats);

        filterButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                activeFilter = button.dataset.filter;

                filterButtons.forEach(function(item) {
                    const isActive = item === button;

                    item.classList.toggle('is-active', isActive);

                    item.setAttribute(
                        'aria-pressed',
                        String(isActive)
                    );
                });

                filterCommissariats();
            });
        });

        resetButton.addEventListener('click', function() {
            searchInput.value = '';
            activeFilter = 'semua';

            filterButtons.forEach(function(button) {
                const isActive = button.dataset.filter === 'semua';

                button.classList.toggle('is-active', isActive);

                button.setAttribute(
                    'aria-pressed',
                    String(isActive)
                );
            });

            filterCommissariats();
            searchInput.focus();
        });

        filterCommissariats();
    });
</script>
@endpush
