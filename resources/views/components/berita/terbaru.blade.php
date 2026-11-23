@php
use Illuminate\Support\Facades\Storage;
@endphp

<section class="news-latest" id="berita-terbaru">
    <div class="news-latest-container">

        {{-- Section Heading --}}
        <div class="news-section-heading" data-reveal>
            <div>
                <span class="news-section-eyebrow">
                    <span></span> INFORMASI TERKINI
                </span>

                <h2>Berita <span>Terbaru</span></h2>

                <p>
                    Ikuti perkembangan kegiatan, pemikiran, dan kontribusi
                    HMI Cabang Purwokerto.
                </p>
            </div>

            <div class="news-total">
                <strong>{{ sprintf('%02d', $articles->total()) }}</strong>
                <span>Artikel</span>
            </div>
        </div>

        {{-- Search & Filter --}}
        <form
            action="{{ route('berita') }}"
            method="GET"
            class="news-toolbar"
            data-reveal>
            <div class="news-search">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m16 16 4 4"></path>
                </svg>

                <input
                    type="search"
                    id="news-search-input"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari berita berdasarkan judul..."
                    aria-label="Cari berita">
            </div>

            <div class="news-filter">
                <label for="news-category-filter">Kategori</label>

                <select
                    id="news-category-filter"
                    name="kategori"
                    onchange="this.form.submit()">
                    <option value="all">Semua Kategori</option>

                    @foreach ($categories as $category)
                    <option
                        value="{{ $category->slug }}"
                        @selected(request('kategori')===$category->slug)
                        >
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="news-search-submit">
                Cari
            </button>
        </form>

        {{-- News Grid --}}
        <div class="news-grid" id="news-grid" data-reveal>

            @forelse ($articles as $article)
            @php
            $categoryName = $article->category?->name ?? 'Berita';
            $categorySlug = $article->category?->slug ?? '';
            $excerpt = $article->excerpt
            ?: \Illuminate\Support\Str::limit(
            strip_tags($article->body),
            150
            );

            $readingMinutes = max(
            1,
            (int) ceil(
            str_word_count(strip_tags($article->body)) / 200
            )
            );
            @endphp

            <article
                class="news-card"
                data-category="{{ $categorySlug }}"
                data-title="{{ \Illuminate\Support\Str::lower($article->title) }}">
                <a
                    href="{{ url('/berita/' . $article->slug) }}"
                    class="news-card-image">

                    @if ($article->featuredImage && $article->featuredImage->path)
                    <img
                        src="{{ Storage::disk($article->featuredImage->disk ?: 'public')->url($article->featuredImage->path) }}"
                        alt="{{ $article->featuredImage->alt_text ?: $article->title }}"
                        loading="lazy"
                        onerror="this.style.display='none';">
                    @else
                    <div class="news-image-placeholder">
                        Gambar belum tersedia
                    </div>
                    @endif

                    <span class="news-card-category">
                        {{ $categoryName }}
                    </span>
                </a>

                <div class="news-card-body">
                    <div class="news-card-meta">
                        <span class="news-card-date">
                            {{ $article->published_at?->translatedFormat('d F Y') ?? 'Tanggal belum tersedia' }}
                        </span>

                        <span class="news-meta-dot"></span>

                        <span>{{ $readingMinutes }} menit baca</span>
                    </div>

                    <h3>
                        <a href="{{ url('/berita/' . $article->slug) }}">
                            {{ $article->title }}
                        </a>
                    </h3>

                    <p>{{ $excerpt }}</p>

                    <a
                        href="{{ url('/berita/' . $article->slug) }}"
                        class="news-card-link">
                        Baca Selengkapnya <span>↗</span>
                    </a>
                </div>
            </article>

            @empty
            <div class="news-empty">
                <div class="news-empty-icon">⌕</div>

                <h3>Berita tidak ditemukan</h3>

                <p>
                    @if (request()->filled('q') || (request()->filled('kategori') && request('kategori') !== 'all'))
                    Coba gunakan kata kunci atau kategori yang berbeda.
                    @else
                    Belum ada berita yang diterbitkan. Silakan kunjungi kembali nanti.
                    @endif
                </p>

                @if (request()->filled('q') || request()->filled('kategori'))
                <a href="{{ route('berita') }}" class="news-card-link">
                    Lihat Semua Berita
                </a>
                @endif
            </div>
            @endforelse

        </div>

        {{-- Pagination --}}
        @if ($articles->hasPages())
        <nav class="news-pagination" aria-label="Navigasi halaman berita">

            @if ($articles->onFirstPage())
            <button
                type="button"
                class="news-page-arrow"
                disabled
                aria-label="Halaman sebelumnya">
                ←
            </button>
            @else
            <a
                href="{{ $articles->previousPageUrl() }}"
                class="news-page-arrow"
                aria-label="Halaman sebelumnya">
                ←
            </a>
            @endif

            @foreach ($articles->getUrlRange(1, $articles->lastPage()) as $page => $url)
            @if ($page === $articles->currentPage())
            <button
                type="button"
                class="news-page-number active"
                aria-current="page">
                {{ $page }}
            </button>
            @else
            <a
                href="{{ $url }}"
                class="news-page-number">
                {{ $page }}
            </a>
            @endif
            @endforeach

            @if ($articles->hasMorePages())
            <a
                href="{{ $articles->nextPageUrl() }}"
                class="news-page-arrow"
                aria-label="Halaman berikutnya">
                →
            </a>
            @else
            <button
                type="button"
                class="news-page-arrow"
                disabled
                aria-label="Halaman berikutnya">
                →
            </button>
            @endif

        </nav>
        @endif

    </div>
</section>
