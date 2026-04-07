<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InputAspirasi;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    // Dashboard siswa berisi progres aspirasi terbaru.
    public function dashboard()
    {
        abort_unless(Auth::user()?->role === 'siswa', 403);

        $latest = InputAspirasi::with(['aspirasi', 'kategori'])
            ->latest()
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact('latest'));
    }

    // Halaman untuk membuat aspirasi baru.
    public function create()
    {
        abort_unless(Auth::user()?->role === 'siswa', 403);

        return view('siswa.create');
    }

    // Riwayat semua aspirasi milik siswa.
    public function history(Request $request)
    {
        abort_unless(Auth::user()?->role === 'siswa', 403);

        $data = InputAspirasi::with(['aspirasi', 'kategori'])
            ->where('nis', Auth::user()->nis)
            ->latest()
            ->get();

        return view('siswa.history', compact('data'));
    }
}