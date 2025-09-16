<?php

// App\Models\Video.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Video extends Model
{
    protected $table = 'video';
    protected $fillable = ['judul', 'deskripsi', 'link_youtube', 'is_published', 'created_by', 'updated_by', 'deleted_by'];

    // Relasi ke admin pembuat
    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    // Relasi ke admin pengubah
    public function updater()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    // Relasi ke admin penghapus
    public function deleter()
    {
        return $this->belongsTo(Admin::class, 'deleted_by');
    }
}
