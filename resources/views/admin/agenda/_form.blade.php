
@php
    $commissariatAdmin = request()->routeIs('admin.commissariate.*');
@endphp

<style>
    .agenda-form {
        --form-green: #174b39;
        --form-dark: #103729;
        --form-gold: #c6a45b;
        color: #26382e;
    }

    .agenda-form .form-heading {
        margin-bottom: 26px;
    }

    .agenda-form .form-eyebrow {
        color: var(--form-green);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.4px;
        display: block;
        margin-bottom: 8px;
    }

    .agenda-form .form-title {
        color: var(--form-dark);
        font-size: 29px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .agenda-form .form-subtitle {
        color: #718096;
        font-size: 14px;
        margin: 0;
    }

    .agenda-form .form-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--form-green);
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 24px;
    }

    .agenda-form .form-back:hover {
        color: var(--form-dark);
    }

    .agenda-form .form-panel {
        background: #fff;
        border: 1px solid #e3eae5;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(20, 55, 38, .045);
    }

    .agenda-form .form-panel-header {
        padding: 21px 25px;
        border-bottom: 1px solid #edf1ed;
        background: #fff;
    }

    .agenda-form .form-panel-header h2 {
        color: var(--form-dark);
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .agenda-form .form-panel-header p {
        color: #718096;
        font-size: 12px;
        margin: 0;
    }

    .agenda-form .form-panel-body {
        padding: 25px;
    }

    .agenda-form .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .agenda-form .form-field {
        min-width: 0;
    }

    .agenda-form .form-field-full {
        grid-column: 1 / -1;
    }

    .agenda-form .form-label {
        display: block;
        color: #344a3d;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .agenda-form .form-required {
        color: #c24135;
    }

    .agenda-form .form-control {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 11px 13px;
        color: #26382e;
        background: #fff;
        border: 1px solid #dce5df;
        border-radius: 9px;
        font-family: inherit;
        font-size: 13px;
        line-height: 1.5;
        transition: border-color .2s, box-shadow .2s;
    }

    .agenda-form textarea.form-control {
        min-height: 145px;
        resize: vertical;
    }

    .agenda-form .form-control:focus {
        outline: none;
        border-color: var(--form-green);
        box-shadow: 0 0 0 3px rgba(23, 75, 57, .09);
    }

    .agenda-form .form-help {
        display: block;
        color: #7b8b80;
        font-size: 11px;
        line-height: 1.6;
        margin-top: 7px;
    }

    .agenda-form .form-error {
        color: #b42318;
        font-size: 12px;
        margin-top: 6px;
    }

    .agenda-form .form-divider {
        grid-column: 1 / -1;
        height: 1px;
        background: #edf1ed;
        margin: 1px 0;
    }

    .agenda-form .form-section-title {
        grid-column: 1 / -1;
        color: var(--form-dark);
        font-size: 14px;
        font-weight: 800;
        margin-bottom: -12px;
    }

    .agenda-form .form-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding: 20px 25px;
        background: #f8faf8;
        border-top: 1px solid #edf1ed;
    }

    .agenda-form .form-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 17px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .agenda-form .form-btn-primary {
        background: var(--form-green);
        color: #fff;
    }

    .agenda-form .form-btn-primary:hover {
        background: var(--form-dark);
        color: #fff;
    }

    .agenda-form .form-btn-secondary {
        background: #fff;
        color: #52645b;
        border-color: #dce5df;
    }

    .agenda-form .form-btn-secondary:hover {
        background: #f1f5f2;
        color: #26382e;
    }

    .agenda-form .form-current-image {
        max-width: 220px;
        max-height: 150px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e3eae5;
        margin-top: 12px;
    }

    @media (max-width: 650px) {
        .agenda-form .form-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .agenda-form .form-field-full,
        .agenda-form .form-divider,
        .agenda-form .form-section-title {
            grid-column: auto;
        }

        .agenda-form .form-panel-body {
            padding: 18px;
        }

        .agenda-form .form-panel-header,
        .agenda-form .form-actions {
            padding: 18px;
        }

        .agenda-form .form-title {
            font-size: 25px;
        }
    }
</style>

<div class="agenda-form">
    <a href="{{ route($routePrefix . 'index') }}" class="form-back">
        <span aria-hidden="true">←</span>
        Kembali ke Daftar Agenda
    </a>

    <div class="form-heading">
        <span class="form-eyebrow">MANAJEMEN KONTEN</span>
        <h1 class="form-title">
            {{ isset($event) ? 'Edit Agenda' : 'Tambah Agenda' }}
        </h1>
        <p class="form-subtitle">
            {{ isset($event)
                ? 'Perbarui informasi dan jadwal kegiatan organisasi.'
                : 'Masukkan informasi kegiatan yang akan diselenggarakan.' }}
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum dapat disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-panel">
        <div class="form-panel-header">
            <h2>Informasi Kegiatan</h2>
            <p>Lengkapi informasi bertanda <span class="form-required">*</span> yang wajib diisi.</p>
        </div>

        <form method="POST"
              action="{{ $formAction }}"
              enctype="multipart/form-data">
            @csrf

            @if(isset($event))
                @method('PUT')
            @endif

            <div class="form-panel-body">
                <div class="form-grid">

                    @unless($commissariatAdmin)
                        <div class="form-field form-field-full">
                            <label for="organization_id" class="form-label">
                                Organisasi <span class="form-required">*</span>
                            </label>

                            <select
                                id="organization_id"
                                name="organization_id"
                                class="form-control"
                                required>
                                <option value="">Pilih organisasi</option>

                                @foreach($organizations as $organization)
                                    <option
                                        value="{{ $organization->id }}"
                                        @selected((string) old('organization_id', $event->organization_id ?? '') === (string) $organization->id)>
                                        {{ $organization->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('organization_id')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    @endunless

                    <div class="form-field form-field-full">
                        <label for="title" class="form-label">
                            Judul Agenda <span class="form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            class="form-control"
                            value="{{ old('title', $event->title ?? '') }}"
                            placeholder="Contoh: Pelantikan Pengurus Komisariat"
                            maxlength="255"
                            required>

                        @error('title')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field form-field-full">
                        <label for="description" class="form-label">
                            Deskripsi Kegiatan
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            class="form-control"
                            rows="5"
                            placeholder="Jelaskan tujuan, rangkaian, dan informasi kegiatan...">{{ old('description', $event->description ?? '') }}</textarea>

                        @error('description')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-divider"></div>
                    <h3 class="form-section-title">Jadwal dan Lokasi</h3>

                    <div class="form-field">
                        <label for="starts_at" class="form-label">
                            Tanggal dan Waktu Mulai
                            <span class="form-required">*</span>
                        </label>

                        <input
                            type="datetime-local"
                            id="starts_at"
                            name="starts_at"
                            class="form-control"
                            value="{{ old('starts_at', isset($event) && $event->starts_at ? $event->starts_at->format('Y-m-d\TH:i') : '') }}"
                            required>

                        @error('starts_at')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label for="ends_at" class="form-label">
                            Tanggal dan Waktu Selesai
                        </label>

                        <input
                            type="datetime-local"
                            id="ends_at"
                            name="ends_at"
                            class="form-control"
                            value="{{ old('ends_at', isset($event) && $event->ends_at ? $event->ends_at->format('Y-m-d\TH:i') : '') }}">

                        @error('ends_at')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field form-field-full">
                        <label for="location" class="form-label">Lokasi Kegiatan</label>

                        <input
                            type="text"
                            id="location"
                            name="location"
                            class="form-control"
                            value="{{ old('location', $event->location ?? '') }}"
                            placeholder="Contoh: Aula Universitas ...">

                        @error('location')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-divider"></div>
                    <h3 class="form-section-title">Informasi Tambahan</h3>

                    <div class="form-field form-field-full">
                        <label for="registration_url" class="form-label">
                            Tautan Informasi atau Pendaftaran
                        </label>

                        <input
                            type="url"
                            id="registration_url"
                            name="registration_url"
                            class="form-control"
                            value="{{ old('registration_url', $event->registration_url ?? '') }}"
                            placeholder="https://...">

                        <span class="form-help">
                            Masukkan tautan formulir pendaftaran atau informasi kegiatan jika tersedia.
                        </span>

                        @error('registration_url')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field form-field-full">
                        <label for="featured_image" class="form-label">
                            Gambar Agenda
                        </label>

                        <input
                            type="file"
                            id="featured_image"
                            name="featured_image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                        <span class="form-help">
                            Format JPG, PNG, atau WebP. Maksimal 10 MB.
                        </span>

                        @if(isset($event) && $event->featuredImage)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk($event->featuredImage->disk)->url($event->featuredImage->path) }}"
                                alt="{{ $event->featuredImage->alt_text ?? $event->title }}"
                                class="form-current-image">

                            <span class="form-help">
                                Gambar saat ini. Unggah gambar baru jika ingin menggantinya.
                            </span>
                        @endif

                        @error('featured_image')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field form-field-full">
                        <label for="status" class="form-label">
                            Status Publikasi <span class="form-required">*</span>
                        </label>

                        <select id="status" name="status" class="form-control" required>
                            <option
                                value="draft"
                                @selected(old('status', $event->status ?? 'draft') === 'draft')>
                                Draft — belum tampil di publik
                            </option>

                            <option
                                value="published"
                                @selected(old('status', $event->status ?? 'draft') === 'published')>
                                Publikasikan sekarang
                            </option>
                        </select>

                        <span class="form-help">
                            Agenda yang dipublikasikan dapat ditampilkan pada halaman agenda publik.
                        </span>

                        @error('status')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="form-btn form-btn-primary">
                    {{ isset($event) ? 'Simpan Perubahan' : 'Simpan Agenda' }}
                </button>

                <a href="{{ route($routePrefix . 'index') }}"
                   class="form-btn form-btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
</div>
