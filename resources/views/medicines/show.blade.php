@extends('layouts.app')
@section('title', 'Detail Obat')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px">
                    <i class="bi bi-capsule display-5 text-primary"></i>
                </div>
                <h5 class="fw-bold">{{ $medicine->name }}</h5>
                <span class="badge bg-secondary">{{ $medicine->code }}</span>
                @if($medicine->is_low_stock)<span class="badge bg-danger ms-1">Stok Menipis</span>@endif
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Informasi Obat</h5></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4"><label class="text-muted small">Kode</label><p class="fw-medium">{{ $medicine->code }}</p></div>
                    <div class="col-md-4"><label class="text-muted small">Jenis</label><p class="fw-medium">{{ $medicine->type }}</p></div>
                    <div class="col-md-4"><label class="text-muted small">Satuan</label><p class="fw-medium">{{ $medicine->unit }}</p></div>
                    <div class="col-md-4"><label class="text-muted small">Harga</label><p class="fw-medium">Rp {{ number_format($medicine->price, 0, ',', '.') }}</p></div>
                    <div class="col-md-4"><label class="text-muted small">Stok Saat Ini</label>
                        <p class="fw-medium @if($medicine->is_low_stock) text-danger @endif">{{ $medicine->stock }}</p>
                    </div>
                    <div class="col-md-4"><label class="text-muted small">Min. Stok</label><p class="fw-medium">{{ $medicine->min_stock }}</p></div>
                    <div class="col-12"><label class="text-muted small">Deskripsi</label><p class="fw-medium">{{ $medicine->description ?? '-' }}</p></div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('medicines.edit', $medicine) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i> Edit</a>
                    <a href="{{ route('medicine-stocks.create') }}" class="btn btn-success"><i class="bi bi-plus-circle me-1"></i> Tambah Stok</a>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold"><i class="bi bi-arrow-left-right me-2 text-primary"></i>Mutasi Stok</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Tanggal</th><th>Tipe</th><th>Jumlah</th><th>Keterangan</th></tr></thead>
                        <tbody>
                            @forelse($medicine->stocks as $s)
                            <tr>
                                <td>{{ $s->date->format('d/m/Y') }}</td>
                                <td>@if($s->type=='in')<span class="badge bg-success">Masuk</span>@else<span class="badge bg-danger">Keluar</span>@endif</td>
                                <td>{{ $s->quantity }}</td>
                                <td>{{ $s->description ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada mutasi stok</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold"><i class="bi bi-file-text me-2 text-primary"></i>Resep Terkait</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>No. Resep</th><th>Pasien</th><th>Jumlah</th><th>Tanggal</th></tr></thead>
                        <tbody>
                            @forelse($medicine->prescriptions as $p)
                            <tr>
                                <td><span class="fw-medium">#{{ $p->id }}</span></td>
                                <td>{{ $p->medicalRecord->visit->patient->name ?? '-' }}</td>
                                <td>{{ $p->quantity }}</td>
                                <td>{{ $p->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Belum diresepkan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
