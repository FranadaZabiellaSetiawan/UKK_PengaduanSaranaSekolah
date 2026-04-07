<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    // Model admin sederhana, dipakai jika data admin ingin dipisah.
    protected $primaryKey = ['username', 'password'];
}
