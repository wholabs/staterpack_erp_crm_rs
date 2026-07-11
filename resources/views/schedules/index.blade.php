@extends('layouts.app')
@section('title', 'Jadwal Dokter')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold">Jadwal Dokter</h5>
        <a href="{{ route('schedules.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Jadwal</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Dokter</th><th>Poli</th><th>Hari</th><th>Jam</th><th>Kuota</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($schedules as $s)
                <tr>
                    <td class="fw-medium">{{ $s->doctor->name }}</td>
                    <td>{{ $s->polyclinic->name }}</td>
                    <td>{{ ucfirst($s->day) }}</td>
                    <td>{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}</td>
                    <td>{{ $s->quota }}</td>
                    <td>
                        <a href="{{ route('schedules.edit', $s) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('schedules.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada jadwal</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
