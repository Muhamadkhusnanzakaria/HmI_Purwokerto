
@extends('admin.layout.app')

@section('title', 'Tambah Admin')

@section('content')
<div class="container">
    <h1>Tambah Admin</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div>
            <label for="name">Nama lengkap</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                maxlength="150"
                required
            >
        </div>

        <div>
            <label for="email">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                maxlength="254"
                required
            >
        </div>

        <div>
            <label for="password">Password awal</label>
            <input
                id="password"
                name="password"
                type="password"
                minlength="12"
                autocomplete="new-password"
                required
            >
            <small>Minimal 12 karakter.</small>
        </div>

        <div>
            <label for="password_confirmation">
                Konfirmasi password
            </label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                minlength="12"
                autocomplete="new-password"
                required
            >
        </div>

        <div>
            <label for="role_code">Role</label>
            <select id="role_code" name="role_code" required>
                <option value="">Pilih role</option>

                @foreach ($roles as $role)
                    <option
                        value="{{ $role->code }}"
                        @selected(old('role_code') === $role->code)
                    >
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <p>
            Admin HMI akan ditugaskan ke HMI Cabang Purwokerto.
            Penugasan Admin KAHMI dan Admin Komisariat akan
            diaktifkan setelah organisasi terkait siap.
        </p>

        <button type="submit">Simpan Admin</button>
        <a href="{{ route('admin.users.index') }}">Batal</a>
    </form>
</div>
@endsection
