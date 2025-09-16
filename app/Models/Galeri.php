<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeri'; 
    protected $fillable = [
        'judul', 'deskripsi', 'foto', 'tanggal', 'is_published',
        'created_by', 'updated_by', 'deleted_by'
    ];

    public function creator()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'deleted_by');
    }


}
