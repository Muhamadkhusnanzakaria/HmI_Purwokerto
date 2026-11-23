@extends('admin.layout.app')

@section('title', 'Edit Komisariat')

@section('content')
<div class="news-page">

    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Edit Komisariat</h2>
            <p>Perbarui informasi dan profil komisariat.</p>
        </div>

        <a href="{{ route('admin.commissariates.index') }}"
            class="admin-button admin-button-secondary">
            ← Kembali
        </a>
    </div>

    @if ($errors->any())
    <div class="news-alert">
        <div>
            <strong>Periksa kembali data berikut:</strong>
            @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
        </div>
    </div>
    @endif

    <form
        action="{{ route('admin.commissariates.update', $commissariate->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="commissariate-form">
        @csrf
        @method('PUT')

        <section class="news-card">
            <div class="news-card-header">
                <h3>Informasi Organisasi</h3>
            </div>

            <div class="news-form-grid">
                <div class="news-form-group">
                    <label for="name">Nama Komisariat *</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $organization->name ?? $commissariate->organization_name ?? '') }}"
                        maxlength="150"
                        required>
                </div>

                <div class="news-form-group">
                    <label for="slug">Slug URL *</label>
                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        value="{{ old('slug', $organization->slug ?? $commissariate->organization_slug ?? '') }}"
                        maxlength="180"
                        pattern="[a-z0-9]+(-[a-z0-9]+)*"
                        required>
                    <small>Gunakan huruf kecil, angka, dan tanda hubung (-).</small>
                </div>

                <div class="news-form-group">
                    <label for="university">Perguruan Tinggi</label>
                    <input
                        type="text"
                        id="university"
                        name="university"
                        value="{{ old('university', $commissariate->university) }}"
                        maxlength="180">
                </div>

                <div class="news-form-group">
                    <label for="faculty">Fakultas</label>
                    <input
                        type="text"
                        id="faculty"
                        name="faculty"
                        value="{{ old('faculty', $commissariate->faculty) }}"
                        maxlength="180">
                </div>

                <div class="news-form-group">
                    <label for="established_at">Tanggal Berdiri</label>
                    <input
                        type="date"
                        id="established_at"
                        name="established_at"
                        value="{{ old('established_at', $commissariate->established_at) }}">
                </div>
            </div>
        </section>

        <section class="news-card">
            <div class="news-card-header">
                <h3>Profil Komisariat</h3>
            </div>


            <div class="news-form-group">
                <label for="photo">Foto Komisariat</label>

                @if (!empty($commissariate->photo))
                <div>
                    <p>Foto saat ini:</p>
                    <img
                        src="{{ asset('storage/' . $commissariate->photo) }}"
                        alt="Foto komisariat"
                        style="max-width: 240px; display: block; margin-bottom: 12px;">
                </div>
                @endif

                <input
                    type="file"
                    id="photo"
                    name="photo"
                    accept=".jpg,.jpeg,.png,.webp">

                <small>Format JPG, PNG, atau WebP. Maksimal 2 MB.</small>
            </div>


            <div class="news-form-grid">
                <div class="news-form-group">
                    <label for="description">Deskripsi Singkat</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4">{{ old('description', $commissariate->description) }}</textarea>
                </div>

                <div class="news-form-group">
                    <label for="history">Sejarah Komisariat</label>
                    <textarea
                        id="history"
                        name="history"
                        rows="4">{{ old('history', $commissariate->history) }}</textarea>
                </div>

                <div class="news-form-group">
                    <label for="address">Alamat Sekretariat</label>
                    <textarea
                        id="address"
                        name="address"
                        rows="3">{{ old('address', $commissariate->address) }}</textarea>
                </div>
            </div>
        </section>

        <section class="news-card">
            <div class="news-card-header">
                <h3>Informasi Kontak</h3>
            </div>

            <div class="news-form-grid">
                <div class="news-form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $commissariate->email) }}"
                        maxlength="254">
                </div>

                <div class="news-form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $commissariate->phone) }}"
                        maxlength="30">
                </div>

                <div class="news-form-group">
                    <label for="instagram_url">Instagram</label>
                    <input
                        type="url"
                        id="instagram_url"
                        name="instagram_url"
                        value="{{ old('instagram_url', $commissariate->instagram_url) }}"
                        maxlength="255"
                        placeholder="https://instagram.com/...">
                </div>

                <div class="news-form-group">
                    <label for="website_url">Website</label>
                    <input
                        type="url"
                        id="website_url"
                        name="website_url"
                        value="{{ old('website_url', $commissariate->website_url) }}"
                        maxlength="255"
                        placeholder="https://contoh.ac.id">
                </div>
            </div>
        </section>

        <div class="news-filter-actions">
            <button type="submit"
                class="admin-button admin-button-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.commissariates.index') }}"
                class="admin-button admin-button-secondary">
                Batal
            </a>
        </div>
    </form>

</div>
@endsection
