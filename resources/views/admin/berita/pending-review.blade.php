
@extends('admin.layout.app')

@section('title', 'Persetujuan Berita')

@section('content')
<div class="news-page">

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="news-alert news-alert-success">
            <span>&#10003;</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="news-alert">
            <div>
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Header halaman --}}
    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Persetujuan Berita Komisariat</h2>
            <p>
                Tinjau berita yang diajukan oleh Admin Komisariat
                sebelum diterbitkan di website HMI Cabang Purwokerto.
            </p>
        </div>

        <a href="{{ route('admin.berita.index') }}"
           class="admin-button">
            Kembali ke Manajemen Berita
        </a>
    </div>

    {{-- Daftar berita menunggu persetujuan --}}
    <section class="news-card">
        <div class="news-card-header">
            <h3>Antrean Peninjauan</h3>

            <span class="news-count">
                {{ $articles->total() }} Berita
            </span>
        </div>

        @forelse ($articles as $article)
            <article class="news-review-item"
                     style="padding: 24px; border-bottom: 1px solid #e5e7eb;">

                <div style="display:flex; justify-content:space-between; gap:16px; flex-wrap:wrap;">
                    <div style="flex:1; min-width:240px;">
                        <h3 style="margin:0 0 10px;">
                            {{ $article->title }}
                        </h3>

                        <p style="margin:0 0 8px;">
                            <strong>Komisariat:</strong>
                            {{ $article->organization->name ?? 'Tidak diketahui' }}
                        </p>

                        <p style="margin:0 0 8px;">
                            <strong>Penulis:</strong>
                            {{ $article->author->name ?? 'Tidak diketahui' }}
                        </p>

                        <p style="margin:0 0 8px;">
                            <strong>Kategori:</strong>
                            {{ $article->category->name ?? 'Tanpa kategori' }}
                        </p>

                        <p style="margin:0 0 12px; color:#6b7280;">
                            Diajukan:
                            {{ $article->created_at?->format('d M Y, H:i') ?? '-' }}
                        </p>

                        @if ($article->excerpt)
                            <p>{{ $article->excerpt }}</p>
                        @endif

                        <details style="margin-top:12px;">
                            <summary style="cursor:pointer; font-weight:600;">
                                Baca isi berita
                            </summary>

                            <div style="margin-top:12px; line-height:1.8;">
                                {!! nl2br(e($article->body)) !!}
                            </div>
                        </details>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:10px; min-width:180px;">
                        {{-- Setujui dan terbitkan --}}
                        <form method="POST"
                              action="{{ route('admin.berita.approve', $article) }}"
                              onsubmit="return confirm('Setujui dan terbitkan berita ini?')">
                            @csrf
                            @method('PUT')

                            <button type="submit"
                                    class="admin-button admin-button-primary"
                                    style="width:100%;">
                                Setujui & Terbitkan
                            </button>
                        </form>

                        {{-- Minta revisi --}}
                        <button type="button"
                                class="admin-button"
                                style="width:100%;"
                                onclick="document.getElementById('revision-{{ $article->id }}').hidden = !document.getElementById('revision-{{ $article->id }}').hidden">
                            Minta Revisi
                        </button>
                    </div>
                </div>
            </article>
        @empty
            <div style="padding:40px 24px; text-align:center;">
                <h3>Belum Ada Berita untuk Ditinjau</h3>
                <p>
                    Berita yang dikirim oleh Admin Komisariat akan muncul
                    di halaman ini setelah diajukan untuk peninjauan.
                </p>
            </div>
        @endforelse

        {{-- Pagination --}}
        @if ($articles->hasPages())
            <div style="padding:20px 24px;">
                {{ $articles->links() }}
            </div>
        @endif
    </section>

</div>
@endsection
