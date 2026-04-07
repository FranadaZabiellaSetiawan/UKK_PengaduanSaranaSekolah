<!DOCTYPE html>
<html lang="en">
<head>
    {{-- Halaman register untuk membuat akun siswa. --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
        .error-list {
            margin: 10px 0;
            padding: 10px 18px;
            background: #fff6f6;
            border: 1px solid #f1c7c7;
            border-radius: 6px;
            font-size: 14px;
        }
        p a {
            color: #1a5fb4;
            text-decoration: none;
        }
        p a:hover {
            text-decoration: underline;
        }
        .note {
            margin: 10px 0 0;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Register</h1>
        <p class="subtitle">Isi data diri siswa dengan benar agar akun bisa dipakai masuk.</p>

        @if ($errors->any())
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required>
            </div>

            <div class="field">
                <label for="nis">NIS</label>
                <input type="text" id="nis" name="nis" value="{{ old('nis') }}" required maxlength="10" inputmode="numeric" pattern="[0-9]{10}">
            </div>

            <div class="field">
                <label for="kelas">Kelas</label>
                <input type="text" id="kelas" name="kelas" value="{{ old('kelas') }}" required>
            </div>

            <div class="field">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit">Register</button>
        </form>

        <p class="note">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
    </div>
</body>
</html>