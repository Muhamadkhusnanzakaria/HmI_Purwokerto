<section class="kahmi-directory" id="direktori-alumni">
    <div class="kahmi-directory-container">

        {{-- Header Direktori --}}
        <div class="kahmi-directory-heading" data-reveal>
            <div>
                <span class="kahmi-directory-eyebrow">
                    ALUMNI DIRECTORY
                </span>

                <h2>
                    Direktori <span>Alumni.</span>
                </h2>

                <p>
                    Kenali jejaring alumni KAHMI, temukan bidang keahlian,
                    dan buka peluang kolaborasi dalam satu ruang digital.
                </p>
            </div>

            <div class="kahmi-directory-counter">
                <span class="kahmi-counter-icon">◎</span>
                <div>
                    <strong id="kahmi-directory-total">0</strong>
                    <span>Profil ditampilkan</span>
                </div>
            </div>
        </div>

        {{-- Pencarian dan Filter --}}
        <div class="kahmi-directory-toolbar" data-reveal>

            <div class="kahmi-directory-search">
                <span class="kahmi-search-icon" aria-hidden="true">⌕</span>

                <input
                    type="search"
                    id="kahmi-alumni-search"
                    placeholder="Cari nama atau bidang keahlian..."
                    aria-label="Cari alumni">

                <button
                    type="button"
                    id="kahmi-clear-search"
                    aria-label="Hapus pencarian"
                    hidden>
                    ×
                </button>
            </div>

            <div class="kahmi-directory-filter">
                <label for="kahmi-alumni-field">Bidang keahlian</label>

                <select id="kahmi-alumni-field">
                    <option value="">Semua Bidang</option>
                    <option value="pendidikan">Pendidikan</option>
                    <option value="bisnis">Ekonomi & Bisnis</option>
                    <option value="hukum">Hukum</option>
                    <option value="teknologi">Teknologi</option>
                    <option value="sosial">Sosial & Kemasyarakatan</option>
                    <option value="lainnya">Bidang Lainnya</option>
                </select>
            </div>

        </div>

        {{-- Informasi Direktori --}}
        <div class="kahmi-directory-information" data-reveal>
            <span class="kahmi-directory-information-icon">i</span>

            <p>
                Direktori ini dirancang untuk menampilkan profil alumni
                yang telah diverifikasi dan memberikan persetujuan
                atas informasi yang dipublikasikan.
            </p>
        </div>


        {{-- Daftar Alumni Carousel --}}
        <div class="kahmi-directory-carousel">

            <div class="kahmi-carousel-navigation">
                <button
                    type="button"
                    class="kahmi-carousel-button"
                    data-carousel-direction="prev"
                    aria-label="Alumni sebelumnya">&#8592;</button>

                <button
                    type="button"
                    class="kahmi-carousel-button"
                    data-carousel-direction="next"
                    aria-label="Alumni berikutnya">&#8594;</button>
            </div>

            <div class="kahmi-carousel-track" id="kahmiAlumniCarousel">
                @forelse ($alumni as $profile)

                <article class="kahmi-alumni-card">
                    @if ($profile->photo && $profile->photo->path)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk($profile->photo->disk ?: 'public')->url($profile->photo->path) }}"
                        alt="Foto {{ $profile->full_name }}"
                        class="kahmi-alumni-photo"
                        loading="lazy">
                    @else
                    <div class="kahmi-alumni-photo-placeholder">
                        {{ strtoupper(substr($profile->full_name, 0, 1)) }}
                    </div>
                    @endif

                    <h3>{{ $profile->full_name }}</h3>

                    @if ($profile->profession)
                    <p>{{ $profile->profession }}</p>
                    @endif

                    @if ($profile->current_organization)
                    <p>{{ $profile->current_organization }}</p>
                    @endif

                    @if ($profile->graduation_year)
                    <span>
                        Tahun kaderisasi {{ $profile->graduation_year }}
                    </span>
                    @endif

                    @if ($profile->biography)
                    <p>{{ $profile->biography }}</p>
                    @endif
                </article>
                @empty
                <div class="kahmi-directory-empty">
                    <h3>Direktori Alumni</h3>
                    <p>Data alumni belum tersedia.</p>
                </div>
                @endforelse
            </div>
        </div>

        <div class="kahmi-pagination">
            {{ $alumni->links() }}
        </div>


    </div>

    {{-- Modal Profil Contoh --}}
    <div
        class="kahmi-profile-modal"
        id="kahmi-profile-modal"
        hidden
        role="dialog"
        aria-modal="true"
        aria-labelledby="kahmi-modal-title">
        <div class="kahmi-profile-modal-overlay" data-close-modal></div>

        <div class="kahmi-profile-modal-content">
            <button
                type="button"
                class="kahmi-modal-close"
                data-close-modal
                aria-label="Tutup">
                ×
            </button>

            <span class="kahmi-modal-label">CONTOH TAMPILAN PROFIL</span>

            <div class="kahmi-modal-avatar" id="kahmi-modal-avatar">
                ?
            </div>

            <h3 id="kahmi-modal-title">Contoh Profil Alumni</h3>

            <p id="kahmi-modal-description">
                Informasi profil alumni akan ditampilkan di sini.
            </p>

            <div class="kahmi-modal-notice">
                Ini hanya contoh tampilan. Data alumni sebenarnya
                akan ditampilkan setelah tersedia dan disetujui.
            </div>
        </div>
    </div>

</section>

{{-- JavaScript Direktori --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('kahmi-alumni-search');
        const fieldSelect = document.getElementById('kahmi-alumni-field');
        const clearButton = document.getElementById('kahmi-clear-search');
        const resetButton = document.getElementById('kahmi-reset-filter');
        const cards = Array.from(document.querySelectorAll('.kahmi-alumni-card'));
        const total = document.getElementById('kahmi-directory-total');
        const emptyState = document.getElementById('kahmi-directory-empty');

        const modal = document.getElementById('kahmi-profile-modal');
        const modalTitle = document.getElementById('kahmi-modal-title');
        const modalDescription = document.getElementById('kahmi-modal-description');
        const modalAvatar = document.getElementById('kahmi-modal-avatar');

        const profileExamples = {
            pendidikan: {
                title: 'Contoh Profil Alumni',
                description: 'Contoh penempatan informasi alumni di bidang pendidikan.',
                symbol: 'P'
            },
            bisnis: {
                title: 'Contoh Profil Alumni',
                description: 'Contoh penempatan informasi alumni di bidang ekonomi dan bisnis.',
                symbol: 'B'
            },
            hukum: {
                title: 'Contoh Profil Alumni',
                description: 'Contoh penempatan informasi alumni di bidang hukum.',
                symbol: 'H'
            },
            teknologi: {
                title: 'Contoh Profil Alumni',
                description: 'Contoh penempatan informasi alumni di bidang teknologi.',
                symbol: 'T'
            }
        };

        function filterAlumni() {
            const keyword = searchInput.value.trim().toLocaleLowerCase('id');
            const selectedField = fieldSelect.value;
            let visibleCount = 0;

            cards.forEach(function(card) {
                const name = (card.dataset.name || '').toLocaleLowerCase('id');
                const field = card.dataset.field || '';
                const expertise = (card.dataset.expertise || '').toLocaleLowerCase('id');

                const matchesKeyword = !keyword ||
                    name.includes(keyword) ||
                    expertise.includes(keyword);

                const matchesField = !selectedField ||
                    field === selectedField;

                const isVisible = matchesKeyword && matchesField;

                card.hidden = !isVisible;

                if (isVisible) {
                    visibleCount++;
                }
            });

            total.textContent = visibleCount;
            emptyState.hidden = visibleCount !== 0;
            clearButton.hidden = searchInput.value.length === 0;
        }

        searchInput.addEventListener('input', filterAlumni);
        fieldSelect.addEventListener('change', filterAlumni);

        clearButton.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.focus();
            filterAlumni();
        });

        resetButton.addEventListener('click', function() {
            searchInput.value = '';
            fieldSelect.value = '';
            filterAlumni();
        });

        document.querySelectorAll('.kahmi-alumni-detail').forEach(function(button) {
            button.addEventListener('click', function() {
                const profile = profileExamples[button.dataset.profile];

                if (!profile) {
                    return;
                }

                modalTitle.textContent = profile.title;
                modalDescription.textContent = profile.description;
                modalAvatar.textContent = profile.symbol;

                modal.hidden = false;
                document.body.classList.add('kahmi-modal-open');

                modal.querySelector('.kahmi-modal-close').focus();
            });
        });

        function closeModal() {
            modal.hidden = true;
            document.body.classList.remove('kahmi-modal-open');
        }

        modal.querySelectorAll('[data-close-modal]').forEach(function(element) {
            element.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && !modal.hidden) {
                closeModal();
            }
        });

        filterAlumni();
    });
</script>
@endpush
