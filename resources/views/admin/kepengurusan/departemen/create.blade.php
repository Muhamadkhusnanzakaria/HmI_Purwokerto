@extends('admin.layout.app')

@section('content')
<div class="admin-page department-page department-create-page">

    {{-- Header halaman --}}
    <div class="department-page-header">
        <div class="department-header-content">
            <div class="department-breadcrumb">
                <a href="{{ route('admin.kepengurusan.departemen.index') }}">
                    Manajemen Departemen
                </a>
                <span>/</span>
                <span>Tambah Departemen</span>
            </div>

            <h1>Tambah Departemen</h1>

            <p>
                Tambahkan departemen baru ke dalam periode kepengurusan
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
            +
        </div>

        <div>
            <h2>Informasi Departemen</h2>
            <p>
                Lengkapi informasi di bawah ini untuk menambahkan
                departemen ke dalam struktur kepengurusan.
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

    {{-- Form departemen --}}
    <div class="department-form-card">

        @if ($periods->isEmpty())

            <div class="department-empty-period">
                <div class="department-empty-icon" aria-hidden="true">
                    !
                </div>

                <h3>Belum Ada Periode Kepengurusan</h3>

                <p>
                    Kamu perlu membuat periode kepengurusan terlebih dahulu
                    sebelum menambahkan departemen.
                </p>

                <a href="{{ route('admin.kepengurusan.periode.create') }}"
                   class="department-button department-button-primary">
                    Buat Periode Kepengurusan
                </a>
            </div>

        @else

            <form action="{{ route('admin.kepengurusan.departemen.store') }}"
                  method="POST"
                  class="department-form">

                @csrf

                {{-- Periode --}}
                <div class="department-form-group">
                    <label for="leadership_period_id">
                        Periode Kepengurusan
                        <span class="department-required">*</span>
                    </label>

                    <select name="leadership_period_id"
                            id="leadership_period_id"
                            class="department-form-control @error('leadership_period_id') is-invalid @enderror"
                            required>

                        <option value="">Pilih periode kepengurusan</option>

                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}"
                                @selected(old('leadership_period_id') == $period->id)>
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
                        Pilih periode yang akan menaungi departemen ini.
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
                           value="{{ old('name') }}"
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
                              placeholder="Jelaskan secara singkat fokus dan tugas departemen ini...">{{ old('description') }}</textarea>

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

                {{-- Urutan --}}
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
                           value="{{ old('sort_order', 0) }}"
                           required>

                    @error('sort_order')
                        <small class="department-field-error">
                            {{ $message }}
                        </small>
                    @enderror

                    <small class="department-field-help">
                        Angka yang lebih kecil ditampilkan lebih dahulu.
                        Jika belum diperlukan, gunakan angka 0.
                    </small>
                </div>

                {{-- Catatan --}}
                <div class="department-form-note">
                    <span class="department-note-icon" aria-hidden="true">
                        i
                    </span>

                    <p>
                        Departemen yang dibuat akan menjadi bagian dari
                        periode kepengurusan yang dipilih. Pastikan periode
                        dan nama departemen sudah benar sebelum menyimpan.
                    </p>
                </div>

                {{-- Tombol --}}
                <div class="department-form-actions">
                    <a href="{{ route('admin.kepengurusan.departemen.index') }}"
                       class="department-button department-button-secondary">
                        Batal
                    </a>

                    <button type="submit"
                            class="department-button department-button-primary">
                        Simpan Departemen
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>

            </form>

        @endif

    </div>

</div>
@endsection
