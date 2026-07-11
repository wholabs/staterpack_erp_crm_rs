@extends('layouts.app')
@section('title', 'Edit Jadwal')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Edit Jadwal</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('schedules.update', $schedule) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Dokter <span class="text-danger">*</span></label>
                            <select name="doctor_id" class="form-select" required>
                                @foreach($doctors as $id=>$name)
                                <option value="{{ $id }}" {{ old('doctor_id', $schedule->doctor_id)==$id?'selected':'' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Poliklinik <span class="text-danger">*</span></label>
                            <select name="polyclinic_id" class="form-select" required>
                                @foreach($polyclinics as $id=>$name)
                                <option value="{{ $id }}" {{ old('polyclinic_id', $schedule->polyclinic_id)==$id?'selected':'' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hari <span class="text-danger">*</span></label>
                            <select name="day" class="form-select" required>
                                @foreach(['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $d)
                                <option value="{{ $d }}" {{ old('day', $schedule->day)==$d?'selected':'' }}>{{ ucfirst($d) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Mulai</label>
                            <input type="time" name="start_time" class="form-control" value="{{ old('start_time', \Carbon\Carbon::parse($schedule->start_time)->format('H:i')) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Selesai</label>
                            <input type="time" name="end_time" class="form-control" value="{{ old('end_time', \Carbon\Carbon::parse($schedule->end_time)->format('H:i')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kuota</label>
                            <input type="number" name="quota" class="form-control" value="{{ old('quota', $schedule->quota) }}" min="1">
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                        <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
