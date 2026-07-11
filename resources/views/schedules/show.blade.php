@extends('layouts.app')
@section('title', 'Detail Jadwal')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Jadwal Dokter</h6>
                <h4 class="fw-bold">{{ ucfirst($schedule->day) }}</h4>
                <hr>
                <p class="mb-1"><strong>Dokter:</strong> {{ $schedule->doctor->name }}</p>
                <p class="mb-1"><strong>Poli:</strong> {{ $schedule->polyclinic->name }}</p>
                <p class="mb-1"><strong>Jam:</strong> {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</p>
                <p class="mb-1"><strong>Kuota:</strong> {{ $schedule->quota }}</p>
                <p class="mb-0"><strong>Status:</strong>
                    @if($schedule->is_active)<span class="badge bg-success">Aktif</span>
                    @else<span class="badge bg-secondary">Nonaktif</span>@endif
                </p>
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i> Edit</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold"><i class="bi bi-calendar-check me-2 text-primary"></i>Kunjungan</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>No.</th><th>Pasien</th><th>Tanggal</th><th>Antrian</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($schedule->visits as $v)
                            <tr>
                                <td><span class="fw-medium">{{ $v->visit_number }}</span></td>
                                <td>{{ $v->patient->name ?? '-' }}</td>
                                <td>{{ $v->visit_date->format('d/m/Y') }}</td>
                                <td>{{ $v->queue_number ?? '-' }}</td>
                                <td>
                                    @if($v->status=='waiting')<span class="badge bg-warning">Menunggu</span>
                                    @elseif($v->status=='in_progress')<span class="badge bg-info">Proses</span>
                                    @elseif($v->status=='completed')<span class="badge bg-success">Selesai</span>
                                    @else<span class="badge bg-secondary">Batal</span>@endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada kunjungan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
