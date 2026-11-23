
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Password | HMI Cabang Purwokerto</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center;
            padding: 24px; background: #f3f5f1;
            font-family: Arial, sans-serif; color: #203b2d;
        }
        .card {
            width: 100%; max-width: 440px; padding: 32px;
            background: white; border-radius: 16px;
            box-shadow: 0 8px 30px #193b2b12;
        }
        h1 { font-size: 25px; margin-top: 0; }
        label { display: block; margin: 18px 0 7px; font-weight: 600; }
        input {
            width: 100%; padding: 12px;
            border: 1px solid #d5ddd7; border-radius: 8px;
        }
        button {
            width: 100%; padding: 13px; margin-top: 22px;
            background: #174d35; color: white; border: 0;
            border-radius: 8px; font-weight: 700; cursor: pointer;
        }
        .error { color: #b42318; margin-top: 7px; font-size: 14px; }
        a { color: #174d35; }
    </style>
</head>
<body>
<div class="card">
    <h1>Atur Ulang Password</h1>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label for="email">Email akun</label>
        <input id="email" name="email" type="email"
               value="{{ old('email', $email) }}"
               autocomplete="email" required>
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password">Password baru</label>
        <input id="password" name="password" type="password"
               autocomplete="new-password" required>
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password_confirmation">Konfirmasi password baru</label>
        <input id="password_confirmation" name="password_confirmation"
               type="password" autocomplete="new-password" required>

        <button type="submit">Simpan Password Baru</button>
    </form>

    <p style="margin-top:22px;font-size:14px">
        <a href="{{ route('admin.login') }}">Kembali ke halaman login</a>
    </p>
</div>
</body>
</html>
