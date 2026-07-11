@extends('layouts.app')
@section('title', 'Detail Rekam Medis')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Rekam Medis - {{ $medicalRecord->visit->visit_number }}</h5></div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6"><label class="text-muted small">Pasien</label><p class="fw-medium">{{ $medicalRecord->visit->patient->name }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Dokter</label><p class="fw-medium">{{ $medicalRecord->doctor->name }}</p></div>
                </div>
                <div class="mb-3"><label class="text-muted small">Keluhan</label><p>{{ $medicalRecord->complaint }}</p></div>
                <div class="mb-3"><label class="text-muted small">Diagnosis</label><p>{{ $medicalRecord->diagnosis }}</p></div>
                <div class="mb-3"><label class="text-muted small">Tindakan</label><p>{{ $medicalRecord->action }}</p></div>
                @if($medicalRecord->notes)
                <div class="mb-3"><label class="text-muted small">Catatan</label><p>{{ $medicalRecord->notes }}</p></div>
                @endif
                <h6 class="fw-semibold mt-4">Resep Obat</h6>
                <ul class="list-group list-group-flush">
                    @forelse($medicalRecord->prescriptions as $p)
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <div><strong>{{ $p->medicine->name }}</strong><br><small>{{ $p->dosage }} - {{ $p->instructions }}</small></div>
                        <span>{{ $p->quantity }}x - Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                    </li>
                    @empty
                    <li class="list-group-item px-0 text-muted">Tidak ada resep</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
