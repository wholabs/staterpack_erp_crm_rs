@extends('layouts.app')
@section('title', 'Laporan Obat')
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
@if($lowStock->count())
<div class="alert alert-warning"><i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Stok Menipis:</strong> {{ $lowStock->pluck('name')->implode(', ') }}</div>
@endif
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Penggunaan Obat</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Stok</th><th>Terjual</th><th>Harga</th></tr></thead>
                <tbody>
                @forelse($medicines as $m)
                <tr><td>{{ $m->code }}</td><td>{{ $m->name }}</td><td>{{ $m->stock }}</td><td>{{ $m->total_used ?? 0 }}</td><td>Rp {{ number_format($m->price, 0, ',', '.') }}</td></tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
