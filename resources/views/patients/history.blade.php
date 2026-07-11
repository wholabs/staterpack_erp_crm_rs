@extends('layouts.app')
@section('title', 'Riwayat Pasien')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold">Riwayat Kesehatan - {{ $patient->name }}</h5>
        <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        @forelse($patient->medicalRecords as $mr)
        <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="fw-semibold">{{ $mr->visit->visit_number ?? 'Kunjungan' }} - {{ $mr->created_at->format('d/m/Y') }}</div>
                    <small class="text-muted">Dokter: {{ $mr->doctor->name }}</small>
                </div>
                <a href="{{ route('medical-records.show', $mr) }}" class="btn btn-sm btn-primary">Lihat</a>
            </div>
            <p class="mb-1"><strong>Keluhan:</strong> {{ $mr->complaint }}</p>
            <p class="mb-1"><strong>Diagnosis:</strong> {{ $mr->diagnosis }}</p>
            <p class="mb-1"><strong>Tindakan:</strong> {{ $mr->action }}</p>
            @if($mr->prescriptions->count())
            <div class="mt-2">
                <strong>Resep:</strong>
                <ul class="mb-0">
                    @foreach($mr->prescriptions as $r)
                    <li>{{ $r->medicine->name }} ({{ $r->quantity }}x) - {{ $r->dosage }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
        @empty
        <p class="text-muted text-center py-4">Tidak ada riwayat rekam medis</p>
        @endforelse
    </div>
</div>
@endsection
