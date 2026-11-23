@extends('admin.layout.app')

@section('title', 'Edit Berita')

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

    {{-- Header --}}
    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Edit Berita</h2>
            <p>Perbarui informasi berita yang sudah tersimpan.</p>
        </div>

        <a href="{{ route($newsRoute . 'index') }}"
           class="admin-button admin-button-secondary">
            Kembali
        </a>
    </div>

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="news-alert news-alert-error">
            <div>
                <strong>Periksa kembali data berikut:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Form edit --}}
    <section class="news-card">
        <div class="news-card-header">
            <h3>Informasi Berita</h3>
        </div>

        <form
            action="{{ route($newsRoute . 'update', $article->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="news-edit-form"
        >
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div class="news-form-group">
                <label for="title">Judul Berita *</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $article->title) }}"
                    maxlength="255"
                    required
                >
            </div>

            {{-- Kategori --}}
            <div class="news-form-group">
                <label for="category_id">Kategori</label>

                <select id="category_id" name="category_id">
                    <option value="">Pilih kategori</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(
                                old('category_id', $article->category_id)
                                == $category->id
                            )
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Gambar utama --}}
            <div class="news-form-group">
                <label for="featured_image">Gambar Utama Berita</label>

                @if ($article->featuredImage)
                    <div style="margin-bottom: 15px;">
                        <p style="margin-bottom: 8px;">
                            <strong>Gambar saat ini</strong>
                        </p>

                        <img
                            src="{{ asset('storage/' . $article->featuredImage->path) }}"
                            alt="{{ $article->featuredImage->alt_text ?: $article->title }}"
                            style="
                                display: block;
                                width: 100%;
                                max-width: 420px;
                                max-height: 260px;
                                object-fit: contain;
                                border: 1px solid #ddd;
                                border-radius: 8px;
                                background: #f8f8f8;
                            "
                        >
                    </div>
                @else
                    <p style="margin-bottom: 12px;">
                        Belum ada gambar utama untuk berita ini.
                    </p>
                @endif

                <input
                    type="file"
                    id="featured_image"
                    name="featured_image"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                >

                <small>
                    Pilih gambar baru hanya jika ingin mengganti gambar saat ini.
                    Format JPG, JPEG, PNG, atau WebP; maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti gambar.
                </small>

                <div
                    id="new-image-preview-container"
                    style="display: none; margin-top: 15px;"
                >
                    <p style="margin-bottom: 8px;">
                        <strong>Pratinjau Gambar Baru</strong>
                    </p>

                    <img
                        id="new-image-preview"
                        src=""
                        alt="Pratinjau gambar baru"
                        style="
                            display: block;
                            width: 100%;
                            max-width: 420px;
                            max-height: 260px;
                            object-fit: contain;
                            border: 1px solid #ddd;
                            border-radius: 8px;
                            background: #f8f8f8;
                        "
                    >

                    <button
                        type="button"
                        id="remove-new-image"
                        class="admin-button admin-button-secondary"
                        style="margin-top: 10px;"
                    >
                        Batalkan Gambar Baru
                    </button>
                </div>
            </div>

            {{-- Ringkasan --}}
            <div class="news-form-group">
                <label for="excerpt">Ringkasan Berita</label>

                <textarea
                    id="excerpt"
                    name="excerpt"
                    rows="4"
                    maxlength="500"
                >{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>

            {{-- Isi berita --}}
            <div class="news-form-group">
                <label for="body">Isi Berita *</label>

                <textarea
                    id="body"
                    name="body"
                    rows="14"
                    required
                >{{ old('body', $article->body) }}</textarea>
            </div>

            {{-- Informasi status --}}
            <div class="news-edit-info">
                <strong>Status saat ini:</strong>
                {{ ucfirst(str_replace('_', ' ', $article->status ?? 'draft')) }}

                <p>
                    Mengedit konten tidak otomatis mengubah status berita.
                </p>
            </div>

            {{-- Tombol --}}
            <div class="news-edit-actions">
                <button
                    type="submit"
                    class="admin-button admin-button-primary"
                >
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route($newsRoute . 'index') }}"
                    class="admin-button admin-button-secondary"
                >
                    Batal
                </a>
            </div>

        </form>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('featured_image');
    const container = document.getElementById('new-image-preview-container');
    const preview = document.getElementById('new-image-preview');
    const removeButton = document.getElementById('remove-new-image');

    let previewUrl = null;

    function clearPreview() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        preview.removeAttribute('src');
        container.style.display = 'none';
    }

    input.addEventListener('change', function () {
        clearPreview();

        const file = this.files[0];

        if (!file) {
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
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            this.value = '';
            return;
        }

        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        container.style.display = 'block';
    });

    removeButton.addEventListener('click', function () {
        input.value = '';
        clearPreview();
    });

    window.addEventListener('beforeunload', function () {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    });
});
</script>
@endsection
