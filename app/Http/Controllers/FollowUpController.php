<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Visit;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FollowUpController extends Controller
{
    public function index(Request $request)
    {
        $query = FollowUp::with(['patient', 'doctor'])->latest();
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('date')) $query->whereDate('follow_up_date', $request->date);
        $followUps = $query->paginate(15)->withQueryString();
        return view('follow-ups.index', compact('followUps'));
    }

    public function create()
    {
        $patients = Patient::pluck('name', 'id');
        $doctors = Doctor::pluck('name', 'id');
        $visits = Visit::with('patient')->latest()->pluck('visit_number', 'id');
        return view('follow-ups.create', compact('patients', 'doctors', 'visits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'visit_id' => 'nullable|exists:visits,id',
            'doctor_id' => 'required|exists:doctors,id',
            'follow_up_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);
        $validated['staff_id'] = auth()->id();
        $validated['status'] = 'pending';
        FollowUp::create($validated);
        return redirect()->route('follow-ups.index')->with('success', 'Follow up berhasil dijadwalkan.');
    }

    public function show(FollowUp $followUp)
    {
        $followUp->load(['patient', 'doctor', 'visit', 'staff']);
        return view('follow-ups.show', compact('followUp'));
    }

    public function edit(FollowUp $followUp)
    {
        $patients = Patient::pluck('name', 'id');
        $doctors = Doctor::pluck('name', 'id');
        return view('follow-ups.edit', compact('followUp', 'patients', 'doctors'));
    }

    public function update(Request $request, FollowUp $followUp)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'follow_up_date' => 'required|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,completed,cancelled',
        ]);
        $followUp->update($validated);
        return redirect()->route('follow-ups.index')->with('success', 'Follow up diperbarui.');
    }

    public function destroy(FollowUp $followUp)
    {
        $followUp->delete();
        return redirect()->route('follow-ups.index')->with('success', 'Follow up dihapus.');
    }
}
