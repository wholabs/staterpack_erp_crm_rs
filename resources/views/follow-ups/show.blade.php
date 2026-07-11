@extends('layouts.app')
@section('title', 'Detail Follow Up')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Detail Follow Up</h5>
                <span class="badge bg-{{ $followUp->status=='completed'?'success':($followUp->status=='cancelled'?'danger':'warning') }}">{{ ucfirst($followUp->status) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6"><label class="text-muted small">Pasien</label><p class="fw-medium">{{ $followUp->patient->name }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Dokter</label><p class="fw-medium">{{ $followUp->doctor->name }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Tanggal Follow Up</label><p class="fw-medium">{{ $followUp->follow_up_date->format('d/m/Y') }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Dijadwalkan Oleh</label><p class="fw-medium">{{ $followUp->staff->name ?? '-' }}</p></div>
                </div>
                @if($followUp->notes)
                <div class="mb-3"><label class="text-muted small">Catatan</label><p>{{ $followUp->notes }}</p></div>
                @endif
                <div class="d-flex gap-2">
                    <a href="{{ route('follow-ups.edit', $followUp) }}" class="btn btn-sm btn-primary">Edit</a>
                    <a href="{{ route('follow-ups.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
