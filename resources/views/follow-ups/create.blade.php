@extends('layouts.app')
@section('title', 'Tambah Follow Up')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Jadwalkan Follow Up</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('follow-ups.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Pasien <span class="text-danger">*</span></label>
                            <select name="patient_id" class="form-select" required>
                                <option value="">Pilih</option>
                                @foreach($patients as $id=>$name)
                                <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Dokter <span class="text-danger">*</span></label>
                            <select name="doctor_id" class="form-select" required>
                                <option value="">Pilih</option>
                                @foreach($doctors as $id=>$name)
                                <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kunjungan (Opsional)</label>
                            <select name="visit_id" class="form-select">
                                <option value="">Pilih</option>
                                @foreach($visits as $id=>$visit)
                                <option value="{{ $id }}">{{ $visit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Follow Up <span class="text-danger">*</span></label>
                            <input type="date" name="follow_up_date" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Instruksi atau catatan untuk pasien..."></textarea>
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Jadwalkan</button>
                        <a href="{{ route('follow-ups.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
