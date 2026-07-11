@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 text-center p-4">
            <i class="bi bi-people-fill display-4 text-primary mb-3"></i>
            <h5>Laporan Kunjungan</h5>
            <p class="text-muted small">Statistik kunjungan pasien per periode</p>
            <a href="{{ route('reports.visits') }}" class="btn btn-outline-primary mt-auto">Lihat</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 text-center p-4">
            <i class="bi bi-cash-stack display-4 text-success mb-3"></i>
            <h5>Laporan Pendapatan</h5>
            <p class="text-muted small">Pendapatan dari tagihan yang sudah dibayar</p>
            <a href="{{ route('reports.revenue') }}" class="btn btn-outline-success mt-auto">Lihat</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 text-center p-4">
            <i class="bi bi-capsule display-4 text-warning mb-3"></i>
            <h5>Laporan Obat</h5>
            <p class="text-muted small">Penggunaan obat dan stok menipis</p>
            <a href="{{ route('reports.medicines') }}" class="btn btn-outline-warning mt-auto">Lihat</a>
        </div>
    </div>
</div>
@endsection
