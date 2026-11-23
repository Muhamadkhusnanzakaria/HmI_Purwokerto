
@extends('admin.layout.app')

@section('title', 'Agenda Kegiatan')

@section('content')
@php
    $commissariatAdmin = request()->routeIs('admin.commissariate.*');
    $routePrefix = $commissariatAdmin
        ? 'admin.commissariate.agenda.'
        : 'admin.agenda.';

    $publishedCount = $events->where('status', 'published')->count();
    $draftCount = $events->where('status', 'draft')->count();
@endphp

<style>
    .agenda-admin {
        --agenda-green: #174b39;
        --agenda-green-dark: #103729;
        --agenda-gold: #c6a45b;
        --agenda-muted: #718096;
        color: #24352e;
        padding-bottom: 32px;
    }

    .agenda-admin * {
        box-sizing: border-box;
    }

    .agenda-admin .agenda-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 26px;
    }

    .agenda-admin .agenda-eyebrow {
        display: inline-block;
        color: var(--agenda-green);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 7px;
    }

    .agenda-admin .agenda-title {
        color: var(--agenda-green-dark);
        font-size: clamp(24px, 3vw, 31px);
        font-weight: 800;
        margin: 0 0 8px;
    }

    .agenda-admin .agenda-subtitle {
        color: var(--agenda-muted);
        margin: 0;
        font-size: 14px;
    }

    .agenda-admin .agenda-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: .2s ease;
        white-space: nowrap;
    }

    .agenda-admin .agenda-btn-primary {
        color: #fff;
        background: var(--agenda-green);
        border-color: var(--agenda-green);
    }

    .agenda-admin .agenda-btn-primary:hover {
        color: #fff;
        background: var(--agenda-green-dark);
        transform: translateY(-1px);
    }

    .agenda-admin .agenda-btn-light {
        color: #52645b;
        background: #fff;
        border-color: #dce5df;
    }

    .agenda-admin .agenda-btn-edit {
        color: #225c45;
        background: #f0f7f2;
        border-color: #d5e9db;
        padding: 7px 11px;
    }

    .agenda-admin .agenda-btn-delete {
        color: #b42318;
        background: #fff5f4;
        border-color: #f3d5d2;
        padding: 7px 11px;
    }

    .agenda-admin .agenda-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .agenda-admin .agenda-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        background: #fff;
        border: 1px solid #e6ece8;
        border-radius: 15px;
        padding: 20px;
        min-width: 0;
        box-shadow: 0 3px 12px rgba(25, 55, 40, .035);
    }

    .agenda-admin .agenda-stat-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #edf5ef;
        color: var(--agenda-green);
        font-size: 20px;
        font-weight: 800;
    }

    .agenda-admin .agenda-stat-number {
        color: var(--agenda-green-dark);
        font-size: 25px;
        font-weight: 800;
        line-height: 1.2;
    }

    .agenda-admin .agenda-stat-label {
        color: var(--agenda-muted);
        font-size: 12px;
        margin-top: 5px;
    }

    .agenda-admin .agenda-panel {
        background: #fff;
        border: 1px solid #e6ece8;
        border-radius: 15px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(25, 55, 40, .035);
    }

    .agenda-admin .agenda-panel-heading {
        padding: 20px 22px;
        border-bottom: 1px solid #edf0ed;
    }

    .agenda-admin .agenda-panel-heading h2 {
        color: var(--agenda-green-dark);
        font-size: 17px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .agenda-admin .agenda-panel-heading p {
        color: var(--agenda-muted);
        font-size: 12px;
        margin: 0;
    }

    .agenda-admin .agenda-filter-form {
        display: grid;
        grid-template-columns: minmax(180px, 1fr) minmax(150px, 220px) auto;
        gap: 12px;
        align-items: end;
        padding: 20px 22px;
    }

    .agenda-admin .agenda-field label {
        display: block;
        color: #43564b;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .agenda-admin .agenda-control {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        color: #25382e;
        background: #fff;
        border: 1px solid #dce5df;
        border-radius: 9px;
        font: inherit;
        font-size: 13px;
    }

    .agenda-admin .agenda-control:focus {
        outline: 2px solid rgba(23, 75, 57, .13);
        border-color: var(--agenda-green);
    }

    .agenda-admin .agenda-filter-actions {
        display: flex;
        gap: 8px;
    }

    .agenda-admin .agenda-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .agenda-admin .agenda-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .agenda-admin .agenda-table th {
        padding: 14px 18px;
        color: #64766b;
        background: #f7f9f7;
        font-size: 10px;
        letter-spacing: .7px;
        text-transform: uppercase;
        font-weight: 800;
        text-align: left;
        border-bottom: 1px solid #e8ede9;
        white-space: nowrap;
    }

    .agenda-admin .agenda-table td {
        padding: 17px 18px;
        color: #43564b;
        font-size: 13px;
        border-bottom: 1px solid #edf0ed;
        vertical-align: middle;
    }

    .agenda-admin .agenda-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .agenda-admin .agenda-table tbody tr:hover {
        background: #fbfdfb;
    }

    .agenda-admin .agenda-event-title {
        color: #1b3d2d;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .agenda-admin .agenda-meta {
        color: var(--agenda-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .agenda-admin .agenda-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .agenda-admin .agenda-status-published {
        color: #17633c;
        background: #e8f6ed;
    }

    .agenda-admin .agenda-status-draft {
        color: #7b5b1d;
        background: #fff4d8;
    }

    .agenda-admin .agenda-actions {
        display: flex;
        justify-content: flex-end;
        gap: 7px;
    }

    .agenda-admin .agenda-empty {
        text-align: center;
        padding: 48px 20px !important;
    }

    .agenda-admin .agenda-empty-icon {
        display: grid;
        place-items: center;
        width: 52px;
        height: 52px;
        border-radius: 15px;
        background: #edf5ef;
        color: var(--agenda-green);
        font-size: 23px;
        margin: 0 auto 14px;
    }

    .agenda-admin .agenda-empty-title {
        color: var(--agenda-green-dark);
        font-weight: 800;
        margin-bottom: 5px;
    }

    .agenda-admin .agenda-empty-description {
        color: var(--agenda-muted);
        font-size: 12px;
        margin: 0;
    }

    .agenda-admin .agenda-pagination {
        padding: 18px 22px;
        border-top: 1px solid #edf0ed;
    }

    .agenda-admin .agenda-pagination nav {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .agenda-admin .agenda-pagination nav p {
        margin-bottom: 0;
        font-size: 12px;
        color: var(--agenda-muted);
    }

    .agenda-admin .agenda-pagination nav > div {
        margin-top: 0;
    }

    .agenda-admin .alert {
        border-radius: 10px;
        margin-bottom: 18px;
    }

    .agenda-admin .agenda-result-count {
        color: var(--agenda-muted);
        font-size: 12px;
        white-space: nowrap;
    }

    @media (max-width: 900px) {
        .agenda-admin .agenda-stat-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .agenda-admin .agenda-stat {
            padding: 14px;
            gap: 9px;
        }

        .agenda-admin .agenda-filter-form {
            grid-template-columns: 1fr 1fr;
        }

        .agenda-admin .agenda-filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 600px) {
        .agenda-admin .agenda-stat-grid {
            grid-template-columns: 1fr;
        }

        .agenda-admin .agenda-stat {
            padding: 15px;
        }

        .agenda-admin .agenda-filter-form {
            grid-template-columns: 1fr;
            padding: 16px;
        }

        .agenda-admin .agenda-filter-actions {
            grid-column: auto;
        }

        .agenda-admin .agenda-panel-heading {
            padding: 17px;
        }

        .agenda-admin .agenda-table th,
        .agenda-admin .agenda-table td {
            padding: 13px;
        }

        .agenda-admin .agenda-actions {
            justify-content: flex-start;
        }
    }
</style>

<div class="agenda-admin">

    <div class="agenda-header">
        <div>
            <span class="agenda-eyebrow">MANAJEMEN KONTEN</span>
            <h1 class="agenda-title">Agenda Kegiatan</h1>
            <p class="agenda-subtitle">
                Kelola jadwal dan publikasi kegiatan organisasi.
            </p>
        </div>

        <a href="{{ route($routePrefix . 'create') }}"
           class="agenda-btn agenda-btn-primary">
            <span aria-hidden="true">+</span>
            Tambah Agenda
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            Periksa kembali data yang dimasukkan.
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="agenda-stat-grid">
        <div class="agenda-stat">
            <div class="agenda-stat-icon" aria-hidden="true">▦</div>
            <div>
                <div class="agenda-stat-number">{{ $totalEvents }}</div>
                <div class="agenda-stat-label">Total hasil agenda</div>
            </div>
        </div>

        <div class="agenda-stat">
            <div class="agenda-stat-icon" aria-hidden="true">✓</div>
            <div>
                <div class="agenda-stat-number">{{ $publishedCount }}</div>
                <div class="agenda-stat-label">Terbit di halaman publik</div>
            </div>
        </div>

        <div class="agenda-stat">
            <div class="agenda-stat-icon" aria-hidden="true">◷</div>
            <div>
                <div class="agenda-stat-number">{{ $draftCount }}</div>
                <div class="agenda-stat-label">Agenda draft</div>
            </div>
        </div>
    </div>

    <div class="agenda-panel">
        <div class="agenda-panel-heading">
            <h2>Filter Agenda</h2>
            <p>Cari kegiatan berdasarkan judul dan status publikasi.</p>
        </div>

        <form method="GET"
              action="{{ route($routePrefix . 'index') }}"
              class="agenda-filter-form">

            <div class="agenda-field">
                <label for="agenda-search">Cari agenda</label>
                <input
                    type="search"
                    id="agenda-search"
                    name="search"
                    class="agenda-control"
                    placeholder="Masukkan judul agenda..."
                    value="{{ request('search') }}">
            </div>

            <div class="agenda-field">
                <label for="agenda-status">Status publikasi</label>
                <select id="agenda-status" name="status" class="agenda-control">
                    <option value="">Semua status</option>
                    <option value="draft" @selected(request('status') === 'draft')>
                        Draft
                    </option>
                    <option value="published" @selected(request('status') === 'published')>
                        Dipublikasikan
                    </option>
                </select>
            </div>

            <div class="agenda-filter-actions">
                <button class="agenda-btn agenda-btn-primary" type="submit">
                    Terapkan
                </button>

                <a href="{{ route($routePrefix . 'index') }}"
                   class="agenda-btn agenda-btn-light">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="agenda-panel">
        <div class="agenda-panel-heading"
             style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <div>
                <h2>Daftar Agenda</h2>
                <p>Informasi jadwal dan status publikasi kegiatan.</p>
            </div>

            <span class="agenda-result-count">
                Total hasil: {{ $totalEvents }}
            </span>
        </div>

        <div class="agenda-table-wrap">
            <table class="agenda-table">
                <thead>
                    <tr>
                        <th>Agenda</th>

                        @unless($commissariatAdmin)
                            <th>Organisasi</th>
                        @endunless

                        <th>Jadwal</th>
                        <th>Status</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>
                                <div class="agenda-event-title">
                                    {{ $event->title }}
                                </div>

                                <div class="agenda-meta">
                                    {{ $event->location ?: 'Lokasi belum diisi' }}
                                </div>
                            </td>

                            @unless($commissariatAdmin)
                                <td>
                                    {{ $event->organization?->name ?? '—' }}
                                </td>
                            @endunless

                            <td>
                                <div>
                                    {{ $event->starts_at?->format('d M Y, H:i') ?? 'Belum ditentukan' }}
                                </div>

                                @if($event->ends_at)
                                    <div class="agenda-meta">
                                        Sampai {{ $event->ends_at->format('d M Y, H:i') }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                @if($event->status === 'published')
                                    <span class="agenda-status agenda-status-published">
                                        <span aria-hidden="true">●</span>
                                        Terbit
                                    </span>
                                @else
                                    <span class="agenda-status agenda-status-draft">
                                        <span aria-hidden="true">●</span>
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="agenda-actions">
                                    <a href="{{ route($routePrefix . 'edit', $event) }}"
                                       class="agenda-btn agenda-btn-edit">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route($routePrefix . 'destroy', $event) }}"
                                          onsubmit="return confirm('Hapus agenda ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="agenda-btn agenda-btn-delete"
                                                type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $commissariatAdmin ? 4 : 5 }}"
                                class="agenda-empty">
                                <div class="agenda-empty-icon" aria-hidden="true">▦</div>

                                <div class="agenda-empty-title">
                                    Belum ada agenda
                                </div>

                                <p class="agenda-empty-description">
                                    Belum ada data yang sesuai dengan filter.
                                    Tambahkan agenda untuk mulai mengisi daftar kegiatan.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($events->hasPages())
            <div class="agenda-pagination">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
