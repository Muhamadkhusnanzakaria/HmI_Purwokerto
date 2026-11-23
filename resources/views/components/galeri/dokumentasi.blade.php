<section class="gallery-documentation" id="galeri-dokumentasi">
    <div class="gallery-documentation-container">

        {{-- Section Heading --}}
        <div class="gallery-section-heading" data-reveal>
            <div class="gallery-section-heading-content">
                <span class="gallery-section-label">
                    <span class="gallery-section-label-line"></span>
                    ARSIP VISUAL ORGANISASI
                </span>

                <h2>Jejak Perjalanan <span>dan Pergerakan</span></h2>

                <p>
                    Potret perjalanan HMI Cabang Purwokerto dalam
                    perkaderan, pengembangan intelektual, organisasi,
                    dan pengabdian kepada masyarakat.
                </p>
            </div>

            <div class="gallery-total">
                <span id="gallery-total-count">{{ $galleries->count() }}</span>
                <small>DOKUMENTASI</small>
            </div>
        </div>

        {{-- Search and Filter --}}
        <div class="gallery-toolbar" data-reveal>

            <div class="gallery-filter-list" aria-label="Filter kategori galeri">
                <button type="button"
                    class="gallery-filter-btn active"
                    data-gallery-filter="semua">
                    Semua
                </button>

                <button type="button"
                    class="gallery-filter-btn"
                    data-gallery-filter="perkaderan">
                    Perkaderan
                </button>

                <button type="button"
                    class="gallery-filter-btn"
                    data-gallery-filter="organisasi">
                    Organisasi
                </button>

                <button type="button"
                    class="gallery-filter-btn"
                    data-gallery-filter="pengabdian">
                    Pengabdian
                </button>

                <button type="button"
                    class="gallery-filter-btn"
                    data-gallery-filter="diskusi">
                    Diskusi & Kajian
                </button>
            </div>

            <div class="gallery-search">
                <span aria-hidden="true">⌕</span>

                <input
                    type="search"
                    id="gallery-search-input"
                    placeholder="Cari dokumentasi..."
                    aria-label="Cari dokumentasi galeri">
            </div>

        </div>


        {{-- Gallery Grid --}}
        <div class="gallery-grid" id="gallery-grid" data-reveal>
            @foreach ($galleries as $gallery)
            @php
            $cover = $gallery->items->first()?->mediaAsset;

            $categoryLabels = [
            'perkaderan' => 'Perkaderan',
            'organisasi' => 'Organisasi',
            'pengabdian' => 'Pengabdian',
            'diskusi' => 'Diskusi & Kajian',
            ];

            $category = $gallery->category ?? 'organisasi';

            $imageUrl = $cover
            ? \Illuminate\Support\Facades\Storage::disk(
            $cover->disk
            )->url($cover->path)
            : null;
            @endphp

            <article
                class="gallery-card"
                data-category="{{ $category }}"
                data-title="{{ $gallery->title }}">

                <button
                    type="button"
                    class="gallery-card-image"
                    data-gallery-open
                    data-image="{{ $imageUrl ?? '' }}"
                    data-title="{{ $gallery->title }}"
                    data-caption="{{ $gallery->description ?? '' }}">

                    @if ($imageUrl)
                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $cover->alt_text ?: $gallery->title }}"
                        loading="lazy">
                    @else
                    <div class="gallery-empty-icon">
                        Foto belum tersedia
                    </div>
                    @endif

                    <span class="gallery-card-overlay">
                        <span class="gallery-card-view" aria-hidden="true">
                            ↗
                        </span>
                    </span>
                </button>

                <div class="gallery-card-info">
                    <span class="gallery-card-category">
                        {{ $categoryLabels[$category] ?? ucfirst($category) }}
                    </span>

                    <h3>{{ $gallery->title }}</h3>

                    <p>{{ $gallery->description ?: 'Dokumentasi kegiatan organisasi.' }}</p>

                    @if ($gallery->event_date)
                    <small>{{ $gallery->event_date->format('d M Y') }}</small>
                    @endif
                </div>
            </article>
            @endforeach
        </div>

        {{-- Empty State --}}
        <div class="gallery-empty" id="gallery-empty" hidden data-reveal="">
            <span class="gallery-empty-icon" aria-hidden="true">⌕</span>
            <h3>Dokumentasi Tidak Ditemukan</h3>
            <p>Coba kata kunci atau kategori lainnya.</p>

            <button type="button" id="gallery-reset">
                Tampilkan Semua Dokumentasi
            </button>
        </div>

        <div class="gallery-results">
            Menampilkan <strong id="gallery-visible-count">{{ $galleries->count() }}</strong>
            dari <strong id="gallery-results-total">{{ $galleries->count() }}</strong> dokumentasi
        </div>

    </div>
</section>

{{-- Lightbox --}}
<div class="gallery-lightbox"
    id="gallery-lightbox"
    role="dialog"
    aria-modal="true"
    aria-label="Pratinjau foto"
    aria-hidden="true"
    hidden>

    <button type="button"
        class="gallery-lightbox-close"
        id="gallery-lightbox-close"
        aria-label="Tutup foto">
        &times;
    </button>

    <button type="button"
        class="gallery-lightbox-nav gallery-lightbox-prev"
        id="gallery-lightbox-prev"
        aria-label="Foto sebelumnya">
        &#10094;
    </button>

    <div class="gallery-lightbox-content">
        <img id="gallery-lightbox-image" src="" alt="">

        <div class="gallery-lightbox-caption">
            <h3 id="gallery-lightbox-title"></h3>
            <p id="gallery-lightbox-description"></p>
        </div>
    </div>

    <button type="button"
        class="gallery-lightbox-nav gallery-lightbox-next"
        id="gallery-lightbox-next"
        aria-label="Foto berikutnya">
        &#10095;
    </button>
</div>
