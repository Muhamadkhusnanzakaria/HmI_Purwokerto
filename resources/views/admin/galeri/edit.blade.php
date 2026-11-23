
@extends('admin.layout.app')

@section('title', 'Edit Album Galeri')

@section('content')
@php
    $isKomisariat = request()->routeIs('admin.commissariates.*');

    $indexRoute = $isKomisariat
        ? 'admin.commissariates.galeri.index'
        : 'admin.galeri.index';

    $updateRoute = $isKomisariat
        ? 'admin.commissariates.galeri.update'
        : 'admin.galeri.update';
@endphp

<style>
    .ge-wrap {
        --green: #124638;
        --dark: #0b3329;
        --gold: #c5a15a;
        color: #18352e;
        padding: 12px 0 32px;
    }

    .ge-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
    }

    .ge-title {
        color: var(--dark);
        font-size: 30px;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .ge-subtitle {
        color: #75857f;
        margin: 0;
        font-size: 13px;
    }

    .ge-card {
        background: white;
        border: 1px solid #e1e9e3;
        border-radius: 15px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .ge-card-head {
        padding: 18px 22px;
        border-bottom: 1px solid #eaf0eb;
        color: var(--dark);
        font-weight: 800;
    }

    .ge-card-body {
        padding: 22px;
    }

    .ge-label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .ge-input {
        width: 100%;
        min-height: 44px;
        padding: 10px 12px;
        border: 1px solid #dce6df;
        border-radius: 9px;
        background: white;
        color: #243d34;
    }

    textarea.ge-input {
        min-height: 110px;
    }

    .ge-field {
        margin-bottom: 20px;
    }

    .ge-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .ge-photos {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }

    .ge-photo {
        border: 1px solid #e1e9e3;
        border-radius: 11px;
        padding: 9px;
        background: #fff;
    }

    .ge-photo img {
        width: 100%;
        height: 130px;
        object-fit: cover;
        border-radius: 7px;
    }

    .ge-photo label {
        display: block;
        margin-top: 10px;
        font-size: 12px;
        color: #a43b32;
        cursor: pointer;
    }

    .ge-help {
        color: #75857f;
        font-size: 12px;
        margin-top: 7px;
    }

    .ge-btn {
        display: inline-block;
        padding: 11px 17px;
        border: 0;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .ge-btn-back {
        color: var(--green);
        background: #edf4ee;
    }

    .ge-btn-save {
        color: white;
        background: var(--green);
    }

    .ge-btn-save:hover {
        background: var(--dark);
        color: white;
    }

    .ge-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .ge-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .ge-grid {
            grid-template-columns: 1fr;
        }

        .ge-actions {
            flex-direction: column-reverse;
        }

        .ge-btn {
            text-align: center;
            width: 100%;
        }
    }
</style>

<div class="container-fluid ge-wrap">

    <header class="ge-header">
        <div>
            <div style="color:#99783c;font-size:11px;font-weight:800;letter-spacing:1.5px;margin-bottom:8px;">
                MANAJEMEN DOKUMENTASI
            </div>

            <h1 class="ge-title">Edit Album Galeri</h1>

            <p class="ge-subtitle">
                Ubah informasi album dan kelola foto dokumentasi.
            </p>
        </div>

        <a href="{{ route($indexRoute) }}" class="ge-btn ge-btn-back">
            ← Kembali ke Daftar Album
        </a>
    </header>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Perubahan belum dapat disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route($updateRoute, $album->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <section class="ge-card">
            <div class="ge-card-head">Informasi Album</div>

            <div class="ge-card-body">

                <div class="ge-field">
                    <label for="title" class="ge-label">Judul Album *</label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        class="ge-input"
                        value="{{ old('title', $album->title) }}"
                        maxlength="255"
                        required>
                </div>

                <div class="ge-field">
                    <label for="description" class="ge-label">Deskripsi</label>
                    <textarea
                        name="description"
                        id="description"
                        class="ge-input"
                        rows="4">{{ old('description', $album->description) }}</textarea>
                </div>

                <div class="ge-grid">
                    <div class="ge-field">
                        <label for="category" class="ge-label">Kategori *</label>
                        <select name="category" id="category" class="ge-input" required>
                            <option value="perkaderan" @selected(old('category', $album->category) === 'perkaderan')>
                                Perkaderan
                            </option>
                            <option value="organisasi" @selected(old('category', $album->category) === 'organisasi')>
                                Organisasi
                            </option>
                            <option value="pengabdian" @selected(old('category', $album->category) === 'pengabdian')>
                                Pengabdian
                            </option>
                            <option value="diskusi" @selected(old('category', $album->category) === 'diskusi')>
                                Diskusi & Kajian
                            </option>
                        </select>
                    </div>

                    <div class="ge-field">
                        <label for="event_date" class="ge-label">Tanggal Kegiatan</label>
                        <input
                            type="date"
                            name="event_date"
                            id="event_date"
                            class="ge-input"
                            value="{{ old('event_date', $album->event_date?->format('Y-m-d')) }}">
                    </div>
                </div>

                <div class="ge-field">
                    <label for="status" class="ge-label">Status Album *</label>
                    <select name="status" id="status" class="ge-input" required>
                        <option value="draft" @selected(old('status', $album->status) === 'draft')>
                            Draft
                        </option>
                        <option value="published" @selected(old('status', $album->status) === 'published')>
                            Dipublikasikan
                        </option>
                        <option value="archived" @selected(old('status', $album->status) === 'archived')>
                            Arsip
                        </option>
                    </select>
                    <p class="ge-help">
                        Album yang diarsipkan atau berstatus draft tidak tampil di galeri publik.
                    </p>
                </div>

            </div>
        </section>

        <section class="ge-card">
            <div class="ge-card-head">
                Foto Saat Ini ({{ $album->items->count() }})
            </div>

            <div class="ge-card-body">
                @if ($album->items->isNotEmpty())
                    <p class="ge-help" style="margin-top:0;margin-bottom:16px;">
                        Centang "Hapus foto ini" pada foto yang ingin dikeluarkan dari album.
                    </p>

                    <div class="ge-photos">
                        @foreach ($album->items as $item)
                            @php
                                $asset = $item->mediaAsset;
                            @endphp

                            @if ($asset && $asset->path)
                                <div class="ge-photo">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk($asset->disk)->url($asset->path) }}"
                                        alt="{{ $asset->alt_text ?: $album->title }}">

                                    <label>
                                        <input
                                            type="checkbox"
                                            name="delete_photos[]"
                                            value="{{ $item->id }}"
                                            @checked(in_array(
                                                $item->id,
                                                old('delete_photos', [])
                                            ))>
                                        Hapus foto ini
                                    </label>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <p class="ge-help">Album ini belum memiliki foto.</p>
                @endif
            </div>
        </section>

        <section class="ge-card">
            <div class="ge-card-head">Tambah Foto Baru</div>

            <div class="ge-card-body">
                <div class="ge-field">
                    <label for="photos" class="ge-label">Pilih Foto</label>
                    <input
                        type="file"
                        name="photos[]"
                        id="photos"
                        class="ge-input"
                        accept="image/jpeg,image/png,image/webp"
                        multiple>

                    <p class="ge-help">
                        Format JPG, PNG, atau WEBP. Maksimal 10 MB per foto.
                        Total foto setelah perubahan maksimal 30 per album.
                    </p>
                </div>

                <div id="new-photo-preview" class="ge-photos"></div>
            </div>
        </section>

        <div class="ge-actions">
            <a href="{{ route($indexRoute) }}" class="ge-btn ge-btn-back">
                Batal
            </a>

            <button
                type="submit"
                class="ge-btn ge-btn-save"
                onclick="return confirm('Simpan perubahan album ini?')">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('photos');
    const preview = document.getElementById('new-photo-preview');

    if (!input || !preview) return;

    let objectUrls = [];

    input.addEventListener('change', function () {
        objectUrls.forEach(url => URL.revokeObjectURL(url));
        objectUrls = [];
        preview.innerHTML = '';

        Array.from(input.files || []).forEach(function (file) {
            if (!file.type.startsWith('image/')) return;

            const card = document.createElement('div');
            card.className = 'ge-photo';

            const image = document.createElement('img');
            const url = URL.createObjectURL(file);

            objectUrls.push(url);
            image.src = url;
            image.alt = file.name;

            const caption = document.createElement('p');
            caption.className = 'ge-help';
            caption.textContent = file.name;

            card.appendChild(image);
            card.appendChild(caption);
            preview.appendChild(card);
        });
    });
});
</script>
@endsection
