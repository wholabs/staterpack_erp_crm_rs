@extends('layouts.app')
@section('title', 'Kritik & Saran')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom py-3"><h5 class="mb-0 fw-semibold">Kritik & Saran Pasien</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Pasien</th><th>Kunjungan</th><th>Rating</th><th>Komentar</th><th>Tanggal</th></tr></thead>
                <tbody>
                @forelse($feedbacks as $f)
                <tr>
                    <td>{{ $f->patient->name }}</td>
                    <td>{{ $f->visit->visit_number ?? '-' }}</td>
                    <td>@for($i=0;$i<5;$i++)<i class="bi bi-star{{ $i<$f->rating?'-fill text-warning':'' }}"></i>@endfor</td>
                    <td>{{ Str::limit($f->message, 50) }}</td>
                    <td>{{ $f->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada feedback</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $feedbacks->links() }}
    </div>
</div>
@endsection
