<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Agenda extends Model
{
    protected $table = 'agenda';
    protected $fillable = ['judul', 'isi', 'tanggal', 'created_by', 'updated_by', 'deleted_by'];
    
   // Relasi ke Admin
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
