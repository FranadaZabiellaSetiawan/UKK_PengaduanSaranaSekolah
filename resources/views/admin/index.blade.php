<!DOCTYPE html>
<html lang="en">
<head>
    {{-- Dashboard admin untuk melihat dan memproses aspirasi. --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 24px;
            color: #222;
            background: linear-gradient(180deg, #f4f7fb 0%, #edf3f8 100%);
        }
        .wrap {
            max-width: 1200px;
            margin: 0 auto;
            background: #fff;
            padding: 28px;
            border: 1px solid #d8e2ee;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(31, 59, 91, 0.06);
            border-top: 4px solid #8db6db;
            box-sizing: border-box;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e1e8f0;
        }
        .navbar h1 {
            margin: 0;
        }
        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding-top: 2px;
        }
        h1 {
            margin: 0;
            font-size: 24px;
            color: #1f3b5b;
        }
        .subtitle {
            margin: 8px 0 0;
            font-size: 14px;
            color: #607086;
        }
        .note {
            margin: 0 0 16px;
        }
        .filter {
            margin-bottom: 18px;
            padding: 16px;
            border: 1px solid #d8e2ee;
            border-radius: 10px;
            background: #fbfdff;
        }
        .filter form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .filter input,
        .filter select {
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            background: #fff;
            border-radius: 6px;
            min-width: 160px;
        }
        .btn,
        .filter button,
        .actions button,
        .logout button {
            padding: 10px 14px;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            border-radius: 6px;
            font-weight: 600;
        }
        .filter button {
            background: #dfe8f3;
            color: #1f3b5b;
            border-color: #b8c9dc;
        }
        .actions button {
            background: #e3f0e9;
            color: #2f5d46;
            border-color: #bfd8ca;
        }
        .logout button {
            background: #f2edf8;
            color: #7a4a4a;
            border-color: #d8cce7;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
            min-width: 1100px;
        }
        th,
        td {
            border: 1px solid #d8e2ee;
            padding: 10px;
            vertical-align: top;
            text-align: left;
        }
        th {
            background: #e4eef8;
            color: #1f3b5b;
        }
        tr:nth-child(even) td {
            background: #fafcff;
        }
        tr:hover td {
            background: #f5f9fd;
        }
        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .actions select,
        .actions input {
            padding: 9px 10px;
            border: 1px solid #cbd5e1;
            background: #fff;
            border-radius: 6px;
        }
        .logout {
            margin: 0;
        }
        .logout button:hover,
        .filter button:hover,
        .actions button:hover,
        .btn:hover {
            filter: brightness(0.97);
        }
        .table-wrap {
            overflow-x: auto;
            border: 1px solid #d8e2ee;
            border-radius: 10px;
            background: #fff;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="navbar">
            <div>
                <h1>Admin Dashboard</h1>
                <p class="subtitle">Kelola aspirasi siswa dengan tampilan sederhana.</p>
            </div>
            <div class="navbar-actions">
                <form id="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <p class="note">{{ session('success') }}</p>
        @endif

        <div class="filter">
            <form method="GET" action="{{ route('admin.dashboard') }}">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" placeholder="Tanggal">
                <input type="text" name="nis" value="{{ request('nis') }}" placeholder="NIS">
                <input type="text" name="id_kategori" value="{{ request('id_kategori') }}" placeholder="ID Kategori">
                <select name="status">
                    <option value="">Status</option>
                    <option value="Menunggu" @selected(request('status') === 'Menunggu')>Menunggu</option>
                    <option value="Proses" @selected(request('status') === 'Proses')>Proses</option>
                    <option value="Selesai" @selected(request('status') === 'Selesai')>Selesai</option>
                </select>
                <button type="submit">Filter</button>
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                    <th>Feedback</th>
                    <th>Aksi</th>
                </tr>
                @forelse($data as $item)
                    <tr>
                        <td>{{ $item->created_at?->format('d-m-Y') }}</td>
                        <td>{{ $item->input?->nis }}</td>
                        <td>{{ $item->input?->siswa?->nama }}</td>
                        <td>{{ $item->input?->siswa?->kelas }}</td>
                        <td>{{ $item->input?->kategori?->ket_kategori }}</td>
                        <td>{{ $item->input?->lokasi }}</td>
                        <td>{{ $item->input?->ket }}</td>
                        <td>{{ $item->status }}</td>
                        <td>{{ $item->feedback ?? '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.aspirasi.update', $item) }}">
                                @csrf
                                <div class="actions">
                                    <select name="status">
                                        <option value="Menunggu" @selected($item->status === 'Menunggu')>Menunggu</option>
                                        <option value="Proses" @selected($item->status === 'Proses')>Proses</option>
                                        <option value="Selesai" @selected($item->status === 'Selesai')>Selesai</option>
                                    </select>
                                    <input type="text" name="feedback" value="{{ $item->feedback }}" placeholder="Feedback">
                                    <button type="submit">Simpan</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10">Belum ada data aspirasi.</td>
                    </tr>
                @endforelse
            </table>
        </div>

    </div>
</body>
</html>