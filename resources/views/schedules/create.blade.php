@extends('layouts.app')
@section('title', 'Tambah Jadwal')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Tambah Jadwal Dokter</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('schedules.store') }}">
                    @csrf
                    <div class="row g-3">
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
                            <label class="form-label">Poliklinik <span class="text-danger">*</span></label>
                            <select name="polyclinic_id" class="form-select" required>
                                <option value="">Pilih</option>
                                @foreach($polyclinics as $id=>$name)
                                <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hari <span class="text-danger">*</span></label>
                            <select name="day" class="form-select" required>
                                @foreach(['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $d)
                                <option value="{{ $d }}">{{ ucfirst($d) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Mulai</label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Selesai</label>
                            <input type="time" name="end_time" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kuota</label>
                            <input type="number" name="quota" class="form-control" value="20" min="1">
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
