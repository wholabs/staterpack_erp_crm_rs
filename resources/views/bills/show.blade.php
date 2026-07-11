@extends('layouts.app')
@section('title', 'Detail Tagihan')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Tagihan - {{ $bill->bill_number }}</h5>
                <span class="badge bg-{{ $bill->status=='paid'?'success':'warning' }}">
                    {{ $bill->status=='paid'?'Lunas':'Belum Lunas' }}
                </span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    @if($bill->visit)
                    <div class="col-md-6"><label class="text-muted small">Pasien</label><p class="fw-medium">{{ $bill->visit->patient->name }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Kunjungan</label><p class="fw-medium">{{ $bill->visit->visit_number }}</p></div>
                    @else
                    <div class="col-md-6"><label class="text-muted small">Tipe</label><p class="fw-medium">Pembelian Obat</p></div>
                    @endif
                    <div class="col-md-6"><label class="text-muted small">Tanggal</label><p class="fw-medium">{{ $bill->created_at->format('d/m/Y') }}</p></div>
                </div>
                <h6 class="fw-semibold">Rincian</h6>
                <ul class="list-group list-group-flush mb-3">
                    @foreach($bill->items as $item)
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span>{{ $item->description }} ({{ $item->quantity }}x)</span>
                        <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </li>
                    @endforeach
                    <li class="list-group-item px-0 d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span>Rp {{ number_format($bill->total_amount, 0, ',', '.') }}</span>
                    </li>
                    @if($bill->status=='paid')
                    <li class="list-group-item px-0 d-flex justify-content-between text-success fw-bold">
                        <span>Diskon</span>
                        <span>Rp {{ number_format($bill->discount ?? 0, 0, ',', '.') }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between fw-bold fs-5">
                        <span>Total Bayar</span>
                        <span>Rp {{ number_format($bill->final_amount, 0, ',', '.') }}</span>
                    </li>
                    <li class="list-group-item px-0 text-muted small">
                        Metode: {{ ucfirst($bill->payment_method) }} | Tanggal Bayar: {{ $bill->paid_at?->format('d/m/Y H:i') }}
                    </li>
                    @endif
                </ul>
                @if($bill->status!='paid')
                <a href="{{ route('bills.pay-form', $bill) }}" class="btn btn-success"><i class="bi bi-credit-card me-1"></i> Bayar Sekarang</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
