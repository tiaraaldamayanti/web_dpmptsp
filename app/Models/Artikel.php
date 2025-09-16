<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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

    protected static function booted()
    {
        static::creating(function ($artikel) {
            $artikel->slug = Str::slug($artikel->judul);
        });

        static::updating(function ($artikel) {
            $artikel->slug = Str::slug($artikel->judul);
        });
    }

    public function creator() { return $this->belongsTo(\App\Models\Admin::class, 'created_by'); }
    public function updater() { return $this->belongsTo(\App\Models\Admin::class, 'updated_by'); }
    public function deleter() { return $this->belongsTo(\App\Models\Admin::class, 'deleted_by'); }

    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where($field ?? $this->getRouteKeyName(), $value)->first();
    }
}
