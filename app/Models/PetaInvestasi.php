<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetaInvestasi extends Model
{
    protected $table = 'peta_investasi';
    protected $fillable = [
        'nama',
        'kategori',
        'koordinat',
    ];
}
