<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Visitor extends Model
{
    protected $fillable = ['ip', 'visit_date', 'user_agent', 'page'];
    
    protected $casts = [
        'visit_date' => 'date'
    ];

    // Scope untuk hari ini
    public function scopeToday($query)
    {
        return $query->whereDate('visit_date', Carbon::today());
    }

    // Scope untuk bulan ini
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('visit_date', Carbon::now()->month)
                     ->whereYear('visit_date', Carbon::now()->year);
    }

    // Scope untuk tahun ini
    public function scopeThisYear($query)
    {
        return $query->whereYear('visit_date', Carbon::now()->year);
    }
}
