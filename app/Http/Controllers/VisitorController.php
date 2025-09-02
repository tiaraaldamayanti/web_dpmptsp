<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use Carbon\Carbon;

class VisitorController extends Controller
{
    // Record visitor baru (dipanggil setiap page load)
    public function record(Request $request)
    {
        try {
            $ip = $request->ip();
            $today = Carbon::today();

            // Cek apakah IP sudah tercatat hari ini
            $visitor = Visitor::where('ip', $ip)
                              ->where('visit_date', $today)
                              ->first();

            if (!$visitor) {
                Visitor::create([
                    'ip' => $ip,
                    'visit_date' => $today,
                    'user_agent' => $request->userAgent(),
                    'page' => $request->input('page', '/')
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    // Ambil statistik
    public function getStats()
    {
        try {
            $today = Visitor::today()->count();
            $month = Visitor::thisMonth()->count();
            $year = Visitor::thisYear()->count();

            return response()->json([
                'today' => $today,
                'month' => $month,
                'year' => $year,
                'lastUpdate' => Carbon::now()->toISOString()
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
