<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaranaPengaduan extends Model
{
    protected $table = 'sarana_pengaduan';
    protected $fillable = ['jenis', 'deskripsi'];
}
