<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Bill;
use App\Models\Medicine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function visits(Request $request)
    {
        $start = $request->get('start', Carbon::now()->startOfMonth()->toDateString());
        $end = $request->get('end', Carbon::now()->endOfMonth()->toDateString());
        $visits = Visit::with(['patient', 'doctor', 'polyclinic'])
            ->whereBetween('visit_date', [$start, $end])
            ->orderBy('visit_date')
            ->get();
        $byStatus = Visit::whereBetween('visit_date', [$start, $end])
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->get();
        $byPolyclinic = Visit::whereBetween('visit_date', [$start, $end])
            ->with('polyclinic')
            ->select('polyclinic_id', DB::raw('count(*) as total'))
            ->groupBy('polyclinic_id')->get();
        return view('reports.visits', compact('visits', 'byStatus', 'byPolyclinic', 'start', 'end'));
    }

    public function revenue(Request $request)
    {
        $start = $request->get('start', Carbon::now()->startOfMonth()->toDateString());
        $end = $request->get('end', Carbon::now()->endOfMonth()->toDateString());
        $bills = Bill::whereBetween('paid_at', [$start, $end])->where('status', 'paid')->get();
        $daily = Bill::whereBetween('paid_at', [$start, $end])->where('status', 'paid')
            ->select(DB::raw('DATE(paid_at) as date'), DB::raw('SUM(final_amount) as total'))
            ->groupBy('date')->get();
        $totalRevenue = $bills->sum('final_amount');
        $totalPaid = $bills->count();
        return view('reports.revenue', compact('bills', 'daily', 'totalRevenue', 'totalPaid', 'start', 'end'));
    }

    public function medicines(Request $request)
    {
        $start = $request->get('start', Carbon::now()->startOfMonth()->toDateString());
        $end = $request->get('end', Carbon::now()->endOfMonth()->toDateString());
        $medicines = Medicine::with(['prescriptions' => fn($q) => $q->whereBetween('prescriptions.created_at', [$start, $end])])
            ->withCount(['prescriptions as total_used' => fn($q) => $q->whereBetween('prescriptions.created_at', [$start, $end])])
            ->withSum(['prescriptions as total_revenue' => fn($q) => $q->whereBetween('prescriptions.created_at', [$start, $end])], 'price')
            ->get();
        $lowStock = Medicine::whereColumn('stock', '<=', 'min_stock')->get();
        return view('reports.medicines', compact('medicines', 'lowStock', 'start', 'end'));
    }
}
