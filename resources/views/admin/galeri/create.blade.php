
@extends('admin.layout.app')

@section('title', 'Tambah Album Galeri')

@section('content')
@php
    $isKomisariat = request()->routeIs('admin.commissariates.*');

    $indexRoute = $isKomisariat
        ? 'admin.commissariates.galeri.index'
        : 'admin.galeri.index';

    $storeRoute = $isKomisariat
        ? 'admin.commissariates.galeri.store'
        : 'admin.galeri.store';
@endphp

<style>
    .gallery-create {
        --gc-green: #124638;
        --gc-green-dark: #0b3329;
        --gc-gold: #c5a15a;
        --gc-text: #18352e;
        --gc-muted: #75857f;
        color: var(--gc-text);
        padding: 12px 0 32px;
    }

    .gallery-create * {
        box-sizing: border-box;
    }

    .gc-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 26px;
    }

    .gc-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #99783c;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .gc-eyebrow::before {
        content: "";
        width: 25px;
        height: 2px;
        background: var(--gc-gold);
    }

    .gc-title {
        margin: 0 0 7px;
        font-size: clamp(24px, 3vw, 32px);
        font-weight: 800;
        letter-spacing: -1px;
        color: var(--gc-green-dark);
    }

    .gc-subtitle {
        color: var(--gc-muted);
        margin: 0;
        font-size: 14px;
        line-height: 1.7;
    }

    .gc-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 44px;
        padding: 11px 17px;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #dce6df;
        cursor: pointer;
        transition: .2s ease;
    }

    .gc-btn-back {
        background: white;
        color: var(--gc-green);
    }

    .gc-btn-back:hover {
        background: #f0f6f2;
        color: var(--gc-green-dark);
        border-color: #b7cbbf;
    }

    .gc-btn-primary {
        color: white;
        background: var(--gc-green);
        border-color: var(--gc-green);
        box-shadow: 0 6px 15px #1246381a;
    }

    .gc-btn-primary:hover {
        color: white;
        background: var(--gc-green-dark);
        transform: translateY(-1px);
    }

    .gc-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 300px;
        align-items: start;
        gap: 22px;
    }

    .gc-main {
        display: grid;
        gap: 22px;
        min-width: 0;
    }

    .gc-card {
        background: white;
        border: 1px solid #e1e9e3;
        border-radius: 17px;
        overflow: hidden;
        box-shadow: 0 7px 24px #18352e05;
    }

    .gc-card-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 21px 24px;
        border-bottom: 1px solid #eaf0eb;
    }

    .gc-card-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #edf5ef;
        color: var(--gc-green);
        font-size: 19px;
        flex-shrink: 0;
    }

    .gc-card-heading h2 {
        margin: 0 0 4px;
        color: var(--gc-green-dark);
        font-size: 16px;
        font-weight: 800;
    }

    .gc-card-heading p {
        margin: 0;
        color: var(--gc-muted);
        font-size: 12px;
    }

    .gc-card-body {
        padding: 24px;
    }

    .gc-field {
        margin-bottom: 22px;
    }

    .gc-field:last-child {
        margin-bottom: 0;
    }

    .gc-label {
        display: block;
        margin-bottom: 9px;
        color: #30483f;
        font-size: 13px;
        font-weight: 750;
    }

    .gc-required {
        color: #c44d45;
    }

    .gc-input {
        display: block;
        width: 100%;
        min-height: 46px;
        padding: 12px 14px;
        color: #243d34;
        background-color: #fff;
        border: 1px solid #dce6df;
        border-radius: 10px;
        outline: none;
        font: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s;
    }

    .gc-input:focus {
        border-color: #67937d;
        box-shadow: 0 0 0 3px #12463812;
    }

    .gc-input::placeholder {
        color: #a2ada7;
    }

    textarea.gc-input {
        min-height: 125px;
        resize: vertical;
        line-height: 1.7;
    }

    .gc-hint {
        display: block;
        margin-top: 8px;
        color: var(--gc-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .gc-two-columns {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .gc-status-note {
        margin-top: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #f7f5ed;
        border: 1px solid #eee6d1;
        color: #786239;
        font-size: 12px;
        line-height: 1.7;
    }

    .gc-upload {
        display: block;
        padding: 26px 18px;
        border: 1.5px dashed #b9cbbd;
        border-radius: 13px;
        background: #f9fbf9;
        text-align: center;
        cursor: pointer;
        transition: .2s ease;
    }

    .gc-upload:hover,
    .gc-upload.dragover {
        border-color: var(--gc-green);
        background: #f0f7f1;
    }

    .gc-upload-icon {
        display: grid;
        place-items: center;
        width: 51px;
        height: 51px;
        margin: 0 auto 12px;
        border-radius: 15px;
        background: #e8f2ea;
        color: var(--gc-green);
        font-size: 24px;
    }

    .gc-upload-title {
        margin: 0 0 6px;
        color: var(--gc-green-dark);
        font-size: 14px;
        font-weight: 800;
    }

    .gc-upload-description {
        margin: 0;
        color: var(--gc-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .gc-file-input {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    .gc-preview-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-top: 17px;
    }

    .gc-preview-item {
        min-width: 0;
        padding: 7px;
        border: 1px solid #e1e9e3;
        border-radius: 11px;
        background: white;
    }

    .gc-preview-item img {
        width: 100%;
        height: 105px;
        display: block;
        object-fit: cover;
        border-radius: 7px;
    }

    .gc-preview-name {
        margin-top: 8px;
        color: #66766d;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .gc-sidebar {
        display: grid;
        gap: 18px;
    }

    .gc-info-panel {
        padding: 21px;
        background: #f2f7f2;
        border: 1px solid #e0e9df;
        border-radius: 15px;
    }

    .gc-info-panel h3 {
        margin: 0 0 12px;
        color: var(--gc-green-dark);
        font-size: 14px;
        font-weight: 800;
    }

    .gc-info-panel p {
        margin: 0;
        color: #64766a;
        font-size: 12px;
        line-height: 1.8;
    }

    .gc-info-list {
        display: grid;
        gap: 13px;
        margin: 16px 0 0;
        padding: 0;
        list-style: none;
    }

    .gc-info-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #53675b;
        font-size: 12px;
        line-height: 1.6;
    }

    .gc-info-check {
        color: #367652;
        font-weight: 900;
    }

    .gc-alert {
        padding: 15px 18px;
        margin-bottom: 22px;
        border-radius: 12px;
        font-size: 13px;
    }

    .gc-alert ul {
        padding-left: 20px;
    }

    .gc-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 2px;
    }

    @media (max-width: 991px) {
        .gc-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .gc-sidebar {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .gallery-create {
            padding-top: 4px;
        }

        .gc-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }

        .gc-header .gc-btn {
            width: 100%;
        }

        .gc-card-heading {
            padding: 18px;
        }

        .gc-card-body {
            padding: 18px;
        }

        .gc-two-columns,
        .gc-sidebar {
            grid-template-columns: minmax(0, 1fr);
            gap: 0;
        }

        .gc-preview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .gc-actions {
            flex-direction: column-reverse;
        }

        .gc-actions .gc-btn {
            width: 100%;
        }
    }
</style>

<div class="container-fluid gallery-create">

    <header class="gc-header">
        <div>
            <div class="gc-eyebrow">Manajemen Dokumentasi</div>
            <h1 class="gc-title">Tambah Album Galeri</h1>
            <p class="gc-subtitle">
                Kelola dokumentasi kegiatan dan arsip visual organisasi.
            </p>
        </div>

        <a href="{{ route($indexRoute) }}" class="gc-btn gc-btn-back">
            <span aria-hidden="true">←</span> Kembali ke Daftar Album
        </a>
    </header>

    @if ($errors->any())
        <div class="alert alert-danger gc-alert">
            <strong>Album belum dapat disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route($storeRoute) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="gc-layout">
            <div class="gc-main">

                <section class="gc-card">
                    <div class="gc-card-heading">
                        <div class="gc-card-icon" aria-hidden="true">▤</div>
                        <div>
                            <h2>Informasi Album</h2>
                            <p>Lengkapi informasi dasar dokumentasi.</p>
                        </div>
                    </div>

                    <div class="gc-card-body">

                        <div class="gc-field">
                            <label for="title" class="gc-label">
                                Judul Album <span class="gc-required">*</span>
                            </label>
                            <input
                                type="text"
                                name="title"
                                id="title"
                                class="gc-input"
                                value="{{ old('title') }}"
                                placeholder="Contoh: Pelatihan Kader HMI"
                                maxlength="255"
                                required>
                        </div>

                        <div class="gc-field">
                            <label for="description" class="gc-label">
                                Deskripsi Album
                            </label>
                            <textarea
                                name="description"
                                id="description"
                                class="gc-input"
                                rows="4"
                                placeholder="Ceritakan kegiatan, tujuan, dan momen yang didokumentasikan...">{{ old('description') }}</textarea>
                            <small class="gc-hint">
                                Tuliskan deskripsi singkat agar pengunjung memahami isi album.
                            </small>
                        </div>

                        <div class="gc-two-columns">
                            <div class="gc-field">
                                <label for="category" class="gc-label">
                                    Kategori <span class="gc-required">*</span>
                                </label>
                                <select
                                    name="category"
                                    id="category"
                                    class="gc-input"
                                    required>
                                    <option value="">Pilih kategori</option>
                                    <option value="perkaderan" @selected(old('category') === 'perkaderan')>
                                        Perkaderan
                                    </option>
                                    <option value="organisasi" @selected(old('category', 'organisasi') === 'organisasi')>
                                        Organisasi
                                    </option>
                                    <option value="pengabdian" @selected(old('category') === 'pengabdian')>
                                        Pengabdian
                                    </option>
                                    <option value="diskusi" @selected(old('category') === 'diskusi')>
                                        Diskusi & Kajian
                                    </option>
                                </select>
                            </div>

                            <div class="gc-field">
                                <label for="event_date" class="gc-label">
                                    Tanggal Kegiatan
                                </label>
                                <input
                                    type="date"
                                    name="event_date"
                                    id="event_date"
                                    class="gc-input"
                                    value="{{ old('event_date') }}">
                            </div>
                        </div>

                        <div class="gc-field">
                            <label for="status" class="gc-label">
                                Status Album <span class="gc-required">*</span>
                            </label>
                            <select
                                name="status"
                                id="status"
                                class="gc-input"
                                required>
                                <option value="draft" @selected(old('status', 'draft') === 'draft')>
                                    Simpan sebagai Draft
                                </option>

                                @unless ($isKomisariat)
                                    <option value="published" @selected(old('status') === 'published')>
                                        Publikasikan Sekarang
                                    </option>
                                    <option value="archived" @selected(old('status') === 'archived')>
                                        Arsip
                                    </option>
                                @else
                                    <option value="pending_review" @selected(old('status') === 'pending_review')>
                                        Ajukan untuk Ditinjau
                                    </option>
                                @endunless
                            </select>

                            @if ($isKomisariat)
                                <div class="gc-status-note">
                                    Album komisariat akan ditinjau oleh Super Admin sebelum dipublikasikan.
                                </div>
                            @else
                                <small class="gc-hint">
                                    Pilih publikasi jika album sudah siap ditampilkan di website.
                                </small>
                            @endif
                        </div>

                    </div>
                </section>

                <section class="gc-card">
                    <div class="gc-card-heading">
                        <div class="gc-card-icon" aria-hidden="true">▧</div>
                        <div>
                            <h2>Foto Dokumentasi</h2>
                            <p>Unggah foto yang akan dimasukkan ke dalam album.</p>
                        </div>
                    </div>

                    <div class="gc-card-body">
                        <label for="photos" class="gc-upload" id="photo-dropzone">
                            <span class="gc-upload-icon" aria-hidden="true">↑</span>
                            <span class="gc-upload-title d-block">
                                Klik untuk memilih foto
                            </span>
                            <span class="gc-upload-description d-block">
                                JPG, PNG, atau WEBP<br>
                                Maksimal 10 MB per foto dan 30 foto per album
                            </span>
                        </label>

                        <input
                            type="file"
                            name="photos[]"
                            id="photos"
                            class="gc-file-input"
                            accept="image/jpeg,image/png,image/webp"
                            multiple>

                        <div id="photo-preview" class="gc-preview-grid"></div>

                        <small class="gc-hint" id="photo-count">
                            Belum ada foto yang dipilih.
                        </small>
                    </div>
                </section>

                <div class="gc-actions">
                    <a href="{{ route($indexRoute) }}" class="gc-btn gc-btn-back">
                        Batal
                    </a>

                    <button type="submit" class="gc-btn gc-btn-primary">
                        <span aria-hidden="true">✓</span> Simpan Album
                    </button>
                </div>

            </div>

            <aside class="gc-sidebar">
                <section class="gc-info-panel">
                    <h3>Petunjuk Pengisian</h3>
                    <p>
                        Gunakan informasi yang jelas agar dokumentasi mudah ditemukan
                        dan dipahami pengunjung website.
                    </p>

                    <ul class="gc-info-list">
                        <li>
                            <span class="gc-info-check">✓</span>
                            <span>Gunakan judul yang menggambarkan kegiatan.</span>
                        </li>
                        <li>
                            <span class="gc-info-check">✓</span>
                            <span>Pilih kategori yang sesuai dengan kegiatan.</span>
                        </li>
                        <li>
                            <span class="gc-info-check">✓</span>
                            <span>Unggah foto yang relevan dan berkualitas.</span>
                        </li>
                        <li>
                            <span class="gc-info-check">✓</span>
                            <span>Periksa status album sebelum menyimpan.</span>
                        </li>
                    </ul>
                </section>

                <section class="gc-info-panel">
                    <h3>Alur Publikasi</h3>
                    <p>
                        @if ($isKomisariat)
                            Album yang diajukan akan menunggu peninjauan Super Admin.
                        @else
                            Super Admin dapat menerbitkan album agar tampil di website publik.
                        @endif
                    </p>
                </section>
            </aside>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('photos');
    const preview = document.getElementById('photo-preview');
    const count = document.getElementById('photo-count');
    const dropzone = document.getElementById('photo-dropzone');

    if (!input || !preview || !count || !dropzone) return;

    let objectUrls = [];

    function clearPreview() {
        objectUrls.forEach(function (url) {
            URL.revokeObjectURL(url);
        });

        objectUrls = [];
        preview.innerHTML = '';
    }

    input.addEventListener('change', function () {
        clearPreview();

        const files = Array.from(input.files || []);

        count.textContent = files.length
            ? files.length + ' foto dipilih.'
            : 'Belum ada foto yang dipilih.';

        files.forEach(function (file) {
            if (!file.type.startsWith('image/')) return;

            const card = document.createElement('div');
            card.className = 'gc-preview-item';

            const image = document.createElement('img');
            const url = URL.createObjectURL(file);
            objectUrls.push(url);

            image.src = url;
            image.alt = file.name;

            const name = document.createElement('div');
            name.className = 'gc-preview-name';
            name.textContent = file.name;

            card.appendChild(image);
            card.appendChild(name);
            preview.appendChild(card);
        });
    });

    ['dragenter', 'dragover'].forEach(function (eventName) {
        dropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropzone.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(function (eventName) {
        dropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropzone.classList.remove('dragover');
        });
    });

    dropzone.addEventListener('drop', function (event) {
        if (!event.dataTransfer || !event.dataTransfer.files.length) return;

        input.files = event.dataTransfer.files;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });
});
</script>
@endsection
