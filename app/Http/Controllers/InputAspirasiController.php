<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InputAspirasi;
use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class InputAspirasiController extends Controller
{
    // Tampilkan form input aspirasi.
    public function create()
    {
        abort_unless(Auth::user()?->role === 'siswa', 403);

        return view('siswa.create');
    }

    // Simpan aspirasi baru dari siswa.
    public function store(Request $request)
    {
        abort_unless(Auth::user()?->role === 'siswa', 403);

        $validated = $request->validate([
            'lokasi' => ['required', 'string', 'max:50'],
            'ket' => ['required', 'string', 'max:50'],
        ]);

        $kategori = Kategori::orderBy('id_kategori')->first();

        if (! $kategori) {
            return back()->withErrors([
                'kategori' => 'Kategori belum tersedia.',
            ]);
        }

        Siswa::updateOrCreate(
            ['nis' => Auth::user()->nis],
            [
                'kelas' => Auth::user()->kelas,
                'nama' => Auth::user()->nama,
            ]
        );

        $input = InputAspirasi::create([
            'nis' => Auth::user()->nis,
            'id_kategori' => $kategori->id_kategori,
            'lokasi' => $validated['lokasi'],
            'ket' => $validated['ket'],
        ]);

        Aspirasi::create([
            'id_pelaporan' => $input->id_pelaporan,
            'status' => 'Menunggu',
            'id_kategori' => $kategori->id_kategori,
            'feedback' => '',
        ]);

        return redirect()->route('siswa.history')->with('success', 'Aspirasi berhasil dikirim.');
    }
}