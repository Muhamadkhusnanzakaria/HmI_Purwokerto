
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | HMI Cabang Purwokerto</title>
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
        p { color: #66736b; line-height: 1.6; }
        label { display: block; margin: 20px 0 7px; font-weight: 600; }
        input {
            width: 100%; padding: 12px;
            border: 1px solid #d5ddd7; border-radius: 8px;
        }
        button {
            width: 100%; padding: 13px; margin-top: 20px;
            background: #174d35; color: white; border: 0;
            border-radius: 8px; font-weight: 700; cursor: pointer;
        }
        .error { color: #b42318; margin-top: 7px; font-size: 14px; }
        .success {
            padding: 12px; border-radius: 8px;
            background: #edf7ed; color: #256029; line-height: 1.5;
        }
        .footer { margin-top: 22px; font-size: 14px; }
        a { color: #174d35; }
    </style>
</head>
<body>
<div class="card">
    <h1>Lupa Password?</h1>
    <p>Masukkan email akunmu. Jika akun tersebut terdaftar,
       Laravel akan memproses tautan untuk mengatur ulang password.</p>

    @if (session('status'))
        <div class="success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <label for="email">Email akun</label>
        <input id="email" name="email" type="email"
               value="{{ old('email') }}" autocomplete="email" required>

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Kirim Tautan Reset</button>
    </form>

    <div class="footer">
        <a href="{{ route('admin.login') }}">Kembali ke halaman login</a>
    </div>
</div>
</body>
</html>
