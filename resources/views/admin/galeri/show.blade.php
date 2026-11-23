
@extends('admin.layout.app')

@section('title', 'Detail Album Galeri')

@section('content')
@php
    $isKomisariat = request()->routeIs('admin.commissariates.*');

    $indexRoute = $isKomisariat
        ? 'admin.commissariates.galeri.index'
        : 'admin.galeri.index';

    $categoryLabels = [
        'perkaderan' => 'Perkaderan',
        'organisasi' => 'Organisasi',
        'pengabdian' => 'Pengabdian',
        'diskusi' => 'Diskusi',
    ];

    $statusLabels = [
        'draft' => 'Draft',
        'pending_review' => 'Menunggu Tinjauan',
        'published' => 'Terpublikasi',
        'archived' => 'Arsip',
    ];
@endphp

<style>
    .album-detail {
        color: #23352f;
        padding-bottom: 32px;
    }

    .album-detail .album-panel {
        background: #fff;
        border: 1px solid #e5ebe7;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 22px;
    }

    .album-detail .album-panel-header {
        padding: 22px 24px;
        border-bottom: 1px solid #e5ebe7;
    }

    .album-detail .album-heading {
        color: #123c32;
        font-size: 26px;
        font-weight: 800;
        margin: 0 0 8px;
        overflow-wrap: anywhere;
    }

    .album-detail .album-muted {
        color: #77847e;
        font-size: 13px;
        line-height: 1.7;
    }

    .album-detail .album-body {
        padding: 24px;
    }

    .album-detail .album-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .album-detail .album-info-label {
        color: #77847e;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .album-detail .album-info-value {
        color: #123c32;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .album-detail .album-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 11px 16px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #dce5df;
        background: #fff;
        color: #123c32;
        cursor: pointer;
    }

    .album-detail .album-button-primary {
        background: #123c32;
        color: #fff;
        border-color: #123c32;
    }

    .album-detail .album-button-primary:hover {
        background: #1b5143;
        color: #fff;
    }

    .album-detail .album-photo-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .album-detail .album-photo-card {
        border: 1px solid #e5ebe7;
        border-radius: 11px;
        overflow: hidden;
        background: #fff;
        min-width: 0;
    }

    .album-detail .album-photo {
        width: 100%;
        height: 175px;
        display: block;
        object-fit: cover;
        background: #f2f5f2;
    }

    .album-detail .album-photo-caption {
        padding: 11px 12px;
        font-size: 12px;
        color: #596c61;
        overflow-wrap: anywhere;
    }

    .album-detail .album-empty {
        text-align: center;
        padding: 48px 20px;
        color: #77847e;
        font-size: 13px;
    }

    .album-detail .album-badge {
        display: inline-block;
        border-radius: 20px;
        padding: 6px 11px;
        background: #eaf3ef;
        color: #123c32;
        font-size: 11px;
        font-weight: 700;
    }

    @media (max-width: 900px) {
        .album-detail .album-photo-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .album-detail .album-photo-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .album-detail .album-photo {
            height: 130px;
        }

        .album-detail .album-info-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .album-detail .album-panel-header,
        .album-detail .album-body {
            padding: 18px;
        }

        .album-detail .album-heading {
            font-size: 22px;
        }
    }
</style>

<div class="album-detail">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <div class="album-muted mb-2">
                Manajemen Konten / Galeri Dokumentasi / Detail Album
            </div>
            <h1 class="album-heading">Detail Album</h1>
            <p class="album-muted mb-0">
                Informasi album dan dokumentasi foto kegiatan.
            </p>
        </div>

        <a href="{{ route($indexRoute) }}" class="album-button">
            ← Kembali ke Galeri
        </a>
    </div>

    <section class="album-panel">
        <div class="album-panel-header">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h2 class="album-heading">
                        {{ $album->title }}
                    </h2>

                    <span class="album-badge">
                        {{ $categoryLabels[$album->category] ?? ucfirst($album->category ?? 'Organisasi') }}
                    </span>
                </div>

                <span class="album-badge">
                    {{ $statusLabels[$album->status] ?? ucfirst($album->status) }}
                </span>
            </div>
        </div>

        <div class="album-body">
            <div class="album-info-grid">
                <div>
                    <div class="album-info-label">Tanggal Kegiatan</div>
                    <div class="album-info-value">
                        {{ $album->event_date
                            ? \Illuminate\Support\Carbon::parse($album->event_date)->translatedFormat('d F Y')
                            : 'Belum ditentukan' }}
                    </div>
                </div>

                <div>
                    <div class="album-info-label">Organisasi</div>
                    <div class="album-info-value">
                        {{ $album->organization?->name ?? 'Organisasi' }}
                    </div>
                </div>

                <div>
                    <div class="album-info-label">Dibuat Oleh</div>
                    <div class="album-info-value">
                        {{ $album->creator?->name ?? 'Tidak diketahui' }}
                    </div>
                </div>

                <div>
                    <div class="album-info-label">Jumlah Foto</div>
                    <div class="album-info-value">
                        {{ $album->items->count() }} foto
                    </div>
                </div>
            </div>

            @if ($album->description)
                <hr class="my-4">

                <div class="album-info-label">Deskripsi Album</div>
                <div style="white-space: pre-line; line-height: 1.8;">{{ $album->description }}</div>
            @endif
        </div>
    </section>

    <section class="album-panel">
        <div class="album-panel-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="album-heading" style="font-size:18px;">
                    Foto Dokumentasi
                </h2>
                <p class="album-muted mb-0">
                    Semua foto yang terhubung dengan album ini.
                </p>
            </div>

            <span class="album-badge">
                {{ $album->items->count() }} foto
            </span>
        </div>

        <div class="album-body">
            @if ($album->items->isNotEmpty())
                <div class="album-photo-grid">
                    @foreach ($album->items as $item)
                        @php
                            $asset = $item->mediaAsset;
                        @endphp

                        @if ($asset && $asset->path)
                            <div class="album-photo-card">
                                <a
                                    href="{{ \Illuminate\Support\Facades\Storage::disk($asset->disk)->url($asset->path) }}"
                                    target="_blank"
                                    rel="noopener noreferrer">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk($asset->disk)->url($asset->path) }}"
                                        alt="{{ $asset->alt_text ?: $album->title }}"
                                        class="album-photo"
                                        loading="lazy">
                                </a>

                                <div class="album-photo-caption">
                                    {{ $item->caption ?: $asset->original_name ?: 'Foto dokumentasi' }}
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="album-empty">
                    <div style="font-size:34px;margin-bottom:12px;">▧</div>
                    <strong>Belum ada foto dokumentasi</strong>
                    <p class="mt-2 mb-0">
                        Foto yang ditambahkan ke album akan tampil di sini.
                    </p>
                </div>
            @endif
        </div>
    </section>

</div>
@endsection
