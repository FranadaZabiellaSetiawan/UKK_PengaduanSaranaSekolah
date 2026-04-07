<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    // Master kategori untuk mengelompokkan aspirasi.
    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'ket_kategori',
        ];

    public function inputAspirasi()
    {
        // Satu kategori bisa dipakai di banyak laporan.
        return $this->hasMany(InputAspirasi::class, 'id_kategori');
    }
}