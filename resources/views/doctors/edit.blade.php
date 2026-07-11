@extends('layouts.app')
@section('title', 'Edit Dokter')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Edit Dokter</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('doctors.update', $doctor) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NIP / No. Lisensi <span class="text-danger">*</span></label>
                            <input type="text" name="license_number" class="form-control" value="{{ old('license_number', $doctor->license_number) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $doctor->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Spesialisasi</label>
                            <input type="text" name="specialization" class="form-control" value="{{ old('specialization', $doctor->specialization) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $doctor->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $doctor->email) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kode SIP</label>
                            <input type="text" name="sip_number" class="form-control" value="{{ old('sip_number', $doctor->sip_number) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $doctor->address) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                        <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
