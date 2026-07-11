@extends('layouts.app')
@section('title', 'Detail Ulasan')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Detail Ulasan</h5></div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6"><label class="text-muted small">Pasien</label><p class="fw-medium">{{ $feedback->patient->name ?? '-' }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Kunjungan</label><p class="fw-medium">{{ $feedback->visit->visit_number ?? '-' }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Rating</label>
                        <p class="text-warning fs-5">
                            @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= $feedback->rating ? '-fill' : '' }}"></i>
                            @endfor
                        </p>
                    </div>
                    <div class="col-md-6"><label class="text-muted small">Tanggal</label><p class="fw-medium">{{ $feedback->created_at->format('d/m/Y H:i') }}</p></div>
                </div>
                <div class="mb-3"><label class="text-muted small">Ulasan</label><p>{{ $feedback->message ?? 'Tidak ada ulasan' }}</p></div>
                <a href="{{ route('feedbacks.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
