<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\Doctor;
use App\Models\Polyclinic;
use Illuminate\Http\Request;
use Carbon\Carbon;

class VisitController extends Controller
{
    public function index(Request $request)
    {
        $query = Visit::with(['patient', 'doctor', 'polyclinic'])->latest();
        if ($request->filled('date')) $query->whereDate('visit_date', $request->date);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('patient_id')) $query->where('patient_id', $request->patient_id);
        $visits = $query->paginate(15)->withQueryString();
        $patients = Patient::pluck('name', 'id');
        return view('visits.index', compact('visits', 'patients'));
    }

    public function create()
    {
        $patients = Patient::latest()->pluck('name', 'id');
        $schedules = Schedule::with(['doctor', 'polyclinic'])->where('is_active', true)->get();
        return view('visits.create', compact('patients', 'schedules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'schedule_id' => 'required|exists:schedules,id',
            'visit_date' => 'required|date',
            'complaint' => 'required|string',
            'type' => 'required|in:regular,bpjs,vip',
        ]);
        $schedule = Schedule::find($validated['schedule_id']);
        $validated['doctor_id'] = $schedule->doctor_id;
        $validated['polyclinic_id'] = $schedule->polyclinic_id;
        $validated['status'] = 'waiting';
        $validated['queue_number'] = Visit::whereDate('visit_date', $validated['visit_date'])
            ->where('polyclinic_id', $schedule->polyclinic_id)->count() + 1;
        $validated['visit_number'] = 'VST-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        Visit::create($validated);
        return redirect()->route('visits.index')->with('success', 'Kunjungan berhasil didaftarkan.');
    }

    public function show(Visit $visit)
    {
        $visit->load(['patient', 'doctor', 'polyclinic', 'schedule', 'medicalRecord.prescriptions.medicine', 'bill.items']);
        return view('visits.show', compact('visit'));
    }

    public function updateStatus(Request $request, Visit $visit)
    {
        $request->validate(['status' => 'required|in:waiting,in_progress,completed,cancelled']);
        $visit->update(['status' => $request->status]);
        return back()->with('success', 'Status kunjungan diperbarui.');
    }

    public function destroy(Visit $visit)
    {
        $visit->delete();
        return redirect()->route('visits.index')->with('success', 'Kunjungan dihapus.');
    }
}
