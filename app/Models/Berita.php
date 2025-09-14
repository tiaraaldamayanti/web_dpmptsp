<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'beritas'; 
    protected $fillable = [
        'judul', 'isi', 'gambar', 'tanggal',
        'is_published',   
        'created_by', 'updated_by', 'deleted_by'
    ];

    protected $casts = [
        'is_published' => 'boolean',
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

    // override route binding agar tidak mencari deleted_at
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where($field ?? $this->getRouteKeyName(), $value)->first();
    }
}
