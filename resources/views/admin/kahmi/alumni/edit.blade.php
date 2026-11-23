
{{-- Pertahankan @extends yang sama dengan create.blade.php --}}
@extends('admin.layout.app')

@section('title', 'Tambah Alumni KAHMI')

@section('content')
<div class="edit-alumni-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">MANAJEMEN KAHMI</span>
            <h1>Edit Alumni KAHMI</h1>
            <p>Perbarui informasi profil alumni dalam direktori KAHMI.</p>
        </div>

        <a href="{{ route('admin.kahmi.alumni.index') }}" class="btn-back">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('admin.kahmi.alumni.update', $profile->id) }}"
        enctype="multipart/form-data"
        class="alumni-form"
    >
        @csrf
        @method('PUT')

        <div class="form-section">
            <h2>Informasi Alumni</h2>
            <p class="section-description">
                Lengkapi informasi dasar alumni dengan benar.
            </p>

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="full_name">Nama Lengkap <span>*</span></label>
                    <input
                        id="full_name"
                        type="text"
                        name="full_name"
                        value="{{ old('full_name', $profile->full_name) }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="graduation_year">Tahun Kaderisasi</label>
                    <input
                        id="graduation_year"
                        type="number"
                        name="graduation_year"
                        min="1950"
                        max="{{ date('Y') + 1 }}"
                        value="{{ old('graduation_year', $profile->graduation_year) }}"
                        placeholder="Contoh: 2020"
                    >
                </div>

                <div class="form-group">
                    <label for="profession">Profesi</label>
                    <input
                        id="profession"
                        type="text"
                        name="profession"
                        value="{{ old('profession', $profile->profession) }}"
                        placeholder="Contoh: Dosen"
                    >
                </div>

                <div class="form-group full-width">
                    <label for="current_organization">Instansi Saat Ini</label>
                    <input
                        id="current_organization"
                        type="text"
                        name="current_organization"
                        value="{{ old('current_organization', $profile->current_organization) }}"
                        placeholder="Nama instansi atau organisasi"
                    >
                </div>

                <div class="form-group full-width">
                    <label for="biography">Biografi</label>
                    <textarea
                        id="biography"
                        name="biography"
                        rows="5"
                        placeholder="Tuliskan biografi singkat alumni..."
                    >{{ old('biography', $profile->biography) }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2>Foto Alumni</h2>
            <p class="section-description">
                Format JPG, JPEG, PNG, atau WebP. Ukuran maksimal 20 MB.
            </p>

            <div class="photo-upload">
                <div class="photo-preview-wrapper">
                    @if ($profile->photo && $profile->photo->path)
                        <img
                            id="photoPreview"
                            class="photo-preview"
                            src="{{ \Illuminate\Support\Facades\Storage::disk($profile->photo->disk ?: 'public')->url($profile->photo->path) }}"
                            alt="Foto {{ $profile->full_name }}"
                        >
                    @else
                        <div id="photoPlaceholder" class="photo-placeholder">
                            Foto belum tersedia
                        </div>
                        <img
                            id="photoPreview"
                            class="photo-preview"
                            alt="Preview foto alumni"
                            hidden
                        >
                    @endif
                </div>

                <div class="form-group photo-input">
                    <label for="photo">Pilih Foto Baru</label>
                    <input
                        id="photo"
                        type="file"
                        name="photo"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >
                    <small>
                        Kosongkan jika tidak ingin mengganti foto lama.
                    </small>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2>Pengaturan Publikasi</h2>
            <p class="section-description">
                Atur siapa yang dapat melihat informasi alumni.
            </p>

            <div class="form-grid">
                <div class="form-group">
                    <label for="visibility">Visibilitas Profil <span>*</span></label>
                    <select id="visibility" name="visibility" required>
                        <option value="private"
                            @selected(old('visibility', $profile->visibility) === 'private')>
                            Privat
                        </option>
                        <option value="members_only"
                            @selected(old('visibility', $profile->visibility) === 'members_only')>
                            Anggota
                        </option>
                        <option value="public"
                            @selected(old('visibility', $profile->visibility) === 'public')>
                            Publik
                        </option>
                    </select>
                </div>

                <div class="form-group consent-group">
                    <label class="checkbox-label">
                        <input
                            type="checkbox"
                            name="consent_to_publish"
                            value="1"
                            @checked(old(
                                'consent_to_publish',
                                $profile->consent_to_publish_at ? '1' : ''
                            ))
                        >
                        <span>Persetujuan publikasi sudah diberikan</span>
                    </label>
                    <small>
                        Pastikan persetujuan memang sudah diberikan oleh alumni.
                    </small>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a
                href="{{ route('admin.kahmi.alumni.index') }}"
                class="btn-cancel"
            >
                Batal
            </a>

            <button type="submit" class="btn-save">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<style>
.edit-alumni-page {
    max-width: 1100px;
    width: 100%;
    margin: 0 auto;
    padding: 28px;
    box-sizing: border-box;
    color: #173c32;
}

.page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 26px;
}

.eyebrow {
    color: #0a805b;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.page-heading h1 {
    margin: 8px 0;
    font-size: 27px;
    line-height: 1.3;
    color: #123f32;
}

.page-heading p,
.section-description {
    margin: 0;
    color: #73847b;
    font-size: 13px;
    line-height: 1.7;
}

.btn-back,
.btn-cancel,
.btn-save {
    display: inline-flex;
    min-height: 42px;
    padding: 0 20px;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    box-sizing: border-box;
}

.btn-back,
.btn-cancel {
    background: #fff;
    color: #23483c;
    border: 1px solid #dce6e0;
}

.alumni-form {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.form-section {
    padding: 24px;
    border: 1px solid #e7eee9;
    border-radius: 13px;
    background: #fff;
}

.form-section h2 {
    margin: 0 0 6px;
    font-size: 17px;
    color: #173f32;
}

.section-description {
    margin-bottom: 22px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
}

.full-width {
    grid-column: 1 / -1;
}

.form-group > label {
    color: #314e42;
    font-size: 13px;
    font-weight: 600;
}

.form-group label span {
    color: #d44949;
}

.form-group input:not([type="checkbox"]):not([type="file"]),
.form-group select,
.form-group textarea {
    display: block;
    width: 100%;
    min-height: 44px;
    padding: 11px 13px;
    border: 1px solid #dbe5de;
    border-radius: 8px;
    background: #fff;
    color: #173c32;
    font: inherit;
    font-size: 13px;
    box-sizing: border-box;
}

.form-group textarea {
    min-height: 120px;
    resize: vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #168361;
    box-shadow: 0 0 0 3px rgba(22, 131, 97, .10);
}

.photo-upload {
    display: flex;
    align-items: center;
    gap: 24px;
}

.photo-preview-wrapper {
    width: 112px;
    height: 112px;
    flex: 0 0 112px;
}

.photo-preview,
.photo-placeholder {
    width: 112px;
    height: 112px;
    border-radius: 12px;
    object-fit: cover;
    box-sizing: border-box;
}

.photo-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 12px;
    background: #f1f6f2;
    color: #73847b;
    text-align: center;
    font-size: 12px;
}

.photo-preview[hidden] {
    display: none;
}

.photo-input {
    flex: 1;
}

.photo-input input[type="file"] {
    max-width: 100%;
    font-size: 12px;
}

.form-group small {
    color: #7b8981;
    font-size: 11px;
    line-height: 1.6;
}

.consent-group {
    justify-content: center;
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: #314e42;
    font-size: 13px;
    line-height: 1.6;
}

.checkbox-label input {
    margin-top: 3px;
    accent-color: #087f5b;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 0 4px;
}

.btn-save {
    border: 1px solid #087f5b;
    background: #087f5b;
    color: #fff;
}

.btn-save:hover {
    background: #066849;
}

.alert-error {
    margin-bottom: 20px;
    padding: 16px 20px;
    border: 1px solid #f2c9c5;
    border-radius: 9px;
    background: #fff1f0;
    color: #a32f2a;
    font-size: 13px;
}

.alert-error ul {
    margin-bottom: 0;
}

@media (max-width: 650px) {
    .edit-alumni-page {
        padding: 18px 12px;
    }

    .page-heading {
        align-items: flex-start;
    }

    .page-heading h1 {
        font-size: 22px;
    }

    .form-section {
        padding: 18px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .full-width {
        grid-column: auto;
    }

    .photo-upload {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('photo');
    const preview = document.getElementById('photoPreview');
    const placeholder = document.getElementById('photoPlaceholder');

    if (!input || !preview) return;

    input.addEventListener('change', function () {
        const file = this.files && this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Pilih file gambar yang valid.');
            this.value = '';
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.hidden = false;

        if (placeholder) {
            placeholder.style.display = 'none';
        }
    });
});
</script>
@endsection
