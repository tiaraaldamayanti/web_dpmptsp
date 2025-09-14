<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Visitor extends Model
{
    protected $fillable = [
        'unique_key',
        'ip', 
        'visit_date', 
        'user_agent', 
        'page',
        'visit_count'
    ];
    
    protected $casts = [
        'visit_date' => 'date',
        'visit_count' => 'integer'
    ];

    /**
     * Scope untuk visitor hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('visit_date', Carbon::today());
    }

    /**
     * Scope untuk visitor bulan ini
     */
    public function scopeThisMonth($query)
    {
        $now = Carbon::now();
        return $query->whereMonth('visit_date', $now->month)
                     ->whereYear('visit_date', $now->year);
    }

    /**
     * Scope untuk visitor tahun ini
     */
    public function scopeThisYear($query)
    {
        return $query->whereYear('visit_date', Carbon::now()->year);
    }

    /**
     * Scope untuk visitor dalam periode tertentu
     */
    public function scopeInPeriod($query, $startDate, $endDate = null)
    {
        $endDate = $endDate ?: Carbon::now();
        return $query->whereBetween('visit_date', [$startDate, $endDate]);
    }

    /**
     * Get visitor count untuk hari tertentu
     */
    public static function getCountForDate($date)
    {
        return static::whereDate('visit_date', $date)->count();
    }

    /**
     * Get unique visitor count (berdasarkan IP)
     */
    public static function getUniqueCount($startDate = null, $endDate = null)
    {
        $query = static::query();
        
        if ($startDate) {
            $query->where('visit_date', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->where('visit_date', '<=', $endDate);
        }
        
        return $query->distinct('ip')->count('ip');
    }

    /**
     * Get top visited pages
     */
    public static function getTopPages($limit = 10, $days = 30)
    {
        return static::select('page')
                    ->selectRaw('COUNT(*) as visit_count')
                    ->where('visit_date', '>=', Carbon::now()->subDays($days))
                    ->groupBy('page')
                    ->orderBy('visit_count', 'desc')
                    ->limit($limit)
                    ->get();
    }

    /**
     * Get visitor statistics summary
     */
    public static function getStatsSummary()
    {
        $today = static::today()->count();
        $yesterday = static::whereDate('visit_date', Carbon::yesterday())->count();
        $thisMonth = static::thisMonth()->count();
        $thisYear = static::thisYear()->count();
        $total = static::count();

        return [
            'today' => $today,
            'yesterday' => $yesterday,
            'month' => $thisMonth,
            'year' => $thisYear,
            'total' => $total,
            'growth_rate' => $yesterday > 0 ? round((($today - $yesterday) / $yesterday) * 100, 2) : 0
        ];
    }
}