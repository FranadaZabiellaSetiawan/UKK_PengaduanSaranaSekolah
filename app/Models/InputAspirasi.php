<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    // Data laporan yang diisi oleh siswa.
    protected $primaryKey = 'id_pelaporan';

    protected $fillable = ['nis','id_kategori','lokasi','ket'];

    public function siswa()
    {
        // Laporan ini milik satu siswa.
        return $this->belongsTo(Siswa::class, 'nis');
    }

    public function kategori()
    {
        // Laporan ini masuk ke satu kategori.
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function aspirasi()
    {
        // Laporan ini punya data tindak lanjut di tabel aspirasi.
        return $this->hasOne(Aspirasi::class, 'id_pelaporan');
    }
}
