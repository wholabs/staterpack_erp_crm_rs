@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Pembayaran Tagihan</h5></div>
            <div class="card-body">
                <div class="mb-3">
                    <p class="mb-1"><strong>Pasien:</strong> {{ $bill->visit?->patient?->name ?? 'Walk-in' }}</p>
                    <p class="mb-1"><strong>No. Tagihan:</strong> {{ $bill->bill_number }}</p>
                    <h4 class="text-primary mt-3">Rp {{ number_format($bill->total_amount,0,',','.') }}</h4>
                </div>
                <form method="POST" action="{{ route('bills.pay', $bill) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-select" required>
                            <option value="cash">Tunai</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="bpjs">BPJS</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Diskon</label>
                        <input type="number" name="discount" class="form-control" value="0" min="0">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i> Proses Bayar</button>
                        <a href="{{ route('bills.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
