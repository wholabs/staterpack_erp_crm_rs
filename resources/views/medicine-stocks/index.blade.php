@extends('layouts.app')
@section('title', 'Stok Obat')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold">Riwayat Stok Obat</h5>
        <a href="{{ route('medicine-stocks.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Stok</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Tanggal</th><th>Obat</th><th>Tipe</th><th>Jumlah</th><th>Keterangan</th></tr></thead>
                <tbody>
                @forelse($stocks as $s)
                <tr>
                    <td>{{ $s->date->format('d/m/Y') }}</td>
                    <td>{{ $s->medicine->name }}</td>
                    <td><span class="badge bg-{{ $s->type=='in'?'success':'danger' }}">{{ $s->type=='in'?'Masuk':'Keluar' }}</span></td>
                    <td>{{ $s->quantity }}</td>
                    <td>{{ $s->notes ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $stocks->links() }}
    </div>
</div>
@endsection
