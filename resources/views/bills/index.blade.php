@extends('layouts.app')
@section('title', 'Kasir / Billing')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold">Tagihan Pasien</h5>
        <a href="{{ route('bills.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Transaksi Baru</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="status" class="form-select"><option value="">Semua Status</option>
                    <option value="paid" {{ request('status')=='paid'?'selected':'' }}>Lunas</option>
                    <option value="unpaid" {{ request('status')=='unpaid'?'selected':'' }}>Belum Bayar</option>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-outline-secondary w-100" type="submit">Filter</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>No.Tagihan</th><th>Pasien</th><th>Total</th><th>Diskon</th><th>Final</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($bills as $b)
                <tr>
                    <td><span class="fw-medium">{{ $b->bill_number }}</span></td>
                    <td>{{ $b->visit?->patient?->name ?? 'Walk-in' }}</td>
                    <td>Rp {{ number_format($b->total_amount,0,',','.') }}</td>
                    <td>Rp {{ number_format($b->discount,0,',','.') }}</td>
                    <td class="fw-bold">Rp {{ number_format($b->final_amount,0,',','.') }}</td>
                    <td>@if($b->status=='paid')<span class="badge bg-success">Lunas</span>@else<span class="badge bg-warning">Belum</span>@endif</td>
                    <td>
                        <a href="{{ route('bills.show', $b) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        @if($b->status=='unpaid')
                        <a href="{{ route('bills.pay-form', $b) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-cash"></i> Bayar</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada tagihan</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $bills->links() }}
    </div>
</div>
@endsection
