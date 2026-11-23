<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login Admin | HMI Cabang Purwokerto</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #092f26, #145b43);
            color: #18372d;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
            padding: 40px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.22);
            animation: fadeIn 0.6s ease;
        }

        .login-brand {
            margin-bottom: 32px;
            text-align: center;
        }

        .login-brand img {
            width: 68px;
            height: 68px;
            object-fit: contain;
            margin-bottom: 16px;
        }

        .login-brand h1 {
            margin-bottom: 9px;
            font-size: 25px;
            color: #104d39;
        }

        .login-brand p {
            font-size: 13px;
            line-height: 1.6;
            color: #68756f;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d7e1dc;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus {
            border-color: #14845b;
            box-shadow: 0 0 0 3px rgba(20, 132, 91, 0.12);
        }

        .error-message {
            margin-top: 7px;
            font-size: 12px;
            color: #c62828;
        }

        .success-message {
            margin-bottom: 20px;
            padding: 12px;
            border-radius: 8px;
            background: #e8f6ed;
            color: #17683c;
            font-size: 13px;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: #087f53;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .login-button:hover {
            background: #066742;
            transform: translateY(-1px);
        }

        .login-footer {
            margin-top: 25px;
            text-align: center;
            font-size: 12px;
            color: #7b8781;
            line-height: 1.7;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 28px 23px;
            }
        }
    </style>
</head>

<body>
    <main class="login-container">
        <div class="login-brand">
            <img
                src="{{ asset('images/logo-hmi.png') }}"
                alt="Logo HMI"
                onerror="this.style.display='none'">

            <h1>Admin Portal</h1>

            <p>
                HMI Cabang Purwokerto Digital Hub<br>
                Silakan masuk menggunakan akun admin Anda.
            </p>
        </div>

        @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Alamat Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email admin"
                    autocomplete="username"
                    required
                    autofocus>

                @error('email')
                <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required>

                @error('password')
                <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        style="width: auto; margin-right: 6px;">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="login-button">
                Masuk ke Dashboard
            </button>
        </form>


        <div style="display:flex; justify-content:space-between; gap:12px; margin-top:16px; font-size:14px;">
            <a href="{{ route('password.request') }}">Lupa Password?</a>
        </div>


        <div class="login-footer">
            HMI Cabang Purwokerto<br>
            Sistem Administrasi Digital
        </div>
    </main>
</body>

</html>
