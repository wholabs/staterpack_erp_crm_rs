@extends('layouts.app')
@section('title', 'Laporan Kunjungan')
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
    <div class="col-md-4">
        <div class="card bg-primary text-white"><div class="card-body"><h6>Total Kunjungan</h6><h3>{{ $visits->count() }}</h3></div></div>
    </div>
    @foreach($byStatus as $s)
    <div class="col-md-4">
        <div class="card bg-{{ $s->status=='completed'?'success':($s->status=='waiting'?'warning':'info') }}">
            <div class="card-body"><h6>{{ ucfirst($s->status) }}</h6><h3>{{ $s->total }}</h3></div>
        </div>
    </div>
    @endforeach
</div>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Detail Kunjungan</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>No</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th><th>Poli</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($visits as $v)
                <tr><td>{{ $loop->iteration }}</td><td>{{ $v->visit_date->format('d/m/Y') }}</td><td>{{ $v->patient->name }}</td><td>{{ $v->doctor->name }}</td><td>{{ $v->polyclinic->name }}</td><td><span class="badge bg-secondary">{{ $v->status }}</span></td></tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
