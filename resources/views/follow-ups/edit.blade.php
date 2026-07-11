@extends('layouts.app')
@section('title', 'Edit Follow Up')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Edit Follow Up</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('follow-ups.update', $followUp) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Pasien <span class="text-danger">*</span></label>
                            <select name="patient_id" class="form-select" required>
                                @foreach($patients as $id=>$name)
                                <option value="{{ $id }}" {{ old('patient_id', $followUp->patient_id)==$id?'selected':'' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Dokter <span class="text-danger">*</span></label>
                            <select name="doctor_id" class="form-select" required>
                                @foreach($doctors as $id=>$name)
                                <option value="{{ $id }}" {{ old('doctor_id', $followUp->doctor_id)==$id?'selected':'' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Follow Up <span class="text-danger">*</span></label>
                            <input type="date" name="follow_up_date" class="form-control" value="{{ old('follow_up_date', $followUp->follow_up_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="pending" {{ old('status', $followUp->status)=='pending'?'selected':'' }}>Pending</option>
                                <option value="completed" {{ old('status', $followUp->status)=='completed'?'selected':'' }}>Selesai</option>
                                <option value="cancelled" {{ old('status', $followUp->status)=='cancelled'?'selected':'' }}>Batal</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes', $followUp->notes) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                        <a href="{{ route('follow-ups.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
