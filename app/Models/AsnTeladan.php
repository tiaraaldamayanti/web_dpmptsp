<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsnTeladan extends Model
{
    protected $table = 'asn_teladan';
    protected $fillable = ['tahun', 'file'];
}
