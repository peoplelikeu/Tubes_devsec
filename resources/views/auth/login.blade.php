
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Skrining Klinik</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: linear-gradient(135deg, #ccfbf1, #f0fdfa, #e0f2fe);
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(15, 118, 110, 0.12);
        }

        h1 {
            margin-bottom: 8px;
            text-align: center;
            color: #115e59;
        }

        .subtitle {
            margin-bottom: 25px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.12);
        }

        .error-message {
            margin-bottom: 15px;
            padding: 10px;
            color: #b91c1c;
            background: #fee2e2;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #0f766e;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #115e59;
        }

        .register-link {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }

        a {
            color: #0f766e;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <h1>Login</h1>

        <p class="subtitle">
            Sistem Skrining dan Antrean Klinik
        </p>

        {{-- Menampilkan pesan kesalahan login atau validasi. --}}
        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Menampilkan pesan dari proses sebelumnya. --}}
        @if (session('success'))
            <div style="margin-bottom: 15px; padding: 10px; color: #166534; background: #dcfce7; border-radius: 6px; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form login pengguna. --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit">Login</button>
        </form>

        <p class="register-link">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar di sini</a>
        </p>

        <p class="register-link">
            <a href="{{ route('home') }}">Kembali ke halaman utama</a>
        </p>

    </div>

</body>
</html>
