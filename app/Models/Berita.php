<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    protected $table = 'beritas'; 
    protected $fillable = [
        'judul', 'slug', 'isi', 'gambar', 'tanggal',
        'created_by', 'updated_by', 'deleted_by'
    ];

    protected static function booted()
    {
        static::creating(function ($berita) {
            $berita->slug = Str::slug($berita->judul);
        });

        static::updating(function ($berita) {
            $berita->slug = Str::slug($berita->judul);
        });
    }

    // relasi ke admin
    public function creator() { return $this->belongsTo(\App\Models\Admin::class, 'created_by'); }
    public function updater() { return $this->belongsTo(\App\Models\Admin::class, 'updated_by'); }
    public function deleter() { return $this->belongsTo(\App\Models\Admin::class, 'deleted_by'); }

    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where($field ?? $this->getRouteKeyName(), $value)->first();
    }
}
