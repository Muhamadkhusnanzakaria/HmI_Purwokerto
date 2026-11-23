@extends('admin.layout.app')

@section('title', 'Galeri Dokumentasi')

@section('content')
@php
$isKomisariat = request()->routeIs('admin.commissariates.*');

$indexRoute = $isKomisariat
? 'admin.commissariates.galeri.index'
: 'admin.galeri.index';

$createRoute = $isKomisariat
? 'admin.commissariates.galeri.create'
: 'admin.galeri.create';

$categoryLabels = [
'perkaderan' => 'Perkaderan',
'organisasi' => 'Organisasi',
'pengabdian' => 'Pengabdian',
'diskusi' => 'Diskusi',
];
@endphp

<style>
    .gallery-page .gallery-thumbnail {
        width: 76px;
        height: 58px;
        display: block;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid var(--gallery-border);
        background: #f2f5f2;
    }

    .gallery-page .gallery-thumbnail-placeholder {
        width: 76px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        border: 1px solid var(--gallery-border);
        background: #f2f5f2;
        color: var(--gallery-muted);
        font-size: 22px;
    }

    .gallery-page {
        --gallery-green: #123c32;
        --gallery-green-light: #eaf3ef;
        --gallery-gold: #c8a65b;
        --gallery-text: #23352f;
        --gallery-muted: #77847e;
        --gallery-border: #e5ebe7;
        color: var(--gallery-text);
        padding-bottom: 32px;
    }

    .gallery-page * {
        box-sizing: border-box;
    }

    .gallery-page .gallery-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 28px;
    }

    .gallery-page .gallery-eyebrow {
        color: #9b7a35;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .gallery-page .gallery-title {
        color: var(--gallery-green);
        font-size: clamp(24px, 3vw, 30px);
        font-weight: 800;
        letter-spacing: -.7px;
        margin: 0 0 8px;
    }

    .gallery-page .gallery-subtitle {
        color: var(--gallery-muted);
        font-size: 14px;
        margin: 0;
        line-height: 1.7;
    }

    .gallery-page .gallery-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid transparent;
        transition: .2s ease;
        cursor: pointer;
    }

    .gallery-page .gallery-btn-primary {
        color: #fff;
        background: var(--gallery-green);
        box-shadow: 0 5px 14px rgba(18, 60, 50, .12);
    }

    .gallery-page .gallery-btn-primary:hover {
        background: #1b5143;
        color: #fff;
        transform: translateY(-1px);
    }

    .gallery-page .gallery-btn-light {
        color: var(--gallery-green);
        background: #fff;
        border-color: var(--gallery-border);
    }

    .gallery-page .gallery-btn-light:hover {
        background: #f6f8f6;
    }

    .gallery-page .gallery-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .gallery-page .gallery-stat {
        display: flex;
        align-items: center;
        gap: 15px;
        background: #fff;
        border: 1px solid var(--gallery-border);
        border-radius: 14px;
        padding: 20px;
        min-width: 0;
    }

    .gallery-page .gallery-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        color: var(--gallery-green);
        background: var(--gallery-green-light);
        font-size: 21px;
    }

    .gallery-page .gallery-stat:nth-child(2) .gallery-stat-icon {
        color: #9b7a35;
        background: #faf3df;
    }

    .gallery-page .gallery-stat:nth-child(3) .gallery-stat-icon {
        color: #456d92;
        background: #eaf2fa;
    }

    .gallery-page .gallery-stat-label {
        color: var(--gallery-muted);
        font-size: 12px;
        margin-bottom: 5px;
    }

    .gallery-page .gallery-stat-value {
        color: var(--gallery-green);
        font-size: 25px;
        font-weight: 800;
        line-height: 1.2;
    }

    .gallery-page .gallery-card {
        background: #fff;
        border: 1px solid var(--gallery-border);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 22px rgba(26, 51, 42, .035);
        margin-bottom: 22px;
    }

    .gallery-page .gallery-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding: 21px 24px;
        border-bottom: 1px solid var(--gallery-border);
    }

    .gallery-page .gallery-section-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--gallery-green);
        margin: 0 0 5px;
    }

    .gallery-page .gallery-section-subtitle {
        font-size: 12px;
        color: var(--gallery-muted);
        margin: 0;
    }

    .gallery-page .gallery-count {
        padding: 7px 11px;
        background: var(--gallery-green-light);
        color: var(--gallery-green);
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
    }

    .gallery-page .gallery-filter {
        padding: 20px 24px;
        background: #fcfdfc;
        border-bottom: 1px solid var(--gallery-border);
    }

    .gallery-page .gallery-filter-grid {
        display: grid;
        grid-template-columns: minmax(200px, 1.7fr) repeat(2, minmax(150px, 1fr)) auto auto;
        align-items: end;
        gap: 12px;
    }

    .gallery-page .gallery-field label {
        display: block;
        color: #52635b;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .gallery-page .gallery-control {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        background: #fff;
        color: var(--gallery-text);
        border: 1px solid #dce5df;
        border-radius: 9px;
        outline: none;
        font-size: 13px;
    }

    .gallery-page .gallery-control:focus {
        border-color: #638e7d;
        box-shadow: 0 0 0 3px rgba(51, 112, 88, .09);
    }

    .gallery-page .gallery-filter-actions {
        display: flex;
        gap: 8px;
        align-items: end;
    }

    .gallery-page .gallery-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .gallery-page .gallery-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
        margin: 0;
    }

    .gallery-page .gallery-table thead th {
        padding: 14px 18px;
        text-align: left;
        white-space: nowrap;
        background: #f8faf8;
        color: #7a8981;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .8px;
        text-transform: uppercase;
        border-bottom: 1px solid var(--gallery-border);
    }

    .gallery-page .gallery-table tbody td {
        padding: 17px 18px;
        vertical-align: middle;
        border-bottom: 1px solid #edf1ee;
        font-size: 13px;
    }

    .gallery-page .gallery-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .gallery-page .gallery-table tbody tr:hover {
        background: #fbfdfb;
    }

    .gallery-page .gallery-album-title {
        color: var(--gallery-green);
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .gallery-page .gallery-album-slug {
        color: #8b9891;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .gallery-page .gallery-category {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 7px;
        color: #526b5e;
        background: #edf4ef;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .gallery-page .gallery-photo-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        color: #596c61;
        background: #f2f5f2;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .gallery-page .gallery-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 20px;
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .gallery-page .gallery-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .gallery-page .status-draft {
        color: #777f87;
        background: #f0f2f4;
    }

    .gallery-page .status-published {
        color: #24764e;
        background: #e7f6ed;
    }

    .gallery-page .status-pending_review {
        color: #9a7021;
        background: #fff4d9;
    }

    .gallery-page .status-archived {
        color: #8a5960;
        background: #f9e9eb;
    }

    .gallery-page .gallery-empty {
        text-align: center;
        padding: 52px 20px;
    }

    .gallery-page .gallery-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 62px;
        height: 62px;
        margin: 0 auto 16px;
        border-radius: 18px;
        background: var(--gallery-green-light);
        color: var(--gallery-green);
        font-size: 27px;
    }

    .gallery-page .gallery-empty h3 {
        color: var(--gallery-green);
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .gallery-page .gallery-empty p {
        color: var(--gallery-muted);
        font-size: 13px;
        margin-bottom: 18px;
    }

    .gallery-page .gallery-pagination {
        padding: 17px 24px;
        border-top: 1px solid var(--gallery-border);
    }

    .gallery-page .gallery-alert {
        padding: 13px 16px;
        margin-bottom: 20px;
        border: 1px solid #cce7d5;
        border-radius: 10px;
        background: #eff9f2;
        color: #236642;
        font-size: 13px;
    }

    .gallery-page .gallery-alert-error {
        border-color: #f0d0d0;
        background: #fff3f3;
        color: #9b3434;
    }

    @media (max-width: 1100px) {
        .gallery-page .gallery-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .gallery-page .gallery-filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 700px) {
        .gallery-page .gallery-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .gallery-page .gallery-stat {
            padding: 15px;
        }

        .gallery-page .gallery-heading {
            align-items: flex-start;
        }

        .gallery-page .gallery-heading .gallery-btn {
            width: 100%;
        }

        .gallery-page .gallery-card-header,
        .gallery-page .gallery-filter {
            padding: 17px;
        }

        .gallery-page .gallery-filter-grid {
            grid-template-columns: 1fr;
        }

        .gallery-page .gallery-filter-actions {
            grid-column: auto;
        }

        .gallery-page .gallery-filter-actions .gallery-btn {
            flex: 1;
        }
    }
</style>

<div class="gallery-page">

    <div class="gallery-heading">
        <div>
            <div class="gallery-eyebrow">Manajemen Konten</div>
            <h1 class="gallery-title">Galeri Dokumentasi</h1>
            <p class="gallery-subtitle">
                Kelola album foto dan dokumentasi kegiatan organisasi.
            </p>
        </div>

        <a href="{{ route($createRoute) }}"
            class="gallery-btn gallery-btn-primary">
            <span style="font-size:19px;line-height:1">+</span>
            Tambah Album
        </a>
    </div>

    @if (session('success'))
    <div class="gallery-alert">
        ✓ {{ session('success') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="gallery-alert gallery-alert-error">
        {{ $errors->first() }}
    </div>
    @endif

    <div class="gallery-stats">
        <div class="gallery-stat">
            <div class="gallery-stat-icon">▤</div>
            <div>
                <div class="gallery-stat-label">Total Album</div>
                <div class="gallery-stat-value">{{ $totalGalleries }}</div>
            </div>
        </div>

        <div class="gallery-stat">
            <div class="gallery-stat-icon">▧</div>
            <div>
                <div class="gallery-stat-label">Album Terpublikasi</div>
                <div class="gallery-stat-value">
                    {{ (clone $galleries)->where('status', 'published')->count() }}
                </div>
            </div>
        </div>

        <div class="gallery-stat">
            <div class="gallery-stat-icon">◷</div>
            <div>
                <div class="gallery-stat-label">Menunggu Tinjauan</div>
                <div class="gallery-stat-value">
                    {{ (clone $galleries)->where('status', 'pending_review')->count() }}
                </div>
            </div>
        </div>
    </div>

    <section class="gallery-card">
        <div class="gallery-card-header">
            <div>
                <h2 class="gallery-section-title">Daftar Album</h2>
                <p class="gallery-section-subtitle">
                    Daftar dokumentasi kegiatan yang dikelola.
                </p>
            </div>

            <span class="gallery-count">
                {{ $totalGalleries }} album
            </span>
        </div>

        <form action="{{ route($indexRoute) }}"
            method="GET"
            class="gallery-filter">

            <div class="gallery-filter-grid">
                <div class="gallery-field">
                    <label for="gallery-search">Cari Album</label>
                    <input
                        type="search"
                        id="gallery-search"
                        name="search"
                        class="gallery-control"
                        value="{{ request('search') }}"
                        placeholder="Masukkan judul album...">
                </div>

                <div class="gallery-field">
                    <label for="gallery-category">Kategori</label>
                    <select
                        name="category"
                        id="gallery-category"
                        class="gallery-control">
                        <option value="">Semua kategori</option>
                        @foreach ($categoryLabels as $value => $label)
                        <option value="{{ $value }}"
                            @selected(request('category')===$value)>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="gallery-field">
                    <label for="gallery-status">Status</label>
                    <select
                        name="status"
                        id="gallery-status"
                        class="gallery-control">
                        <option value="">Semua status</option>
                        <option value="draft"
                            @selected(request('status')==='draft' )>
                            Draft
                        </option>
                        <option value="pending_review"
                            @selected(request('status')==='pending_review' )>
                            Menunggu Tinjauan
                        </option>
                        <option value="published"
                            @selected(request('status')==='published' )>
                            Terpublikasi
                        </option>
                        <option value="archived"
                            @selected(request('status')==='archived' )>
                            Arsip
                        </option>
                    </select>
                </div>

                <div class="gallery-filter-actions">
                    <button type="submit"
                        class="gallery-btn gallery-btn-primary">
                        Filter
                    </button>

                    <a href="{{ route($indexRoute) }}"
                        class="gallery-btn gallery-btn-light">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        @if ($galleries->count())
        <div class="gallery-table-wrap">
            <table class="gallery-table">
                <thead>
                    <tr>
                        <th>Sampul</th>
                        <th style="width:30%">Album</th>
                        <th>Kategori</th>
                        <th>Tanggal Kegiatan</th>
                        <th>Foto</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($galleries as $gallery)
                    <tr>

                <tbody>
                    @foreach ($galleries as $gallery)
                    @php
                    $cover = $gallery->items->first()?->mediaAsset;
                    @endphp

                    <tr>
                        {{-- SAMPUL --}}
                        <td>
                            @if ($cover && $cover->path)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk($cover->disk ?: 'public')->url($cover->path) }}"
                                alt="{{ $cover->alt_text ?: $gallery->title }}"
                                class="gallery-thumbnail"
                                loading="lazy">
                            @else
                            <div class="gallery-thumbnail-placeholder">▧</div>
                            @endif
                        </td>

                        {{-- ALBUM --}}
                        <td>
                            <div class="gallery-album-title">
                                <a href="{{ route(
                        request()->routeIs('admin.commissariates.*')
                            ? 'admin.commissariates.galeri.show'
                            : 'admin.galeri.show',
                        $gallery->id
                    ) }}" style="color:inherit;text-decoration:none;">
                                    {{ $gallery->title }}
                                </a>
                            </div>
                            <div class="gallery-album-slug">{{ $gallery->slug }}</div>
                        </td>

                        {{-- KATEGORI --}}
                        <td>
                            <span class="gallery-category">
                                {{ $categoryLabels[$gallery->category] ?? ucfirst($gallery->category ?? 'Organisasi') }}
                            </span>
                        </td>

                        {{-- TANGGAL --}}
                        <td>
                            {{ $gallery->event_date
                    ? \Illuminate\Support\Carbon::parse($gallery->event_date)->translatedFormat('d M Y')
                    : '—' }}
                        </td>

                        {{-- JUMLAH FOTO --}}
                        <td>
                            <span class="gallery-photo-count">
                                ▧ {{ $gallery->items_count ?? $gallery->items->count() }}
                            </span>
                        </td>

                        {{-- STATUS --}}
                        <td>
                            <span class="gallery-status status-{{ $gallery->status }}">
                                @switch($gallery->status)
                                @case('published') Terpublikasi @break
                                @case('pending_review') Menunggu Tinjauan @break
                                @case('archived') Arsip @break
                                @default Draft
                                @endswitch
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                                @if ($gallery->status !== 'published' && !request()->routeIs('admin.commissariates.*'))
                                <form
                                    action="{{ route('admin.galeri.publish', $gallery->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Publikasikan album ini sekarang?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        Publikasikan
                                    </button>
                                </form>
                                @endif

                                <a href="{{ route(
                        request()->routeIs('admin.commissariates.*')
                            ? 'admin.commissariates.galeri.edit'
                            : 'admin.galeri.edit',
                        $gallery->id
                    ) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form
                                    action="{{ route(
                            request()->routeIs('admin.commissariates.*')
                                ? 'admin.commissariates.galeri.destroy'
                                : 'admin.galeri.destroy',
                            $gallery->id
                        ) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus album {{ addslashes($gallery->title) }} beserta foto-fotonya? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

                @php
                $cover = $gallery->items->first()?->mediaAsset;
                @endphp

                <td>
                    @if ($cover && $cover->path)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk($cover->disk)->url($cover->path) }}"
                        alt="{{ $cover->alt_text ?: $gallery->title }}"
                        class="gallery-thumbnail"
                        loading="lazy">
                    @else
                    <div class="gallery-thumbnail-placeholder"
                        title="Belum ada foto">
                        ▧
                    </div>
                    @endif
                </td>
                <td>
                    <div class="gallery-album-title">
                        <a
                            href="{{ route(
                                    request()->routeIs('admin.commissariates.*')
                                    ? 'admin.commissariates.galeri.show'
                                    : 'admin.galeri.show',
                                    $gallery->id
                                    ) }}"
                            style="color: inherit; text-decoration: none;">
                            {{ $gallery->title }}
                        </a>
                    </div>
                    <div class="gallery-album-slug">
                        {{ $gallery->slug }}
                    </div>
                </td>

                <td>
                    <span class="gallery-category">
                        {{ $categoryLabels[$gallery->category] ?? ucfirst($gallery->category ?? 'Organisasi') }}
                    </span>
                </td>

                <td>
                    {{ $gallery->event_date
                                        ? \Illuminate\Support\Carbon::parse($gallery->event_date)->translatedFormat('d M Y')
                                        : '—' }}
                </td>

                <td>
                    <span class="gallery-photo-count">
                        ▧ {{ $gallery->items_count ?? $gallery->items->count() }}
                    </span>
                </td>

                <td>
                    <span class="gallery-status status-{{ $gallery->status }}">
                        @switch($gallery->status)
                        @case('published')
                        Terpublikasi
                        @break
                        @case('pending_review')
                        Menunggu Tinjauan
                        @break
                        @case('archived')
                        Arsip
                        @break
                        @default
                        Draft
                        @endswitch
                    </span>
                </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @if (method_exists($galleries, 'links'))
        <div class="gallery-pagination">
            {{ $galleries->withQueryString()->links() }}
        </div>
        @endif
        @else
        <div class="gallery-empty">
            <div class="gallery-empty-icon">▧</div>
            <h3>Belum ada album ditemukan</h3>
            <p>
                Coba ubah kata kunci atau filter, atau buat album dokumentasi baru.
            </p>
            <a href="{{ route($createRoute) }}"
                class="gallery-btn gallery-btn-primary">
                + Tambah Album
            </a>
        </div>
        @endif
    </section>
</div>
@endsection
