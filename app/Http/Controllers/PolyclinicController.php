<?php

namespace App\Http\Controllers;

use App\Models\Polyclinic;
use Illuminate\Http\Request;

class PolyclinicController extends Controller
{
    public function index()
    {
        $polyclinics = Polyclinic::latest()->paginate(15);
        return view('polyclinics.index', compact('polyclinics'));
    }

    public function create()
    {
        return view('polyclinics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:polyclinics',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
        ]);
        Polyclinic::create($validated);
        return redirect()->route('polyclinics.index')->with('success', 'Poli berhasil ditambahkan.');
    }

    public function show(Polyclinic $polyclinic)
    {
        $polyclinic->load(['schedules.doctor', 'visits']);
        return view('polyclinics.show', compact('polyclinic'));
    }

    public function edit(Polyclinic $polyclinic)
    {
        return view('polyclinics.edit', compact('polyclinic'));
    }

    public function update(Request $request, Polyclinic $polyclinic)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:polyclinics,code,' . $polyclinic->id,
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
        ]);
        $polyclinic->update($validated);
        return redirect()->route('polyclinics.index')->with('success', 'Poli berhasil diperbarui.');
    }

    public function destroy(Polyclinic $polyclinic)
    {
        $polyclinic->delete();
        return redirect()->route('polyclinics.index')->with('success', 'Poli berhasil dihapus.');
    }
}
