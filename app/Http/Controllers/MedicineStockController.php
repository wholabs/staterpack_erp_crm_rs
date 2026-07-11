<?php

namespace App\Http\Controllers;

use App\Models\MedicineStock;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineStockController extends Controller
{
    public function index(Request $request)
    {
        $query = MedicineStock::with(['medicine', 'creator'])->latest();
        if ($request->filled('medicine_id')) $query->where('medicine_id', $request->medicine_id);
        $stocks = $query->paginate(15)->withQueryString();
        $medicines = Medicine::pluck('name', 'id');
        return view('medicine-stocks.index', compact('stocks', 'medicines'));
    }

    public function create()
    {
        $medicines = Medicine::pluck('name', 'id');
        return view('medicine-stocks.create', compact('medicines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);
        $validated['created_by'] = auth()->id();
        MedicineStock::create($validated);
        $medicine = Medicine::find($validated['medicine_id']);
        if ($validated['type'] === 'in') {
            $medicine->increment('stock', $validated['quantity']);
        } else {
            $medicine->decrement('stock', $validated['quantity']);
        }
        return redirect()->route('medicine-stocks.index')->with('success', 'Mutasi stok berhasil dicatat.');
    }
}
