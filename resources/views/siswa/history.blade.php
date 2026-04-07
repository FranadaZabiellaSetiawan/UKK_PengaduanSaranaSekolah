<!DOCTYPE html>
<html lang="en">
<head>
    {{-- Halaman riwayat aspirasi milik siswa. --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Aspirasi</title>
    <style>
        body { font-family: Arial, sans-serif; background: linear-gradient(180deg, #f0f6fc 0%, #e8f1f9 100%); margin: 0; padding: 40px; color: #222; line-height: 1.5; }
        .wrap {
            max-width: 1000px;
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
        .table-wrap {
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; min-width: 700px; }
        th, td {
            border: 1px solid #d9e2ee;
            padding: 10px;
            text-align: left;
            vertical-align: top;
        }
        th { background: #eaf2f9; color: #1f3b5b; }
        tbody tr:nth-child(even) td { background: #fafcff; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="navbar">
            <div class="navbar-links">
                <a href="{{ route('siswa.dashboard') }}">Dashboard</a>
                <a href="{{ route('siswa.create') }}">Buat Aspirasi</a>
            </div>
            <div class="navbar-actions">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </div>

        <h1>Riwayat Aspirasi Saya</h1>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                    <th>Feedback</th>
                </tr>
                @forelse($data as $item)
                    <tr>
                        <td>{{ $item->created_at?->format('d-m-Y') }}</td>
                        <td>{{ $item->kategori?->ket_kategori }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>{{ $item->ket }}</td>
                        <td>{{ $item->aspirasi?->status ?? '-' }}</td>
                        <td>{{ $item->aspirasi?->feedback ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada riwayat.</td>
                    </tr>
                @endforelse
            </table>
        </div>
    </div>
</body>
</html>