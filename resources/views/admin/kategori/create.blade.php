@extends('admin.layout.app')

@section('content')
<div class="admin-content">

    <div class="admin-page-header">
        <div>
            <h1>Tambah Kategori Berita</h1>
            <p>Buat kategori baru untuk mengelompokkan berita.</p>
        </div>

        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="admin-card">
        <form
            action="{{ route('admin.kategori.store') }}"
            method="POST"
            class="category-form">
            @csrf

            <div class="category-form-group">
                <label for="name">Nama Kategori <span>*</span></label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    class="form-control"
                    placeholder="Contoh: Berita Organisasi"
                    maxlength="120"
                    required>

                <small>Nama kategori akan ditampilkan pada halaman berita.</small>
            </div>

            <div class="category-form-group">
                <label for="organization_id">Organisasi</label>

                <select
                    name="organization_id"
                    id="organization_id"
                    class="form-control">
                    <option value="">Kategori Bersama</option>

                    @foreach ($organizations as $organization)
                    <option
                        value="{{ $organization->id }}"
                        @selected(old('organization_id')==$organization->id)
                        >
                        {{ $organization->name }}
                    </option>
                    @endforeach
                </select>

                <small>
                    Pilih kategori bersama jika kategori dapat digunakan lintas organisasi.
                </small>
            </div>

            <div class="category-form-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Kategori
                </button>

                <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
