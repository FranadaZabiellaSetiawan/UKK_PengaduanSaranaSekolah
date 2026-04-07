<!DOCTYPE html>
<html lang="en">
<head>
    {{-- Dashboard siswa untuk melihat progres aspirasi. --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: linear-gradient(180deg, #f0f6fc 0%, #e8f1f9 100%);
            color: #222;
            line-height: 1.5;
        }
        .wrap {
            max-width: 900px;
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
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e3ebf3;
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
        h1, h2 {
            margin: 0 0 12px;
            color: #1f3b5b;
        }
        h1 {
            font-size: 26px;
        }
        h2 {
            font-size: 18px;
        }
        .profile {
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid #e3ebf3;
            border-radius: 8px;
            background: #f9fcff;
        }
        .profile p { margin: 4px 0; }
        .actions {
            margin: 16px 0 20px;
        }
        .actions a {
            display: inline-block;
            margin-right: 10px;
            padding: 9px 12px;
            border: 1px solid #c7d7e8;
            background: #f3f8fc;
            color: #1f3b5b;
            border-radius: 6px;
            text-decoration: none;
        }
        .note { margin: 12px 0; color: #5f7184; }
        .progress-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .progress-list li {
            padding: 12px 14px;
            border: 1px solid #dbe5ef;
            margin-bottom: 10px;
            background: #fbfdff;
            border-radius: 8px;
        }
        .progress-list li div {
            margin-bottom: 4px;
        }
        .logout {
            margin: 0;
        }
        button {
            padding: 9px 14px;
            border: 1px solid #c7d7e8;
            background: #f3f8fc;
            color: #1f3b5b;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #e4eef8;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="navbar">
            <div class="navbar-links">
                <a href="{{ route('siswa.create') }}">Buat Aspirasi</a>
                <a href="{{ route('siswa.history') }}">Riwayat</a>
            </div>
            <div class="navbar-actions">
                <form class="logout" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </div>

        <h1>Dashboard Siswa</h1>

        <div class="profile">
            <p><strong>Nama:</strong> {{ auth()->user()->nama }}</p>
            <p><strong>NIS:</strong> {{ auth()->user()->nis }}</p>
            <p><strong>Kelas:</strong> {{ auth()->user()->kelas }}</p>
        </div>

        @if(session('success'))
            <p class="note">{{ session('success') }}</p>
        @endif

        <h2>Progres Terbaru</h2>
        <ul class="progress-list">
            @forelse($latest as $item)
                <li>
                    <div>{{ $item->created_at?->format('d-m-Y') }}</div>
                    <div>{{ $item->kategori?->ket_kategori }}</div>
                    <div>Status: {{ $item->aspirasi?->status }}</div>
                    <div>Feedback: {{ $item->aspirasi?->feedback ?? '-' }}</div>
                </li>
            @empty
                <li>Belum ada aspirasi.</li>
            @endforelse
        </ul>

    </div>
</body>
</html>