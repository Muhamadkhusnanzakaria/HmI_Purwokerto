<section class="news-section" id="berita">
    <div class="news-container">

        {{-- HEADER SECTION --}}
        <div class="news-header" data-reveal>
            <div class="news-heading">
                <span class="news-eyebrow">
                    <span class="news-eyebrow-line"></span>
                    INFORMASI & PUBLIKASI
                </span>

                <h2>
                    Berita <span>Terbaru</span>
                </h2>

                <p>
                    Ikuti informasi, pemikiran, dan perkembangan kegiatan
                    HMI Cabang Purwokerto melalui publikasi terbaru kami.
                </p>
            </div>

            <a href="{{ url('/berita') }}" class="news-view-all">
                Lihat Semua Berita
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>


        {{-- NEWS GRID --}}
        <div class="news-grid">

            {{-- FEATURED NEWS --}}
            @if ($featuredArticle)
            <article class="news-featured" data-reveal>

                <a
                    href="{{ url('/berita/' . $featuredArticle->slug) }}"
                    class="news-featured-image"
                    aria-label="Baca berita {{ $featuredArticle->title }}">
                    @if ($featuredArticle->featuredImage)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk($featuredArticle->featuredImage->disk ?: 'public')->url($featuredArticle->featuredImage->path) }}"
                        alt="{{ $featuredArticle->title }}"
                        loading="lazy">
                    @else
                    <div class="news-image-placeholder"></div>
                    @endif

                    <span class="news-featured-label">
                        BERITA PILIHAN
                    </span>
                </a>

                <div class="news-featured-content">

                    <div class="news-meta">
                        <span class="news-category">
                            {{ $featuredArticle->category->name ?? 'Umum' }}
                        </span>

                        <span class="news-meta-dot"></span>

                        <span>
                            {{ $featuredArticle->published_at->translatedFormat('d M Y') }}
                        </span>
                    </div>

                    <h3>
                        <a href="{{ url('/berita/' . $featuredArticle->slug) }}">
                            {{ $featuredArticle->title }}
                        </a>
                    </h3>

                    <p>
                        {{ \Illuminate\Support\Str::limit(
                        strip_tags($featuredArticle->excerpt ?: $featuredArticle->body),
                        180
                    ) }}
                    </p>

                    <a
                        href="{{ url('/berita/' . $featuredArticle->slug) }}"
                        class="news-read-more">
                        Baca Selengkapnya
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                </div>
            </article>
            @endif

            {{-- LATEST NEWS --}}
            <div class="news-latest">

                @forelse ($otherArticles as $article)
                <article class="news-card" data-reveal>

                    <a
                        href="{{ url('/berita/' . $article->slug) }}"
                        class="news-card-image"
                        aria-label="Baca berita {{ $article->title }}">
                        @if ($article->featuredImage)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk($article->featuredImage->disk ?: 'public')->url($article->featuredImage->path) }}"
                            alt="{{ $article->title }}"
                            loading="lazy">
                        @else
                        <div class="news-image-placeholder"></div>
                        @endif
                    </a>

                    <div class="news-card-content">

                        <div class="news-meta">
                            <span class="news-category">
                                {{ $article->category->name ?? 'Umum' }}
                            </span>
                        </div>

                        <h3>
                            <a href="{{ url('/berita/' . $article->slug) }}">
                                {{ $article->title }}
                            </a>
                        </h3>

                        <span class="news-card-date">
                            {{ $article->published_at->translatedFormat('d M Y') }}
                        </span>

                    </div>

                    <a
                        href="{{ url('/berita/' . $article->slug) }}"
                        class="news-card-arrow"
                        aria-label="Baca berita {{ $article->title }}">
                        &rarr;
                    </a>

                </article>
                @empty
                @if (!$featuredArticle)
                <p>Belum ada berita yang dipublikasikan.</p>
                @endif
                @endforelse

            </div>
        </div>


        {{-- BOTTOM CTA --}}
        <div class="news-bottom" data-reveal>
            <div>
                <h3>Terus Ikuti Informasi Terbaru</h3>
                <p>
                    Temukan informasi dan publikasi seputar HMI Cabang
                    Purwokerto dalam satu tempat.
                </p>
            </div>

            <a href="{{ url('/berita') }}" class="news-bottom-button">
                Jelajahi Berita
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

    </div>
</section>
