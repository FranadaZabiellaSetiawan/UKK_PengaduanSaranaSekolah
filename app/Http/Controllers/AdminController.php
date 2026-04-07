<?php

namespace App\Http\Controllers;
use App\Models\Aspirasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Tampilkan daftar aspirasi untuk admin.
    public function index(Request $request)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $query = Aspirasi::with(['input.siswa', 'input.kategori']);

        if ($request->filled('nis')) {
            $query->whereHas('input', fn ($builder) => $builder->where('nis', $request->nis));
        }

        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->id_kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        $data = $query->latest()->get();

        return view('admin.index', compact('data'));
    }

    // Update status dan feedback aspirasi.
    public function update(Request $request, Aspirasi $aspirasi): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu,Proses,Selesai'],
            'feedback' => ['nullable', 'string'],
        ]);

        $aspirasi->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Data aspirasi diperbarui.');
    }
}