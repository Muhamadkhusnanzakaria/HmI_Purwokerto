@extends('admin.layout.app')

@section('title', 'Tambah Berita')

@section('content')
@php
$isCommissariateAdmin = auth()->user()
->roles()
->where('roles.code', 'admin_komisariat')
->wherePivot('status', 'active')
->wherePivotNull('revoked_at')
->exists();

$newsRoute = $isCommissariateAdmin
? 'admin.commissariate.berita.'
: 'admin.berita.';
@endphp
<div class="news-page">

    <div class="news-page-header">
        <div>
            <h2>Tambah Berita</h2>
            <p>Buat berita atau artikel baru untuk HMI Cabang Purwokerto.</p>
        </div>

        <a href="{{ route($newsRoute . 'index') }}"
            class="admin-button admin-button-secondary">
            Kembali
        </a>
    </div>

    @if ($errors->any())
    <div class="admin-alert admin-alert-error">
        <strong>Periksa kembali data yang kamu masukkan.</strong>

        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route($newsRoute . 'store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="verification-form">

        @csrf

        <div class="form-group">
            <label for="title">Judul Berita *</label>

            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                maxlength="255"
                required
                placeholder="Masukkan judul berita">
        </div>

        <div class="form-group">
            <label for="category_id">Kategori</label>

            <select id="category_id" name="category_id">
                <option value="">Pilih kategori</option>

                @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected(old('category_id')==$category->id)
                    >
                    {{ $category->name }}
                </option>
                @endforeach
            </select>

            @if ($categories->isEmpty())
            <small>
                Belum ada kategori. Kamu bisa menambahkannya
                saat fitur manajemen kategori tersedia.
            </small>
            @endif
        </div>

        {{-- Gambar utama berita --}}
        <div class="form-group">
            <label for="featured_image">Gambar Utama Berita</label>

            <input
                type="file"
                id="featured_image"
                name="featured_image"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

            <small>
                Format JPG, JPEG, PNG, atau WebP.
                Ukuran maksimal 2 MB.
            </small>

            <div id="image-preview-container"
                style="display: none; margin-top: 15px;">

                <p style="margin-bottom: 8px;">
                    <strong>Pratinjau Gambar</strong>
                </p>

                <img
                    id="image-preview"
                    src=""
                    alt="Pratinjau gambar utama berita"
                    style="
                        display: block;
                        width: 100%;
                        max-width: 420px;
                        max-height: 260px;
                        object-fit: contain;
                        border-radius: 8px;
                        border: 1px solid #ddd;
                        background: #f8f8f8;
                    ">

                <button
                    type="button"
                    id="remove-image"
                    class="admin-button admin-button-secondary"
                    style="margin-top: 10px;">
                    Hapus Pilihan Gambar
                </button>
            </div>
        </div>

        <div class="form-group">
            <label for="excerpt">Ringkasan Berita</label>

            <textarea
                id="excerpt"
                name="excerpt"
                rows="3"
                maxlength="500"
                placeholder="Tuliskan ringkasan singkat berita">{{ old('excerpt') }}</textarea>
        </div>

        <div class="form-group">
            <label for="body">Isi Berita *</label>

            <textarea
                id="body"
                name="body"
                rows="12"
                required
                placeholder="Tuliskan isi berita lengkap di sini">{{ old('body') }}</textarea>
        </div>

        <div class="admin-alert">
            Berita akan disimpan sebagai <strong>draft</strong>.
            Berita belum tampil di website publik sampai alur publikasi
            diterapkan.
        </div>

        <div class="registration-filter-actions">
            <button type="submit"
                class="admin-button admin-button-primary">
                Simpan Draft
            </button>

            <a href="{{ route($newsRoute . 'index') }}"
                class="admin-button admin-button-secondary">
                Batal
            </a>
        </div>

    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('featured_image');
        const container = document.getElementById('image-preview-container');
        const preview = document.getElementById('image-preview');
        const removeButton = document.getElementById('remove-image');

        let previewUrl = null;

        input.addEventListener('change', function() {
            const file = this.files[0];

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (!file) {
                container.style.display = 'none';
                preview.removeAttribute('src');
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Pilih gambar berformat JPG, JPEG, PNG, atau WebP.');
                this.value = '';
                container.style.display = 'none';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2 MB.');
                this.value = '';
                container.style.display = 'none';
                return;
            }

            previewUrl = URL.createObjectURL(file);
            preview.src = previewUrl;
            container.style.display = 'block';
        });

        removeButton.addEventListener('click', function() {
            input.value = '';

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            preview.removeAttribute('src');
            container.style.display = 'none';
        });
    });
</script>
@endsection
