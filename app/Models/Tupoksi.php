<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tupoksi extends Model
{
    protected $table = 'tupoksis';
    protected $fillable = ['judul', 'deskripsi', 'file'];
}
