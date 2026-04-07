<!DOCTYPE html>
<html lang="en">
<head>
    {{-- Halaman awal sederhana sebelum login. --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 40px; color: #222; }
        .card { max-width: 520px; margin: 0 auto; background: #fff; padding: 24px; border: 1px solid #ddd; border-radius: 8px; }
        h1 { margin-top: 0; font-size: 24px; }
        a { color: #1a5fb4; }
        button { padding: 8px 14px; border: 1px solid #999; background: #e9e9e9; border-radius: 4px; cursor: pointer; }
        .note { margin: 12px 0; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Welcome</h1>

        @auth
            <p class="note">Anda sudah login sebagai {{ auth()->user()->username }}.</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <p class="note">Silakan login untuk masuk.</p>
            <p><a href="{{ route('login') }}">Login</a> | <a href="{{ route('register') }}">Register</a></p>
        @endauth
    </div>
</body>
</html>