@extends('layouts.app')

@section('title', $article->title . ' | HMI Cabang Purwokerto')

@section('content')
<main class="article-page">

    {{-- Hero gambar berita --}}
    <section class="article-hero">
        @if ($article->featuredImage && $article->featuredImage->path)
            <img
                src="{{ \Illuminate\Support\Facades\Storage::disk($article->featuredImage->disk ?: 'public')->url($article->featuredImage->path) }}"
                alt="{{ $article->featuredImage->alt_text ?: $article->title }}"
                class="article-hero-image"
            >
        @else
            <div class="article-hero-placeholder">
                <span>HMI Cabang Purwokerto</span>
            </div>
        @endif
    </section>

    {{-- Isi utama artikel --}}
    <div class="article-container">

        {{-- Navigasi kembali --}}
        <nav class="article-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('berita') }}">
                ← Kembali ke Daftar Berita
            </a>
        </nav>

        <article class="article-content">

            {{-- Kategori --}}
            <div class="article-category">
                {{ $article->category?->name ?? 'Berita' }}
            </div>

            {{-- Judul --}}
            <h1 class="article-title">
                {{ $article->title }}
            </h1>

            {{-- Ringkasan --}}
            @if ($article->excerpt)
                <p class="article-excerpt">
                    {{ $article->excerpt }}
                </p>
            @endif

            {{-- Informasi artikel --}}
            <div class="article-meta">
                <div class="article-author">
                    <div class="article-author-avatar">
                        {{ strtoupper(substr($article->author?->name ?? 'H', 0, 1)) }}
                    </div>

                    <div>
                        <span class="article-meta-label">Ditulis oleh</span>
                        <strong>
                            {{ $article->author?->name ?? 'Redaksi HMI' }}
                        </strong>
                    </div>
                </div>

                <div class="article-publish-date">
                    <span class="article-meta-label">Tanggal publikasi</span>
                    <strong>
                        {{ $article->published_at?->translatedFormat('d F Y') ?? '-' }}
                    </strong>
                </div>
            </div>

            <hr class="article-divider">

            {{-- Isi berita --}}
            <div class="article-body">
                {!! nl2br(e($article->body)) !!}
            </div>

            {{-- Penutup artikel --}}
            <div class="article-footer">
                <span class="article-footer-label">
                    HMI Cabang Purwokerto Digital Hub
                </span>

                <a href="{{ route('berita') }}" class="article-back-button">
                    Lihat Berita Lainnya →
                </a>
            </div>

        </article>
    </div>

    {{-- Berita terkait --}}
    @if (isset($relatedArticles) && $relatedArticles->isNotEmpty())
        <section class="related-articles">
            <div class="related-container">

                <div class="related-heading">
                    <span class="related-eyebrow">Jelajahi Informasi</span>
                    <h2>Berita Terkait</h2>
                    <p>Temukan informasi dan kabar terbaru lainnya.</p>
                </div>

                <div class="related-grid">
                    @foreach ($relatedArticles as $related)
                        <a
                            href="{{ route('berita.show', $related->slug) }}"
                            class="related-card"
                        >
                            <div class="related-image-wrap">
                                @if ($related->featuredImage && $related->featuredImage->path)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk($related->featuredImage->disk ?: 'public')->url($related->featuredImage->path) }}"
                                        alt="{{ $related->featuredImage->alt_text ?: $related->title }}"
                                        class="related-image"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="related-image-placeholder">
                                        HMI
                                    </div>
                                @endif
                            </div>

                            <div class="related-card-content">
                                <span class="related-category">
                                    {{ $related->category?->name ?? 'Berita' }}
                                </span>

                                <h3>{{ $related->title }}</h3>

                                <span class="related-date">
                                    {{ $related->published_at?->translatedFormat('d F Y') ?? '-' }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

            </div>
        </section>
    @endif

</main>
@endsection
