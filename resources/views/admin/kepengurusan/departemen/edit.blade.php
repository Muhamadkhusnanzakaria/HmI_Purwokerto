@extends('admin.layout.app')

@section('content')
<div class="admin-page department-page department-create-page department-edit-page">

    {{-- Header halaman --}}
    <div class="department-page-header">
        <div class="department-header-content">
            <div class="department-breadcrumb">
                <a href="{{ route('admin.kepengurusan.departemen.index') }}">
                    Manajemen Departemen
                </a>
                <span>/</span>
                <span>Edit Departemen</span>
            </div>

            <h1>Edit Departemen</h1>

            <p>
                Perbarui informasi departemen dalam struktur kepengurusan
                HMI Cabang Purwokerto.
            </p>
        </div>

        <a href="{{ route('admin.kepengurusan.departemen.index') }}"
           class="department-button department-button-secondary">
            <span aria-hidden="true">&larr;</span>
            Kembali
        </a>
    </div>

    {{-- Informasi halaman --}}
    <div class="department-form-intro">
        <div class="department-form-intro-icon" aria-hidden="true">
            &#9998;
        </div>

        <div>
            <h2>Perbarui Informasi Departemen</h2>
            <p>
                Ubah informasi yang diperlukan, kemudian simpan perubahan
                untuk memperbarui data departemen.
            </p>
        </div>
    </div>

    {{-- Notifikasi validasi --}}
    @if ($errors->any())
        <div class="department-alert department-alert-danger" role="alert">
            <strong>Periksa kembali data yang kamu masukkan.</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form edit --}}
    <div class="department-form-card">

        <form action="{{ route('admin.kepengurusan.departemen.update', $departemen) }}"
              method="POST"
              class="department-form">

            @csrf
            @method('PUT')

            {{-- Periode kepengurusan --}}
            <div class="department-form-group">
                <label for="leadership_period_id">
                    Periode Kepengurusan
                    <span class="department-required">*</span>
                </label>

                <select name="leadership_period_id"
                        id="leadership_period_id"
                        class="department-form-control @error('leadership_period_id') is-invalid @enderror"
                        required>

                    @foreach ($periods as $period)
                        <option value="{{ $period->id }}"
                            @selected(old('leadership_period_id', $departemen->leadership_period_id) == $period->id)>
                            {{ $period->name }}

                            @if ($period->status === 'active')
                                — Aktif
                            @elseif ($period->status === 'draft')
                                — Draft
                            @elseif ($period->status === 'archived')
                                — Diarsipkan
                            @endif
                        </option>
                    @endforeach

                </select>

                @error('leadership_period_id')
                    <small class="department-field-error">
                        {{ $message }}
                    </small>
                @enderror

                <small class="department-field-help">
                    Periode yang dipilih menentukan kepengurusan tempat
                    departemen ini terdaftar.
                </small>
            </div>

            {{-- Nama departemen --}}
            <div class="department-form-group">
                <label for="name">
                    Nama Departemen
                    <span class="department-required">*</span>
                </label>

                <input type="text"
                       name="name"
                       id="name"
                       class="department-form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $departemen->name) }}"
                       maxlength="150"
                       placeholder="Contoh: Departemen Kaderisasi"
                       required>

                @error('name')
                    <small class="department-field-error">
                        {{ $message }}
                    </small>
                @enderror

                <small class="department-field-help">
                    Gunakan nama resmi departemen sesuai struktur organisasi.
                </small>
            </div>

            {{-- Deskripsi --}}
            <div class="department-form-group">
                <label for="description">
                    Deskripsi Departemen
                    <span class="department-optional">(Opsional)</span>
                </label>

                <textarea name="description"
                          id="description"
                          class="department-form-control department-textarea @error('description') is-invalid @enderror"
                          rows="5"
                          placeholder="Jelaskan fokus dan tugas departemen ini...">{{ old('description', $departemen->description) }}</textarea>

                @error('description')
                    <small class="department-field-error">
                        {{ $message }}
                    </small>
                @enderror

                <small class="department-field-help">
                    Deskripsi dapat digunakan sebagai informasi tambahan
                    pada halaman struktur organisasi.
                </small>
            </div>

            {{-- Urutan tampilan --}}
            <div class="department-form-group">
                <label for="sort_order">
                    Urutan Tampilan
                    <span class="department-required">*</span>
                </label>

                <input type="number"
                       name="sort_order"
                       id="sort_order"
                       class="department-form-control department-order-input @error('sort_order') is-invalid @enderror"
                       min="0"
                       value="{{ old('sort_order', $departemen->sort_order ?? 0) }}"
                       required>

                @error('sort_order')
                    <small class="department-field-error">
                        {{ $message }}
                    </small>
                @enderror

                <small class="department-field-help">
                    Angka yang lebih kecil ditampilkan lebih dahulu.
                </small>
            </div>

            {{-- Catatan --}}
            <div class="department-form-note">
                <span class="department-note-icon" aria-hidden="true">
                    i
                </span>

                <p>
                    Pastikan perubahan nama, periode, dan urutan tampilan
                    sudah benar sebelum menyimpan. Perubahan akan diterapkan
                    pada data departemen yang sedang diedit.
                </p>
            </div>

            {{-- Tombol aksi --}}
            <div class="department-form-actions">

                <a href="{{ route('admin.kepengurusan.departemen.index') }}"
                   class="department-button department-button-secondary">
                    Batal
                </a>

                <button type="submit"
                        class="department-button department-button-primary">
                    Simpan Perubahan
                    <span aria-hidden="true">&rarr;</span>
                </button>

            </div>

        </form>

    </div>

</div>
@endsection
