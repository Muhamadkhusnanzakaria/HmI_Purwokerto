<section class="upcoming-agenda" id="agenda-mendatang">
    <div class="upcoming-agenda-container">

        <div class="upcoming-agenda-heading" data-reveal>
            <div class="upcoming-agenda-heading-content">
                <span class="upcoming-agenda-eyebrow">
                    <span></span>
                    KALENDER KEGIATAN
                </span>

                <h2>Agenda <span>Mendatang</span></h2>

                <p>
                    Temukan berbagai agenda kegiatan HMI Cabang
                    Purwokerto sebagai ruang perkaderan, pengembangan
                    intelektual, dan pengabdian kepada masyarakat.
                </p>
            </div>

            <div class="upcoming-agenda-counter">
                <strong id="agenda-total-count">{{ $upcomingEvents->count() }}</strong>
                <span>AGENDA</span>
            </div>
        </div>

        <div class="upcoming-agenda-toolbar" data-reveal>
            <div class="upcoming-agenda-filters" aria-label="Filter kategori agenda">
                <button type="button"
                    class="upcoming-agenda-filter active"
                    data-agenda-filter="semua"
                    aria-pressed="true">
                    Semua
                </button>
            </div>

            <label class="upcoming-agenda-search">
                <span aria-hidden="true">⌕</span>
                <input
                    type="search"
                    id="agenda-search-input"
                    placeholder="Cari agenda..."
                    aria-label="Cari agenda kegiatan">
            </label>
        </div>

        <div class="upcoming-agenda-grid" id="upcoming-agenda-grid" data-reveal>

            @forelse ($upcomingEvents as $event)
            @if ($event->featuredImage)
            <div class="upcoming-agenda-card-image">
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk($event->featuredImage->disk)->url($event->featuredImage->path) }}"
                    alt="{{ $event->featuredImage->alt_text ?? $event->title }}"
                    loading="lazy">
            </div>
            @endif

            <div class="upcoming-agenda-card-top">
                <span class="upcoming-agenda-category">
                    {{ $event->organization?->name ?? 'HMI' }}
                </span>

                <span class="upcoming-agenda-status">
                    Akan Datang
                </span>
            </div>

            <div class="upcoming-agenda-card-body">
                <div class="upcoming-agenda-date">
                    <span>JADWAL</span>
                    <strong>
                        {{ $event->starts_at?->translatedFormat('d M Y') ?? 'Belum ditentukan' }}
                    </strong>
                </div>

                <h3>{{ $event->title }}</h3>

                <p>
                    {{ \Illuminate\Support\Str::limit(strip_tags($event->description ?? 'Informasi kegiatan belum tersedia.'), 160) }}
                </p>

                <div class="upcoming-agenda-meta">
                    <span aria-hidden="true">◷</span>
                    <span>
                        {{ $event->starts_at?->translatedFormat('H.i') ?? 'Waktu belum ditentukan' }}
                        @if ($event->ends_at)
                        – {{ $event->ends_at->translatedFormat('H.i') }}
                        @endif
                    </span>
                </div>

                <div class="upcoming-agenda-meta">
                    <span aria-hidden="true">⌖</span>
                    <span>{{ $event->location ?: 'Lokasi belum ditentukan' }}</span>
                </div>
            </div>

            <div class="upcoming-agenda-card-footer">
                @if ($event->registration_url)
                <a href="{{ $event->registration_url }}"
                    target="_blank"
                    rel="noopener noreferrer">
                    INFORMASI / PENDAFTARAN ↗
                </a>
                @else
                <span>AGENDA KEGIATAN</span>
                <span class="upcoming-agenda-arrow" aria-hidden="true">↗</span>
                @endif
            </div>
            </article>
            @empty
            <p class="upcoming-agenda-no-data">
                Belum ada agenda kegiatan mendatang yang dipublikasikan.
            </p>
            @endforelse

        </div>

        <div class="upcoming-agenda-empty" id="agenda-empty" hidden data-reveal>
            <h3>Agenda Tidak Ditemukan</h3>
            <p>Coba gunakan kata kunci pencarian lainnya.</p>
            <button type="button" id="agenda-reset">
                Tampilkan Semua Agenda
            </button>
        </div>

        <div class="upcoming-agenda-results" data-reveal>
            Menampilkan
            <strong id="agenda-visible-count">{{ $upcomingEvents->count() }}</strong>
            dari
            <strong id="agenda-results-total">{{ $upcomingEvents->count() }}</strong>
            agenda
        </div>

    </div>
</section>
