<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $query = Bill::with(['visit.patient', 'processor'])->latest();
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('date')) $query->whereDate('created_at', $request->date);
        $bills = $query->paginate(15)->withQueryString();
        return view('bills.index', compact('bills'));
    }

    public function create()
    {
        $patients = Patient::latest()->pluck('name', 'id');
        $medicines = Medicine::orderBy('name')->get();
        return view('bills.create', compact('patients', 'medicines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'nullable|exists:patients,id',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $total = 0;
        $billItems = [];

        foreach ($validated['items'] as $item) {
            $medicine = Medicine::findOrFail($item['medicine_id']);
            $subtotal = $medicine->price * $item['quantity'];
            $total += $subtotal;

            $billItems[] = [
                'billable_type' => 'App\\Models\\Medicine',
                'billable_id' => $medicine->id,
                'description' => $medicine->name,
                'quantity' => $item['quantity'],
                'price' => $medicine->price,
                'subtotal' => $subtotal,
            ];

            $medicine->decrement('stock', $item['quantity']);
        }

        $bill = Bill::create([
            'bill_number' => 'BILL-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -5)),
            'total_amount' => $total,
            'discount' => 0,
            'final_amount' => $total,
            'status' => 'unpaid',
        ]);

        foreach ($billItems as $bi) {
            $bill->items()->create($bi);
        }

        return redirect()->route('bills.show', $bill)->with('success', 'Tagihan berhasil dibuat.');
    }

    public function show(Bill $bill)
    {
        $bill->load(['visit.patient', 'visit.doctor', 'visit.polyclinic', 'items', 'processor']);
        return view('bills.show', compact('bill'));
    }

    public function payForm(Bill $bill)
    {
        $bill->load('visit.patient');
        return view('bills.pay', compact('bill'));
    }

    public function processPayment(Request $request, Bill $bill)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,transfer,bpjs',
            'discount' => 'nullable|numeric|min:0',
        ]);
        $discount = $validated['discount'] ?? 0;
        $final = $bill->total_amount - $discount;
        $bill->update([
            'status' => 'paid',
            'payment_method' => $validated['payment_method'],
            'discount' => $discount,
            'final_amount' => $final,
            'paid_at' => Carbon::now(),
            'processed_by' => auth()->id(),
        ]);
        return redirect()->route('bills.index')->with('success', 'Pembayaran berhasil dilakukan.');
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();
        return redirect()->route('bills.index')->with('success', 'Tagihan dihapus.');
    }
}
