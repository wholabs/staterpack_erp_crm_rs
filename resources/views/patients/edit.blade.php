@extends('layouts.app')
@section('title', 'Edit Pasien')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Edit Pasien</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('patients.update', $patient) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $patient->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" class="form-control" value="{{ old('nik', $patient->nik) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $patient->birth_date?->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select" required>
                                <option value="male" {{ old('gender', $patient->gender)=='male'?'selected':'' }}>Laki-laki</option>
                                <option value="female" {{ old('gender', $patient->gender)=='female'?'selected':'' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $patient->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $patient->email) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Golongan Darah</label>
                            <select name="blood_type" class="form-select">
                                <option value="">Pilih</option>
                                @foreach(['A','B','AB','O'] as $bt)
                                <option value="{{ $bt }}" {{ old('blood_type', $patient->blood_type)==$bt?'selected':'' }}>{{ $bt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="regular" {{ old('category', $patient->category)=='regular'?'selected':'' }}>Umum</option>
                                <option value="bpjs" {{ old('category', $patient->category)=='bpjs'?'selected':'' }}>BPJS</option>
                                <option value="vip" {{ old('category', $patient->category)=='vip'?'selected':'' }}>VIP</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $patient->address) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alergi</label>
                            <input type="text" name="allergies" class="form-control" value="{{ old('allergies', $patient->allergies) }}">
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                        <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
