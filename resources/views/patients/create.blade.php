@extends('layouts.app')
@section('title', 'Tambah Pasien')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Tambah Pasien Baru</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('patients.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                <option value="">Pilih</option>
                                <option value="male" {{ old('gender')=='male'?'selected':'' }}>Laki-laki</option>
                                <option value="female" {{ old('gender')=='female'?'selected':'' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Golongan Darah</label>
                            <select name="blood_type" class="form-select">
                                <option value="">Pilih</option>
                                <option value="A" {{ old('blood_type')=='A'?'selected':'' }}>A</option>
                                <option value="B" {{ old('blood_type')=='B'?'selected':'' }}>B</option>
                                <option value="AB" {{ old('blood_type')=='AB'?'selected':'' }}>AB</option>
                                <option value="O" {{ old('blood_type')=='O'?'selected':'' }}>O</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Pilih</option>
                                <option value="regular" {{ old('category')=='regular'?'selected':'' }}>Umum</option>
                                <option value="bpjs" {{ old('category')=='bpjs'?'selected':'' }}>BPJS</option>
                                <option value="vip" {{ old('category')=='vip'?'selected':'' }}>VIP</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alergi</label>
                            <input type="text" name="allergies" class="form-control" value="{{ old('allergies') }}" placeholder="Contoh: Penisilin, Debu">
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
