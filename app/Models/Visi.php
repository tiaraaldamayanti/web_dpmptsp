<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visi extends Model
{
    protected $table = 'visi'; // ← ini penting
    protected $fillable = ['deskripsi'];
}
