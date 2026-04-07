<!DOCTYPE html>
<html lang="en">
<head>
    {{-- Form untuk mengirim aspirasi baru. --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Aspirasi</title>
    <style>
        body { font-family: Arial, sans-serif; background: linear-gradient(180deg, #f0f6fc 0%, #e8f1f9 100%); margin: 0; padding: 40px; color: #222; line-height: 1.5; }
        .card {
            max-width: 520px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border: 1px solid #dbe5ef;
            border-radius: 10px;
            box-shadow: 0 10px 28px rgba(31, 59, 91, 0.07);
            border-top: 4px solid #7ba7d8;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e1e1e1;
        }
        .navbar-links,
        .navbar-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .navbar a {
            display: inline-block;
            padding: 9px 13px;
            border: 1px solid #c7d7e8;
            background: #f3f8fc;
            color: #1f3b5b;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.15s ease;
        }
        .navbar a:hover {
            background: #e4eef8;
        }
        h1 {
            margin-top: 0;
            margin-bottom: 18px;
            color: #1f3b5b;
            font-size: 24px;
        }
        .field { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; }
        input {
            width: 100%;
            padding: 10px 12px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
        input:focus {
            outline: none;
            border-color: #9db3cc;
            box-shadow: 0 0 0 3px rgba(157, 179, 204, 0.18);
        }
        button {
            padding: 10px 14px;
            border: 1px solid #c7d7e8;
            background: #f3f8fc;
            color: #1f3b5b;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #e4eef8;
        }
        .error-list {
            margin: 12px 0;
            padding: 10px 18px;
            background: #fff6f6;
            border: 1px solid #f1c7c7;
            border-radius: 6px;
        }
        .error-list li {
            margin: 4px 0;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="navbar">
            <div class="navbar-links">
                <a href="{{ route('siswa.dashboard') }}">Dashboard</a>
                <a href="{{ route('siswa.history') }}">Riwayat</a>
            </div>
            <div class="navbar-actions">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </div>

        <h1>Buat Aspirasi</h1>

        @if ($errors->any())
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('siswa.store') }}">
            @csrf

            <div class="field">
                <label for="lokasi">Lokasi</label>
                <input type="text" name="lokasi" id="lokasi" required>
            </div>

            <div class="field">
                <label for="ket">Keterangan</label>
                <input type="text" name="ket" id="ket" required>
            </div>

            <button type="submit">Simpan</button>
        </form>

    </div>
</body>
</html>