<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    // Data siswa yang dipakai saat membuat dan melihat aspirasi.
    protected $primaryKey = 'nis';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nis',
        'kelas',
        'nama',
    ];

    public function inputAspirasi()
    {
        // Satu siswa bisa punya banyak laporan aspirasi.
        return $this->hasMany(InputAspirasi::class, 'nis');
    }
}
