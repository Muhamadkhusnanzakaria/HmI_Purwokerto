
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Admin | HMI Cabang Purwokerto</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid;
            place-items: center; padding: 24px;
            background: #f3f5f1;
            font-family: Arial, sans-serif; color: #203b2d;
        }
        .card {
            width: 100%; max-width: 440px; background: white;
            padding: 32px; border-radius: 16px;
            box-shadow: 0 8px 30px #193b2b12;
        }
        h1 { font-size: 25px; margin: 0 0 8px; }
        .desc { color: #66736b; line-height: 1.6; margin-bottom: 24px; }
        label { display: block; margin: 16px 0 7px; font-weight: 600; }
        input {
            width: 100%; padding: 12px; border: 1px solid #d5ddd7;
            border-radius: 8px; font-size: 15px;
        }
        button {
            width: 100%; padding: 13px; margin-top: 22px;
            border: 0; border-radius: 8px; background: #174d35;
            color: white; font-size: 15px; font-weight: 700; cursor: pointer;
        }
        .error { color: #b42318; font-size: 14px; margin-top: 6px; }
        .notice {
            padding: 12px; border-radius: 8px; background: #f0f5ee;
            color: #31583d; line-height: 1.5; font-size: 14px;
        }
        .footer { text-align: center; margin-top: 22px; font-size: 14px; }
        a { color: #174d35; }
    </style>
</head>
<body>
<div class="card">
    <h1>Buat Akun Admin</h1>
    <p class="desc">HMI Cabang Purwokerto Digital Hub</p>

    <div class="notice">
        Pendaftaran akan diverifikasi administrator.
        Akun belum dapat digunakan untuk mengakses dashboard sebelum
        diaktifkan dan diberikan hak akses.
    </div>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <label for="name">Nama lengkap</label>
        <input id="name" name="name" type="text"
               value="{{ old('name') }}" autocomplete="name"
               required maxlength="255">
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="email">Email</label>
        <input id="email" name="email" type="email"
               value="{{ old('email') }}" autocomplete="email"
               required maxlength="255">
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password">Password</label>
        <input id="password" name="password" type="password"
               autocomplete="new-password" required>
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password_confirmation">Konfirmasi password</label>
        <input id="password_confirmation" name="password_confirmation"
               type="password" autocomplete="new-password" required>

        <button type="submit">Ajukan Pendaftaran</button>
    </form>

    <div class="footer">
        Sudah punya akun?
        <a href="{{ route('admin.login') }}">Masuk</a>
    </div>
</div>
</body>
</html>
