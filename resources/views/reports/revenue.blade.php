@extends('layouts.app')
@section('title', 'Laporan Pendapatan')
@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label">Dari</label><input type="date" name="start" class="form-control" value="{{ $start }}"></div>
            <div class="col-md-3"><label class="form-label">Sampai</label><input type="date" name="end" class="form-control" value="{{ $end }}"></div>
            <div class="col-md-3"><button type="submit" class="btn btn-primary">Filter</button></div>
        </form>
    </div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="card bg-success text-white"><div class="card-body"><h6>Total Pendapatan</h6><h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3></div></div></div>
    <div class="col-md-6"><div class="card bg-primary text-white"><div class="card-body"><h6>Jumlah Pembayaran</h6><h3>{{ $totalPaid }}</h3></div></div></div>
</div>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Pendapatan Harian</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Tanggal</th><th>Total</th></tr></thead>
                <tbody>
                @forelse($daily as $d)
                <tr><td>{{ $d->date }}</td><td>Rp {{ number_format($d->total, 0, ',', '.') }}</td></tr>
                @empty
                <tr><td colspan="2" class="text-center text-muted py-4">Tidak ada data</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
