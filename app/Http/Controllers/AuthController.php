<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Tampilkan halaman login.
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Tampilkan halaman register.
    public function showRegister(): View
    {
        return view('auth.register');
    }

    // Proses login dan arahkan sesuai role.
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('siswa.dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    // Buat akun siswa baru.
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'nis' => ['required', 'digits:10', 'unique:users,nis'],
            'kelas' => ['required', 'string', 'max:10'],
            'nama' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated): void {
            Siswa::create([
                'nis' => $validated['nis'],
                'kelas' => $validated['kelas'],
                'nama' => $validated['nama'],
            ]);

            User::create([
                'username' => $validated['username'],
                'nis' => $validated['nis'],
                'kelas' => $validated['kelas'],
                'role' => 'siswa',
                'name' => $validated['nama'],
                'nama' => $validated['nama'],
                'email' => $validated['nis'].'@siswa.local',
                'password' => Hash::make($validated['password']),
            ]);
        });

        return redirect()->route('login')->with('success', 'Register berhasil, silakan login.');
    }

    // Logout lalu hapus sesi login.
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Arahkan user ke dashboard yang sesuai.
    public function dashboard(): RedirectResponse
    {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('siswa.dashboard');
    }
}