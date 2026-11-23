<section class="gallery-section" id="gallery">
    <div class="gallery-container">

        {{-- SECTION HEADER --}}
        <div class="gallery-header" data-reveal>
            <div class="gallery-heading">
                <span class="gallery-eyebrow">
                    <span class="gallery-eyebrow-line"></span>
                    CERITA DALAM GAMBAR
                </span>

                <h2>
                    Dokumentasi <span>Kegiatan</span>
                </h2>

                <p>
                    Mengabadikan perjalanan, kebersamaan, dan kontribusi
                    HMI Cabang Purwokerto melalui berbagai kegiatan.
                </p>
            </div>

            <a href="{{ url('/galeri') }}" class="gallery-view-all">
                Lihat Semua Dokumentasi
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>


        {{-- GALLERY GRID --}}
        <div class="gallery-grid gallery-grid-horizontal">

            @forelse ($homeGalleries as $gallery)
            @foreach ($gallery->items as $item)
            @php
            $media = $item->mediaAsset;

            $imageUrl = $media
            ? \Illuminate\Support\Facades\Storage::disk(
            $media->disk ?: 'public'
            )->url($media->path)
            : null;

            $imageAlt = $media?->alt_text
            ?: $item->caption
            ?: $gallery->title;
            @endphp

            @if ($imageUrl)
            <a href="{{ url('/galeri') }}"
                class="gallery-item gallery-item-horizontal"
                data-reveal>

                <img
                    src="{{ $imageUrl }}"
                    alt="{{ $imageAlt }}"
                    loading="lazy">

                <div class="gallery-overlay"></div>

                <div class="gallery-item-content">
                    <span class="gallery-category">
                        {{ $gallery->category ?: 'DOKUMENTASI' }}
                    </span>

                    <h3>{{ $gallery->title }}</h3>

                    @if ($gallery->event_date)
                    <p>
                        {{ $gallery->event_date->translatedFormat('d M Y') }}
                    </p>
                    @endif
                </div>

                <span class="gallery-arrow" aria-hidden="true">
                    &nearr;
                </span>
            </a>
            @endif
            @endforeach
            @empty
            <p>Belum ada dokumentasi kegiatan yang dipublikasikan.</p>
            @endforelse

        </div>


        {{-- SECTION FOOTER --}}
        <div class="gallery-footer" data-reveal>
            <p>
                Setiap kegiatan menyimpan cerita, pengalaman,
                dan semangat pengabdian.
            </p>

            <a href="{{ url('/galeri') }}" class="gallery-footer-link">
                Jelajahi Galeri
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

    </div>
</section>
