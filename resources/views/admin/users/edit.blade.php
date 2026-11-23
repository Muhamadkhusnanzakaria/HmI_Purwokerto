
@extends('admin.layout.app')

@section('title', 'Edit Akun Admin')

@section('content')
<div class="container">
    <h1>Edit Akun Admin</h1>

    @if ($errors->any())
        <div style="padding:12px; margin-bottom:16px; background:#fee2e2; color:#991b1b;">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div style="margin-bottom:16px;">
            <label for="name">Nama lengkap</label><br>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                maxlength="150"
                required
                style="width:100%; max-width:500px; padding:10px;"
            >
        </div>

        <div style="margin-bottom:16px;">
            <label for="email">Alamat email</label><br>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                maxlength="254"
                required
                style="width:100%; max-width:500px; padding:10px;"
            >
        </div>

        <hr style="margin:24px 0;">

        <h3>Ubah Password</h3>
        <p>Kosongkan kedua kolom password jika tidak ingin mengubahnya.</p>

        <div style="margin-bottom:16px;">
            <label for="password">Password baru</label><br>
            <input
                id="password"
                type="password"
                name="password"
                minlength="12"
                autocomplete="new-password"
                style="width:100%; max-width:500px; padding:10px;"
            >
        </div>

        <div style="margin-bottom:20px;">
            <label for="password_confirmation">Konfirmasi password baru</label><br>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                minlength="12"
                autocomplete="new-password"
                style="width:100%; max-width:500px; padding:10px;"
            >
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('admin.users.index') }}"
           style="margin-left:12px;">
            Batal
        </a>
    </form>
</div>
@endsection
