@extends('admin.layout.app')

@section('title', 'Tambah Komisariat')

@section('content')
<div class="news-page">

    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Tambah Komisariat</h2>
            <p>
                Tambahkan komisariat baru di bawah HMI Cabang Purwokerto.
            </p>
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

    <form action="{{ route('admin.commissariates.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="commissariate-form">
        @csrf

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
                        value="{{ old('name') }}"
                        placeholder="Contoh: HMI Komisariat Universitas ..."
                        maxlength="150"
                        required>
                </div>

                <div class="news-form-group">
                    <label for="slug">Slug URL *</label>
                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        value="{{ old('slug') }}"
                        placeholder="hmi-komisariat-universitas"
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
                        value="{{ old('university') }}"
                        maxlength="180"
                        placeholder="Nama universitas atau perguruan tinggi">
                </div>

                <div class="news-form-group">
                    <label for="faculty">Fakultas</label>
                    <input
                        type="text"
                        id="faculty"
                        name="faculty"
                        value="{{ old('faculty') }}"
                        maxlength="180"
                        placeholder="Nama fakultas">
                </div>

                <div class="news-form-group">
                    <label for="established_at">Tanggal Berdiri</label>
                    <input
                        type="date"
                        id="established_at"
                        name="established_at"
                        value="{{ old('established_at') }}">
                </div>
            </div>
        </section>

        <section class="news-card">
            <div class="news-card-header">
                <h3>Profil Komisariat</h3>
            </div>
            {{-- INPUT FOTO KOMISARIAT --}}
            <div class="news-form-group">
                <label for="photo">Foto Komisariat</label>

                <input
                    type="file"
                    id="photo"
                    name="photo"
                    accept=".jpg,.jpeg,.png,.webp">

                <small>Format JPG, PNG, atau WebP. Maksimal 20 MB.</small>
            </div>
            <div class="news-form-grid">
                <div class="news-form-group">
                    <label for="description">Deskripsi Singkat</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Tuliskan gambaran umum komisariat...">{{ old('description') }}</textarea>
                </div>

                <div class="news-form-group">
                    <label for="history">Sejarah Komisariat</label>
                    <textarea
                        id="history"
                        name="history"
                        rows="4"
                        placeholder="Tuliskan sejarah berdirinya komisariat...">{{ old('history') }}</textarea>
                </div>

                <div class="news-form-group">
                    <label for="address">Alamat Sekretariat</label>
                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        placeholder="Alamat sekretariat komisariat...">{{ old('address') }}</textarea>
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
                        value="{{ old('email') }}"
                        maxlength="254"
                        placeholder="komisariat@example.com">
                </div>

                <div class="news-form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        maxlength="30"
                        placeholder="08xxxxxxxxxx">
                </div>

                <div class="news-form-group">
                    <label for="instagram_url">Instagram</label>
                    <input
                        type="url"
                        id="instagram_url"
                        name="instagram_url"
                        value="{{ old('instagram_url') }}"
                        maxlength="255"
                        placeholder="https://instagram.com/...">
                </div>

                <div class="news-form-group">
                    <label for="website_url">Website</label>
                    <input
                        type="url"
                        id="website_url"
                        name="website_url"
                        value="{{ old('website_url') }}"
                        maxlength="255"
                        placeholder="https://contoh.ac.id">
                </div>
            </div>
        </section>

        <div class="news-filter-actions">
            <button type="submit"
                class="admin-button admin-button-primary">
                Simpan Komisariat
            </button>

            <a href="{{ route('admin.commissariates.index') }}"
                class="admin-button admin-button-secondary">
                Batal
            </a>
        </div>
    </form>

</div>
@endsection
