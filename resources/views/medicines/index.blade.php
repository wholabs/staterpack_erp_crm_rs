@extends('layouts.app')
@section('title', 'Data Obat')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold">Data Obat</h5>
        <a href="{{ route('medicines.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Obat</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama/kode obat..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">Cari</button>
                </div>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Jenis</th><th>Harga</th><th>Stok</th><th>Min.Stok</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($medicines as $m)
                <tr>
                    <td><span class="badge bg-secondary">{{ $m->code }}</span></td>
                    <td class="fw-medium">{{ $m->name }}</td>
                    <td>{{ $m->type }} ({{ $m->unit }})</td>
                    <td>Rp {{ number_format($m->price,0,',','.') }}</td>
                    <td>
                        @if($m->is_low_stock)<span class="badge bg-danger">{{ $m->stock }}</span>
                        @else<span class="badge bg-success">{{ $m->stock }}</span>@endif
                    </td>
                    <td>{{ $m->min_stock }}</td>
                    <td>
                        <a href="{{ route('medicines.edit', $m) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('medicines.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus obat ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data obat</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $medicines->links() }}
    </div>
</div>
@endsection
