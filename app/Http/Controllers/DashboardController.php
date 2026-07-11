<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Bill;
use App\Models\Medicine;
use App\Models\Schedule;
use App\Models\FollowUp;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $todayVisits = Visit::whereDate('visit_date', $today)->count();
        $todayRevenue = Bill::whereDate('paid_at', $today)->where('status', 'paid')->sum('final_amount');
        $lowStockMedicines = Medicine::whereColumn('stock', '<=', 'min_stock')->count();
        $todaySchedules = Schedule::with(['doctor', 'polyclinic'])
            ->where('day', strtolower($today->format('l')))
            ->where('is_active', true)
            ->get();

        $pendingBills = Bill::where('status', 'unpaid')->count();
        $totalPatients = Patient::count();
        $todayFollowUps = FollowUp::whereDate('follow_up_date', $today)->where('status', 'pending')->count();

        $recentVisits = Visit::with(['patient', 'doctor', 'polyclinic'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todayVisits',
            'todayRevenue',
            'lowStockMedicines',
            'todaySchedules',
            'pendingBills',
            'totalPatients',
            'todayFollowUps',
            'recentVisits'
        ));
    }
}
