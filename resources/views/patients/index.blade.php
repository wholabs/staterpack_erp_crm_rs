@extends('layouts.app')
@section('title', 'Data Pasien')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold">Data Pasien</h5>
        <a href="{{ route('patients.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Pasien</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama/NIK/No.RM..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">Cari</button>
                </div>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>No.RM</th><th>Nama</th><th>NIK</th><th>Gender</th><th>Kategori</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($patients as $patient)
                <tr>
                    <td><span class="badge bg-primary">{{ $patient->medical_record_number }}</span></td>
                    <td class="fw-medium">{{ $patient->name }}</td>
                    <td>{{ $patient->nik ?? '-' }}</td>
                    <td>
                        @if($patient->gender == 'male')<span class="badge bg-info">Laki-laki</span>
                        @else<span class="badge bg-warning text-dark">Perempuan</span>@endif
                    </td>
                    <td>
                        @if($patient->category == 'bpjs')<span class="badge bg-success">BPJS</span>
                        @elseif($patient->category == 'vip')<span class="badge bg-danger">VIP</span>
                        @else<span class="badge bg-secondary">Umum</span>@endif
                    </td>
                    <td>
                        <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pasien ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data pasien</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $patients->links() }}
    </div>
</div>
@endsection
