<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class VisitorController extends Controller
{
    /**
     * Record visitor baru (dipanggil setiap buka web pertama kali)
     */
    public function record(Request $request)
    {
        try {
            Visitor::create([
                'unique_key' => null,
                'ip' => $request->ip(),
                'visit_date' => now()->toDateString(),
                'user_agent' => $request->userAgent(),
                'page' => $request->input('page', '/'),
                'visit_count' => 1
            ]);

            Cache::forget('visitor_stats'); // clear cache biar update

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ambil statistik dengan caching
     */
    public function getStats()
    {
        try {
            $stats = Cache::remember('visitor_stats', 60, function () {
                return $this->calculateVisitorStats();
            });

            return response()->json($stats);

        } catch (\Exception $e) {
            Log::error('Visitor stats error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'today' => 0,
                'month' => 0,
                'year' => 0,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function calculateVisitorStats()
    {
        $now = Carbon::now();

        $today = Visitor::whereDate('visit_date', $now->today())->sum('visit_count');
        $month = Visitor::whereMonth('visit_date', $now->month)
                       ->whereYear('visit_date', $now->year)
                       ->sum('visit_count');
        $year = Visitor::whereYear('visit_date', $now->year)->sum('visit_count');

        return [
            'today' => $today,
            'month' => $month,
            'year' => $year,
            'lastUpdate' => $now->toISOString()
        ];
    }

    public function stats()
    {
        return $this->getStats();
    }
}
