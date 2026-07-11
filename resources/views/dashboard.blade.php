@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card border-start border-4 border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Pasien Hari Ini</h6>
                        <h3 class="mb-0 fw-bold">{{ $todayVisits }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3"><i class="bi bi-people-fill fs-4 text-primary"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-start border-4 border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Pendapatan Hari Ini</h6>
                        <h3 class="mb-0 fw-bold">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3"><i class="bi bi-cash-stack fs-4 text-success"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-start border-4 border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Stok Menipis</h6>
                        <h3 class="mb-0 fw-bold">{{ $lowStockMedicines }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3"><i class="bi bi-capsule fs-4 text-warning"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-start border-4 border-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase small mb-1">Tagihan Pending</h6>
                        <h3 class="mb-0 fw-bold">{{ $pendingBills }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3"><i class="bi bi-receipt fs-4 text-danger"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Kunjungan Terbaru</h5>
                <a href="{{ route('visits.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>No. Kunjungan</th><th>Pasien</th><th>Dokter</th><th>Poli</th><th>Status</th><th>Tanggal</th></tr></thead>
                        <tbody>
                        @forelse($recentVisits as $visit)
                        <tr>
                            <td><span class="fw-medium">{{ $visit->visit_number }}</span></td>
                            <td>{{ $visit->patient->name }}</td>
                            <td>{{ $visit->doctor->name }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $visit->polyclinic->name }}</span></td>
                            <td>
                                @if($visit->status == 'waiting')<span class="badge bg-warning">Menunggu</span>
                                @elseif($visit->status == 'in_progress')<span class="badge bg-info">Proses</span>
                                @elseif($visit->status == 'completed')<span class="badge bg-success">Selesai</span>
                                @else<span class="badge bg-secondary">Batal</span>@endif
                            </td>
                            <td>{{ $visit->visit_date->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada kunjungan</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-calendar-event me-2 text-primary"></i>Jadwal Dokter Hari Ini</h5>
            </div>
            <div class="card-body">
                @forelse($todaySchedules as $schedule)
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3"><i class="bi bi-person-badge text-primary"></i></div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-semibold">{{ $schedule->doctor->name }}</h6>
                        <small class="text-muted">{{ $schedule->polyclinic->name }} &bull; {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</small>
                    </div>
                    <span class="badge bg-light text-dark border">Kuota {{ $schedule->quota }}</span>
                </div>
                @empty
                <p class="text-muted text-center py-3">Tidak ada jadwal hari ini</p>
                @endforelse
            </div>
        </div>
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-bell me-2 text-warning"></i>Reminder Kontrol</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3"><i class="bi bi-calendar-check text-warning"></i></div>
                    <div>
                        <h6 class="mb-0 fw-semibold">{{ $todayFollowUps }} Pasien</h6>
                        <small class="text-muted">Jadwal kontrol ulang hari ini</small>
                    </div>
                    <a href="{{ route('follow-ups.index') }}" class="btn btn-sm btn-outline-warning ms-auto">Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
