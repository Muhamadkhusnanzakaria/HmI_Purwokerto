
@extends('admin.layout.app')

@section('title', 'Tugaskan Admin Komisariat')

@section('content')
<div class="news-page">

    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Tugaskan Admin Komisariat</h2>
            <p>Pilih komisariat dan pengguna yang akan menjadi admin.</p>
        </div>

        <a href="{{ route('admin.commissariate-assignments.index') }}"
           class="admin-button admin-button-secondary">
            ← Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="news-alert">
            <div>
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <form
        action="{{ route('admin.commissariate-assignments.store') }}"
        method="POST"
        class="commissariate-form">
        @csrf

        <section class="news-card">
            <div class="news-card-header">
                <h3>Informasi Penugasan</h3>
            </div>

            <div class="news-form-grid">
                <div class="news-form-group">
                    <label for="commissariate_id">Komisariat *</label>
                    <select id="commissariate_id" name="commissariate_id" required>
                        <option value="">Pilih Komisariat</option>
                        @foreach ($commissariates as $commissariate)
                            <option
                                value="{{ $commissariate->id }}"
                                @selected(old('commissariate_id') == $commissariate->id)>
                                {{ $commissariate->name }}
                            </option>
                        @endforeach
                    </select>

                    @if ($commissariates->isEmpty())
                        <small>Semua komisariat aktif sudah memiliki admin, atau belum ada data komisariat.</small>
                    @endif
                </div>

                <div class="news-form-group">
                    <label for="user_id">Pengguna Admin *</label>
                    <select id="user_id" name="user_id" required>
                        <option value="">Pilih Pengguna</option>
                        @foreach ($users as $user)
                            <option
                                value="{{ $user->id }}"
                                @selected(old('user_id') == $user->id)>
                                {{ $user->name }} — {{ $user->email }}
                            </option>
                        @endforeach
                    </select>

                    @if ($users->isEmpty())
                        <small>Tidak ada pengguna aktif yang tersedia untuk ditugaskan.</small>
                    @endif
                </div>
            </div>
        </section>

        <div class="news-filter-actions">
            <button
                type="submit"
                class="admin-button admin-button-primary"
                @disabled($commissariates->isEmpty() || $users->isEmpty())>
                Simpan Penugasan
            </button>

            <a href="{{ route('admin.commissariate-assignments.index') }}"
               class="admin-button admin-button-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
