<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeri'; // pastikan sesuai nama tabel
    protected $fillable = [
        'judul', 'deskripsi', 'foto', 'tanggal',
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

    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where($field ?? $this->getRouteKeyName(), $value)->first();
    }
}
