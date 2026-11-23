<section class="agenda-archive" id="arsip-agenda">
    <div class="agenda-archive-container">

        <div class="agenda-archive-header" data-reveal>
            <div class="agenda-archive-heading">
                <span class="agenda-archive-eyebrow">JEJAK PERGERAKAN</span>
                <h2>Arsip Kegiatan</h2>
                <p>
                    Menelusuri perjalanan kegiatan HMI Cabang Purwokerto
                    dalam membangun kader, organisasi, dan masyarakat.
                </p>
            </div>

            <div class="agenda-archive-total">
                <span class="archive-total-number">
                    {{ $archivedEvents->count() }}
                </span>
                <span class="archive-total-label">Arsip Kegiatan</span>
            </div>
        </div>

        <div class="agenda-archive-toolbar" data-reveal>
            <div class="archive-search-wrapper">
                <span class="archive-search-icon" aria-hidden="true">&#9906;</span>
                <input
                    type="search"
                    id="archiveSearch"
                    placeholder="Cari nama kegiatan..."
                    aria-label="Cari arsip kegiatan">
            </div>

            <div class="archive-filter-wrapper">
                <label for="archiveCategory">Organisasi:</label>
                <select id="archiveCategory">
                    <option value="semua">Semua organisasi</option>
                    @foreach ($archivedEvents->pluck('organization.name')->filter()->unique() as $organizationName)
                    <option value="{{ \Illuminate\Support\Str::slug($organizationName) }}">
                        {{ $organizationName }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="agenda-archive-grid" id="archiveGrid" data-reveal>
            @forelse ($archivedEvents as $event)
            @if ($event->featuredImage)
            <div class="agenda-archive-card-image">
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk($event->featuredImage->disk)->url($event->featuredImage->path) }}"
                    alt="{{ $event->featuredImage->alt_text ?? $event->title }}"
                    loading="lazy">
            </div>
            @endif

            <div class="agenda-archive-card-content">
                <span class="agenda-archive-card-category">
                    {{ $event->organization?->name ?? 'HMI' }}
                </span>

                <span class="agenda-archive-card-date">
                    {{ $event->starts_at?->translatedFormat('d F Y') ?? 'Tanggal tidak tersedia' }}
                </span>

                <h3>{{ $event->title }}</h3>

                <p>
                    {{ \Illuminate\Support\Str::limit(strip_tags($event->description ?? 'Informasi kegiatan tidak tersedia.'), 180) }}
                </p>

                @if ($event->location)
                <span>{{ $event->location }}</span>
                @endif

                @if ($event->registration_url)
                <a href="{{ $event->registration_url }}"
                    target="_blank"
                    rel="noopener noreferrer">
                    Lihat informasi ↗
                </a>
                @endif
            </div>
            </article>
            @empty
            <p class="agenda-archive-no-data">
                Belum ada kegiatan terdahulu yang dipublikasikan.
            </p>
            @endforelse
        </div>

        <div id="archiveEmpty" hidden>
            <h3>Arsip Tidak Ditemukan</h3>
            <p>Coba kata kunci atau pilihan organisasi lainnya.</p>
        </div>

    </div>
</section>
