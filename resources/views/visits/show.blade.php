@extends('layouts.app')
@section('title', 'Detail Kunjungan')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Kunjungan</h6>
                <h4 class="fw-bold">{{ $visit->visit_number }}</h4>
                <hr>
                <p class="mb-1"><strong>Pasien:</strong> {{ $visit->patient->name }}</p>
                <p class="mb-1"><strong>Dokter:</strong> {{ $visit->doctor->name }}</p>
                <p class="mb-1"><strong>Poli:</strong> {{ $visit->polyclinic->name }}</p>
                <p class="mb-1"><strong>Tanggal:</strong> {{ $visit->visit_date->format('d/m/Y') }}</p>
                <p class="mb-1"><strong>Tipe:</strong> <span class="badge bg-primary">{{ strtoupper($visit->type) }}</span></p>
                <p class="mb-0"><strong>Status:</strong>
                    @if($visit->status=='waiting')<span class="badge bg-warning">Menunggu</span>
                    @elseif($visit->status=='in_progress')<span class="badge bg-info">Proses</span>
                    @elseif($visit->status=='completed')<span class="badge bg-success">Selesai</span>
                    @else<span class="badge bg-secondary">Batal</span>@endif
                </p>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Keluhan & Detail</h5></div>
            <div class="card-body">
                <p><strong>Keluhan:</strong> {{ $visit->complaint }}</p>
                @if($visit->medicalRecord)
                <hr>
                <h6 class="fw-semibold">Rekam Medis</h6>
                <p class="mb-1"><strong>Diagnosis:</strong> {{ $visit->medicalRecord->diagnosis }}</p>
                <p class="mb-1"><strong>Tindakan:</strong> {{ $visit->medicalRecord->action }}</p>
                <p class="mb-1"><strong>Catatan:</strong> {{ $visit->medicalRecord->notes ?? '-' }}</p>
                @if($visit->medicalRecord->prescriptions->count())
                <h6 class="fw-semibold mt-3">Resep Obat</h6>
                <ul class="list-group list-group-flush">
                    @foreach($visit->medicalRecord->prescriptions as $p)
                    <li class="list-group-item px-0">{{ $p->medicine->name }} - {{ $p->quantity }} {{ $p->medicine->unit }} ({{ $p->instructions }})</li>
                    @endforeach
                </ul>
                @endif
                @else
                <p class="text-muted">Belum ada rekam medis</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
