@extends('admin.layout.app')

@section('title', 'Tambah Alumni KAHMI')

@section('content')
<div class="news-page">
    <div class="news-page-header">
        <div>
            <h2>Tambah Alumni KAHMI</h2>
            <p>Tambahkan profil alumni untuk dikelola dalam direktori KAHMI.</p>
        </div>

        <a href="{{ route('admin.kahmi.alumni.index') }}"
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

    <form action="{{ route('admin.kahmi.alumni.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="verification-form alumni-form">

        @csrf

        <div class="form-group">
            <label for="full_name">Nama Lengkap Alumni *</label>
            <input type="text"
                id="full_name"
                name="full_name"
                value="{{ old('full_name') }}"
                maxlength="180"
                required
                placeholder="Masukkan nama lengkap">
        </div>

        <div class="form-group">
            <label for="photo">Foto Profil Alumni</label>

            <input
                type="file"
                id="photo"
                name="photo"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

            <small>Format JPG, PNG, atau WebP. Ukuran maksimal 20 MB.</small>

            <div id="alumni-photo-preview-container"
                style="display:none; margin-top:12px;">
                <img
                    id="alumni-photo-preview"
                    src=""
                    alt="Pratinjau foto alumni"
                    style="width:140px;height:140px;object-fit:cover;border-radius:50%;border:1px solid #ddd;">

                <div>
                    <button type="button"
                        id="alumni-photo-remove"
                        class="admin-button admin-button-secondary">
                        Hapus Pilihan Foto
                    </button>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const input = document.getElementById('photo');
                const container = document.getElementById('alumni-photo-preview-container');
                const preview = document.getElementById('alumni-photo-preview');
                const removeButton = document.getElementById('alumni-photo-remove');
                let previewUrl = null;

                input.addEventListener('change', function() {
                    const file = this.files[0];

                    if (previewUrl) URL.revokeObjectURL(previewUrl);
                    previewUrl = null;

                    if (!file) {
                        container.style.display = 'none';
                        preview.removeAttribute('src');
                        return;
                    }

                    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                        alert('Pilih foto JPG, PNG, atau WebP.');
                        this.value = '';
                        container.style.display = 'none';
                        return;
                    }

                    if (file.size > 20 * 1024 * 1024) {
                        alert('Ukuran foto maksimal 20 MB.');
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

                    if (previewUrl) URL.revokeObjectURL(previewUrl);
                    previewUrl = null;

                    preview.removeAttribute('src');
                    container.style.display = 'none';
                });
            });
        </script>


        <div class="form-group">
            <label for="graduation_year">Tahun Kaderisasi</label>
            <input type="number"
                id="graduation_year"
                name="graduation_year"
                value="{{ old('graduation_year') }}"
                min="1950"
                max="{{ date('Y') + 1 }}"
                placeholder="Contoh: 2018">
        </div>

        <div class="form-group">
            <label for="profession">Profesi</label>
            <input type="text"
                id="profession"
                name="profession"
                value="{{ old('profession') }}"
                maxlength="180"
                placeholder="Contoh: Dosen, pengusaha, advokat">
        </div>

        <div class="form-group">
            <label for="biography">Biografi Singkat</label>
            <textarea id="biography"
                name="biography"
                rows="5"
                placeholder="Tuliskan biografi singkat alumni">{{ old('biography') }}</textarea>
        </div>

        <div class="form-group">
            <label for="visibility">Visibilitas Profil *</label>
            <select id="visibility" name="visibility" required>
                <option value="private"
                    @selected(old('visibility', 'private' )==='private' )>
                    Privat
                </option>
                <option value="members_only"
                    @selected(old('visibility')==='members_only' )>
                    Khusus Anggota
                </option>
                <option value="public"
                    @selected(old('visibility')==='public' )>
                    Publik
                </option>
            </select>
            <small>
                Profil baru tetap disimpan sebagai draf dan tidak langsung
                ditampilkan di website publik.
            </small>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox"
                    name="consent_to_publish"
                    value="1"
                    @checked(old('consent_to_publish'))>
                Alumni telah memberikan persetujuan untuk publikasi profil.
            </label>
            <small>
                Centang hanya jika persetujuan memang sudah diperoleh.
                Persetujuan ini akan dicatat saat profil disimpan.
            </small>
        </div>

        <div class="admin-alert">
            Profil akan disimpan sebagai <strong>Draft</strong>.
            Pengisian formulir ini belum menerbitkan profil ke direktori publik.
        </div>

        <div class="registration-filter-actions">
            <button type="submit"
                class="admin-button admin-button-primary">
                Simpan Draft
            </button>

            <a href="{{ route('admin.kahmi.alumni.index') }}"
                class="admin-button admin-button-secondary">
                Batal
            </a>
        </div>
    </form>
</div>

<style>
    .alumni-form {
        width: 100%;
        box-sizing: border-box;
    }

    .alumni-form .form-group {
        width: 100%;
        margin-bottom: 24px;
    }

    .alumni-form .form-group input:not([type="checkbox"]):not([type="radio"]),
    .alumni-form .form-group select,
    .alumni-form .form-group textarea {
        display: block;
        width: 100%;
        max-width: 100%;
        min-height: 44px;
        padding: 12px 14px;
        box-sizing: border-box;
        border: 1px solid #d8e2df;
        border-radius: 8px;
        background: #fff;
        color: #163d37;
        font: inherit;
        font-size: 14px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .alumni-form .form-group textarea {
        min-height: 150px;
        resize: vertical;
    }

    .alumni-form .form-group input:focus,
    .alumni-form .form-group select:focus,
    .alumni-form .form-group textarea:focus {
        border-color: #0c6b58;
        box-shadow: 0 0 0 3px rgba(12, 107, 88, .10);
    }

    .alumni-form .form-group label {
        display: block;
        margin-bottom: 9px;
        color: #263d38;
        font-size: 13px;
        font-weight: 600;
    }

    .alumni-form .form-group input[type="checkbox"] {
        margin-right: 8px;
        accent-color: #0c6b58;
    }

    .alumni-form .form-group small {
        display: block;
        margin-top: 7px;
        color: #74827e;
        line-height: 1.6;
    }

    @media (max-width: 640px) {
        .alumni-form .form-group {
            margin-bottom: 19px;
        }
    }
</style>

@endsection
