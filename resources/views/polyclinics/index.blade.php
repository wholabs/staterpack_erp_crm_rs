@extends('layouts.app')
@section('title', 'Data Poliklinik')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold">Data Poliklinik</h5>
        <a href="{{ route('polyclinics.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Poliklinik</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Lokasi</th><th>Telepon</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($polyclinics as $p)
                <tr>
                    <td><span class="badge bg-secondary">{{ $p->code }}</span></td>
                    <td class="fw-medium">{{ $p->name }}</td>
                    <td>{{ $p->location ?? '-' }}</td>
                    <td>{{ $p->phone ?? '-' }}</td>
                    <td>
                        <a href="{{ route('polyclinics.edit', $p) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('polyclinics.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus poliklinik ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
