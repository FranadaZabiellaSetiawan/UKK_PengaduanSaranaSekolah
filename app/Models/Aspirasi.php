<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    // Data status dan feedback dari laporan siswa.
    protected $primaryKey = 'id_aspirasi';

    protected $fillable = ['id_pelaporan','status','id_kategori','feedback'];

    public function input()
    {
        // Tersambung ke data laporan utama.
        return $this->belongsTo(InputAspirasi::class, 'id_pelaporan');
    }

    public function kategori()
    {
        // Menunjukkan kategori dari aspirasi ini.
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }
}