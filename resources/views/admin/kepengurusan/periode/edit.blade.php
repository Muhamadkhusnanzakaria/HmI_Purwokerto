@extends('admin.layout.app')

@section('title', 'Edit Periode Kepengurusan')

@section('content')
<div class="news-page">

    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Edit Periode Kepengurusan</h2>
            <p>Perbarui informasi periode kepengurusan organisasi.</p>
        </div>

        <a href="{{ route('admin.kepengurusan.periode.index') }}"
           class="admin-button admin-button-secondary">
            ← Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="news-alert news-alert-error">
            <span>!</span>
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

    <section class="news-card">

        <div class="news-card-header">
            <h3>Informasi Periode</h3>
        </div>

        <form
            action="{{ route('admin.kepengurusan.periode.update', $periode) }}"
            method="POST"
            class="period-form"
        >
            @csrf
            @method('PUT')

            <div class="period-form-grid">

                <div class="news-form-group period-form-full">
                    <label for="organization_id">
                        Organisasi <span>*</span>
                    </label>

                    <select
                        name="organization_id"
                        id="organization_id"
                        required
                    >
                        <option value="">-- Pilih Organisasi --</option>

                        @foreach ($organizations as $organization)
                            <option
                                value="{{ $organization->id }}"
                                {{ old('organization_id', $periode->organization_id) == $organization->id ? 'selected' : '' }}
                            >
                                {{ $organization->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="news-form-group period-form-full">
                    <label for="name">
                        Nama Periode <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $periode->name) }}"
                        placeholder="Contoh: Periode 2026–2028"
                        maxlength="120"
                        required
                    >
                </div>

                <div class="news-form-group">
                    <label for="start_date">Tanggal Mulai</label>

                    <input
                        type="date"
                        name="start_date"
                        id="start_date"
                        value="{{ old('start_date', $periode->start_date?->format('Y-m-d')) }}"
                    >
                </div>

                <div class="news-form-group">
                    <label for="end_date">Tanggal Berakhir</label>

                    <input
                        type="date"
                        name="end_date"
                        id="end_date"
                        value="{{ old('end_date', $periode->end_date?->format('Y-m-d')) }}"
                    >
                </div>

                <div class="news-form-group period-form-full">
                    <label for="status">
                        Status Periode <span>*</span>
                    </label>

                    <select name="status" id="status" required>
                        <option
                            value="draft"
                            {{ old('status', $periode->status) === 'draft' ? 'selected' : '' }}
                        >
                            Draf
                        </option>

                        <option
                            value="active"
                            {{ old('status', $periode->status) === 'active' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="archived"
                            {{ old('status', $periode->status) === 'archived' ? 'selected' : '' }}
                        >
                            Arsip
                        </option>
                    </select>

                    <small>
                        Periode aktif digunakan sebagai periode kepengurusan yang sedang berjalan.
                    </small>
                </div>

            </div>

            <div class="period-form-actions">

                <a
                    href="{{ route('admin.kepengurusan.periode.index') }}"
                    class="admin-button admin-button-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="admin-button admin-button-primary"
                >
                    Simpan Perubahan
                </button>

            </div>
        </form>

    </section>
</div>
@endsection
