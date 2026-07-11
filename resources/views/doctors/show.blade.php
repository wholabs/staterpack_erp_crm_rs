@extends('layouts.app')
@section('title', 'Detail Dokter')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px">
                    <i class="bi bi-person-badge-fill display-5 text-primary"></i>
                </div>
                <h5 class="fw-bold">{{ $doctor->name }}</h5>
                <p class="text-muted mb-1">{{ $doctor->specialization ?? '-' }}</p>
                <span class="badge bg-info">{{ $doctor->license_number }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Informasi Dokter</h5></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="text-muted small">NIP / No. Lisensi</label><p class="fw-medium">{{ $doctor->license_number }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Kode SIP</label><p class="fw-medium">{{ $doctor->sip_number ?? '-' }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Telepon</label><p class="fw-medium">{{ $doctor->phone ?? '-' }}</p></div>
                    <div class="col-md-6"><label class="text-muted small">Email</label><p class="fw-medium">{{ $doctor->email ?? '-' }}</p></div>
                    <div class="col-12"><label class="text-muted small">Alamat</label><p class="fw-medium">{{ $doctor->address ?? '-' }}</p></div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i> Edit</a>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold"><i class="bi bi-clock me-2 text-primary"></i>Jadwal Praktek</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Hari</th><th>Poli</th><th>Jam</th><th>Kuota</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($doctor->schedules as $s)
                            <tr>
                                <td><span class="fw-medium">{{ ucfirst($s->day) }}</span></td>
                                <td>{{ $s->polyclinic->name ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}</td>
                                <td>{{ $s->quota }}</td>
                                <td>@if($s->is_active)<span class="badge bg-success">Aktif</span>@else<span class="badge bg-secondary">Nonaktif</span>@endif</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada jadwal</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold"><i class="bi bi-calendar-check me-2 text-primary"></i>Kunjungan Terakhir</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>No.</th><th>Pasien</th><th>Tanggal</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($doctor->visits->take(5) as $v)
                            <tr>
                                <td><span class="fw-medium">{{ $v->visit_number }}</span></td>
                                <td>{{ $v->patient->name }}</td>
                                <td>{{ $v->visit_date->format('d/m/Y') }}</td>
                                <td>
                                    @if($v->status=='waiting')<span class="badge bg-warning">Menunggu</span>
                                    @elseif($v->status=='in_progress')<span class="badge bg-info">Proses</span>
                                    @elseif($v->status=='completed')<span class="badge bg-success">Selesai</span>
                                    @else<span class="badge bg-secondary">Batal</span>@endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada kunjungan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
