<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Visit;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\Bill;
use App\Models\BillItem;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function create(Visit $visit)
    {
        $visit->load(['patient', 'doctor', 'polyclinic']);
        $medicines = Medicine::where('stock', '>', 0)->get();
        return view('medical-records.create', compact('visit', 'medicines'));
    }

    public function store(Request $request, Visit $visit)
    {
        $validated = $request->validate([
            'complaint' => 'required|string',
            'diagnosis' => 'required|string',
            'action' => 'required|string',
            'notes' => 'nullable|string',
            'medicines' => 'nullable|array',
            'medicines.*.medicine_id' => 'required_with:medicines|exists:medicines,id',
            'medicines.*.quantity' => 'required_with:medicines|integer|min:1',
            'medicines.*.dosage' => 'required_with:medicines|string',
            'medicines.*.instructions' => 'required_with:medicines|string',
        ]);

        $mr = MedicalRecord::create([
            'visit_id' => $visit->id,
            'patient_id' => $visit->patient_id,
            'doctor_id' => $visit->doctor_id,
            'complaint' => $validated['complaint'],
            'diagnosis' => $validated['diagnosis'],
            'action' => $validated['action'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $total = 0;
        if (!empty($validated['medicines'])) {
            foreach ($validated['medicines'] as $med) {
                $medicine = Medicine::find($med['medicine_id']);
                $subtotal = $medicine->price * $med['quantity'];
                Prescription::create([
                    'medical_record_id' => $mr->id,
                    'medicine_id' => $med['medicine_id'],
                    'quantity' => $med['quantity'],
                    'dosage' => $med['dosage'],
                    'instructions' => $med['instructions'],
                    'price' => $subtotal,
                ]);
                $medicine->decrement('stock', $med['quantity']);
                $total += $subtotal;
            }
        }

        $total += 50000; // biaya konsultasi
        $bill = Bill::create([
            'visit_id' => $visit->id,
            'bill_number' => 'BILL-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -5)),
            'total_amount' => $total,
            'discount' => 0,
            'final_amount' => $total,
            'status' => 'unpaid',
        ]);

        BillItem::create([
            'bill_id' => $bill->id,
            'billable_type' => 'App\\Models\\MedicalRecord',
            'billable_id' => $mr->id,
            'description' => 'Biaya Konsultasi',
            'quantity' => 1,
            'price' => 50000,
            'subtotal' => 50000,
        ]);

        $visit->update(['status' => 'completed']);
        return redirect()->route('visits.show', $visit)->with('success', 'Rekam medis tersimpan. Tagihan dibuat.');
    }

    public function show(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['visit.patient', 'doctor', 'prescriptions.medicine']);
        return view('medical-records.show', compact('medicalRecord'));
    }
}
