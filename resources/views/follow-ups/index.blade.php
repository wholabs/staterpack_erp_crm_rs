@extends('layouts.app')
@section('title', 'Follow Up')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold">Follow Up Pasien</h5>
        <a href="{{ route('follow-ups.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Jadwalkan</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Pasien</th><th>Dokter</th><th>Tanggal</th><th>Catatan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($followUps as $fu)
                <tr>
                    <td>{{ $fu->patient->name }}</td>
                    <td>{{ $fu->doctor->name }}</td>
                    <td>{{ $fu->follow_up_date->format('d/m/Y') }}</td>
                    <td>{{ Str::limit($fu->notes, 40) }}</td>
                    <td>
                        @if($fu->status=='pending')<span class="badge bg-warning">Pending</span>
                        @elseif($fu->status=='completed')<span class="badge bg-success">Selesai</span>
                        @else<span class="badge bg-secondary">Batal</span>@endif
                    </td>
                    <td>
                        <a href="{{ route('follow-ups.edit', $fu) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada jadwal follow up</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $followUps->links() }}
    </div>
</div>
@endsection
