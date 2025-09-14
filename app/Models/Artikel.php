<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Artikel extends Model
{

    protected $table = 'artikel';
    protected $fillable = [
        'judul',
        'isi',
        'gambar',
        'tanggal',
        'is_published',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(Admin::class, 'deleted_by');
    }
}
