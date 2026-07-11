@extends('layouts.app')
@section('title', 'Data Kunjungan')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold">Data Kunjungan</h5>
        <a href="{{ route('visits.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Daftar Kunjungan</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="waiting" {{ request('status')=='waiting'?'selected':'' }}>Menunggu</option>
                    <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>Proses</option>
                    <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Selesai</option>
                    <option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>Batal</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100" type="submit">Filter</button>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>No. Kunjungan</th><th>Pasien</th><th>Dokter</th><th>Poli</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($visits as $visit)
                <tr>
                    <td><span class="fw-medium">{{ $visit->visit_number }}</span></td>
                    <td>{{ $visit->patient->name }}</td>
                    <td>{{ $visit->doctor->name }}</td>
                    <td><span class="badge bg-light text-dark border">{{ $visit->polyclinic->name }}</span></td>
                    <td>{{ $visit->visit_date->format('d/m/Y') }}</td>
                    <td>
                        @if($visit->status=='waiting')<span class="badge bg-warning">Menunggu</span>
                        @elseif($visit->status=='in_progress')<span class="badge bg-info">Proses</span>
                        @elseif($visit->status=='completed')<span class="badge bg-success">Selesai</span>
                        @else<span class="badge bg-secondary">Batal</span>@endif
                    </td>
                    <td>
                        <a href="{{ route('visits.show', $visit) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        @if($visit->status=='waiting')
                        <form method="POST" action="{{ route('visits.update-status', $visit) }}" class="d-inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="in_progress">
                            <button class="btn btn-sm btn-outline-info" title="Mulai"><i class="bi bi-play-fill"></i></button>
                        </form>
                        @elseif($visit->status=='in_progress')
                        <a href="{{ route('medical-records.create', $visit) }}" class="btn btn-sm btn-outline-success" title="Rekam Medis"><i class="bi bi-file-medical"></i></a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada kunjungan</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $visits->links() }}
    </div>
</div>
@endsection
