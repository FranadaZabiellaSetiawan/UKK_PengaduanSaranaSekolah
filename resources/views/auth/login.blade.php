<!DOCTYPE html>
<html lang="en">
<head>
    {{-- Halaman login untuk masuk ke sistem. --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(180deg, #eaf3fb 0%, #dbeaf7 100%);
            color: #222;
            padding: 24px;
        }
        .wrap {
            width: 100%;
            max-width: 380px;
            padding: 30px;
            background: #fff;
            border: 1px solid #dde5ee;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(31, 59, 91, 0.08);
            border-top: 4px solid #8db6db;
            box-sizing: border-box;
        }
        h1 {
            margin: 0 0 18px;
            font-size: 22px;
            color: #1f3b5b;
            text-align: center;
        }
        .subtitle {
            margin: -8px 0 18px;
            font-size: 14px;
            color: #607086;
            text-align: center;
        }
        .field { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; }
        input {
            width: 100%;
            padding: 10px 12px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
        }
        input:focus {
            outline: none;
            border-color: #9db3cc;
            box-shadow: 0 0 0 3px rgba(157, 179, 204, 0.18);
        }
        button {
            display: block;
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #b8c9dc;
            background: #d8e6f4;
            color: #1f3b5b;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background: #cfddec; }
        .note {
            margin: 10px 0 0;
            text-align: center;
        }
        .note {
            font-size: 14px;
        }
        .error-list {
            margin: 10px 0;
            padding: 10px 18px;
            background: #fff6f6;
            border: 1px solid #f1c7c7;
            border-radius: 6px;
            font-size: 14px;
        }
        .note a {
            color: #1a5fb4;
            text-decoration: none;
        }
        .note a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Login</h1>
        <p class="subtitle">Masukkan username dan password untuk masuk ke akun Anda.</p>

        @if (session('success'))
            <p class="note">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit">Login</button>
        </form>

        <p class="note">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
    </div>
</body>
</html>