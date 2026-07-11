@extends('layouts.app')
@section('title', 'Daftar Kunjungan')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Pendaftaran Kunjungan</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('visits.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Pasien <span class="text-danger">*</span></label>
                            <select name="patient_id" class="form-select" required>
                                <option value="">Pilih Pasien</option>
                                @foreach($patients as $id => $name)
                                <option value="{{ $id }}" {{ old('patient_id')==$id?'selected':'' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jadwal Dokter <span class="text-danger">*</span></label>
                            <select name="schedule_id" class="form-select" required>
                                <option value="">Pilih Jadwal</option>
                                @foreach($schedules as $sched)
                                <option value="{{ $sched->id }}" {{ old('schedule_id')==$sched->id?'selected':'' }}>
                                    {{ $sched->doctor->name }} - {{ $sched->polyclinic->name }} ({{ ucfirst($sched->day) }} {{ \Carbon\Carbon::parse($sched->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($sched->end_time)->format('H:i') }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Kunjungan <span class="text-danger">*</span></label>
                            <input type="date" name="visit_date" class="form-control" value="{{ old('visit_date', now()->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipe <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="regular" {{ old('type')=='regular'?'selected':'' }}>Umum</option>
                                <option value="bpjs" {{ old('type')=='bpjs'?'selected':'' }}>BPJS</option>
                                <option value="vip" {{ old('type')=='vip'?'selected':'' }}>VIP</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Keluhan <span class="text-danger">*</span></label>
                            <textarea name="complaint" class="form-control" rows="3" required>{{ old('complaint') }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Daftar</button>
                        <a href="{{ route('visits.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
