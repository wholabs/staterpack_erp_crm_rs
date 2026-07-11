<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Polyclinic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::with('user')->latest();
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('medical_record_number', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        $patients = $query->paginate(15)->withQueryString();
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20|unique:patients,nik',
            'birth_date' => 'nullable|date',
            'gender' => 'required|in:male,female',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'blood_type' => 'nullable|string|max:5',
            'allergies' => 'nullable|string',
            'category' => 'required|in:regular,bpjs,vip',
        ]);

        $validated['medical_record_number'] = 'RM-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

        if ($request->filled('email')) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make('password'),
                'role' => 'patient',
                'phone' => $validated['phone'] ?? null,
            ]);
            $validated['user_id'] = $user->id;
        }

        Patient::create($validated);
        return redirect()->route('patients.index')->with('success', 'Pasien berhasil ditambahkan.');
    }

    public function show(Patient $patient)
    {
        $patient->load(['visits.doctor', 'visits.polyclinic', 'medicalRecords.doctor']);
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20|unique:patients,nik,' . $patient->id,
            'birth_date' => 'nullable|date',
            'gender' => 'required|in:male,female',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'blood_type' => 'nullable|string|max:5',
            'allergies' => 'nullable|string',
            'category' => 'required|in:regular,bpjs,vip',
        ]);

        $patient->update($validated);
        return redirect()->route('patients.index')->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Pasien berhasil dihapus.');
    }

    public function history(Patient $patient)
    {
        $patient->load(['medicalRecords.visit', 'medicalRecords.doctor', 'medicalRecords.prescriptions.medicine']);
        return view('patients.history', compact('patient'));
    }
}
