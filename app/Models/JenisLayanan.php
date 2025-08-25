<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisLayanan extends Model
{
    protected $fillable = ['nama', 'deskripsi'];
    protected $table = 'jenis_layanan';
}
