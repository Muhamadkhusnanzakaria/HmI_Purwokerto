@extends('admin.layout.app')

@section('content')
<div class="admin-content">

    <div class="admin-page-header">
        <div>
            <h1>Edit Kategori Berita</h1>
            <p>Perbarui nama atau organisasi pemilik kategori.</p>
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
            @method('PUT')

            <div class="category-form-group">
                <label for="name">Nama Kategori <span>*</span></label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $kategori->name) }}"
                    class="form-control"
                    maxlength="120"
                    required>

                <small>Masukkan nama kategori yang ingin digunakan.</small>
            </div>

            <div class="category-form-group">
                <label for="organization_id">Organisasi</label>

                <select
                    name="organization_id"
                    id="organization_id"
                    class="form-control">
                    <option
                        value=""
                        @selected(old('organization_id', $kategori->organization_id) === null)
                        >
                        Kategori Bersama
                    </option>

                    @foreach ($organizations as $organization)
                    <option
                        value="{{ $organization->id }}"
                        @selected(
                        (string) old( 'organization_id' ,
                        $kategori->organization_id
                        ) === (string) $organization->id
                        )
                        >
                        {{ $organization->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="category-form-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('admin.kategori.index') }}"
                    class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
