@extends('layouts.app')
@section('title', 'Detail Pasien')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px">
                    <i class="bi bi-person-fill display-5 text-primary"></i>
                </div>
                <h5 class="fw-bold">{{ $patient->name }}</h5>
                <p class="text-muted mb-1">{{ $patient->medical_record_number }}</p>
                <span class="badge bg-{{ $patient->category=='bpjs'?'success':($patient->category=='vip'?'danger':'secondary') }}">
                    {{ strtoupper($patient->category) }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Informasi Pasien</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="text-muted small">NIK</label><p class="fw-medium">{{ $patient->nik ?? '-' }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Tanggal Lahir</label><p class="fw-medium">{{ $patient->birth_date?->format('d/m/Y') ?? '-' }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Jenis Kelamin</label><p class="fw-medium">{{ $patient->gender=='male'?'Laki-laki':'Perempuan' }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Golongan Darah</label><p class="fw-medium">{{ $patient->blood_type ?? '-' }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Telepon</label><p class="fw-medium">{{ $patient->phone ?? '-' }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Email</label><p class="fw-medium">{{ $patient->email ?? '-' }}</p></div>
                    <div class="col-12"><label class="text-muted small">Alamat</label><p class="fw-medium">{{ $patient->address ?? '-' }}</p></div>
                    <div class="col-12"><label class="text-muted small">Alergi</label><p class="fw-medium">{{ $patient->allergies ?? '-' }}</p></div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('patients.edit', $patient) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i> Edit</a>
                    <a href="{{ route('patients.history', $patient) }}" class="btn btn-info"><i class="bi bi-clock-history me-1"></i> Riwayat</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
