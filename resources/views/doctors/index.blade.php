@extends('layouts.app')
@section('title', 'Data Dokter')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold">Data Dokter</h5>
        <a href="{{ route('doctors.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Dokter</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>NIP</th><th>Nama</th><th>Spesialisasi</th><th>Telepon</th><th>Email</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($doctors as $d)
                <tr>
                    <td><span class="badge bg-secondary">{{ $d->nip }}</span></td>
                    <td class="fw-medium">{{ $d->name }}</td>
                    <td>{{ $d->specialization ?? '-' }}</td>
                    <td>{{ $d->phone ?? '-' }}</td>
                    <td>{{ $d->email ?? '-' }}</td>
                    <td>
                        <a href="{{ route('doctors.edit', $d) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('doctors.destroy', $d) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus dokter ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data dokter</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
