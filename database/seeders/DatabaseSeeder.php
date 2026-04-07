<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Kategori::firstOrCreate(['ket_kategori' => 'Fasilitas']);
        Kategori::firstOrCreate(['ket_kategori' => 'Akademik']);
        Kategori::firstOrCreate(['ket_kategori' => 'Keamanan']);

        User::factory()->create([
            'username' => 'admin',
            'nis' => null,
            'kelas' => null,
            'role' => 'admin',
            'name' => 'Test User',
            'nama' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'admin123',
        ]);
    }
}
