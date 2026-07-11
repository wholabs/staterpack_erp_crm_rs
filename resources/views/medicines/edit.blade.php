@extends('layouts.app')
@section('title', 'Edit Obat')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Edit Obat</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('medicines.update', $medicine) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control" value="{{ old('code', $medicine->code) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $medicine->name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jenis</label>
                            <input type="text" name="type" class="form-control" value="{{ old('type', $medicine->type) }}" placeholder="Tablet, Kapsul, dll">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="unit" class="form-control" value="{{ old('unit', $medicine->unit) }}" placeholder="Strip, Botol">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Harga <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control" value="{{ old('price', $medicine->price) }}" required min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock', $medicine->stock) }}" required min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Min. Stok</label>
                            <input type="number" name="min_stock" class="form-control" value="{{ old('min_stock', $medicine->min_stock) }}" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="2">{{ old('description', $medicine->description) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                        <a href="{{ route('medicines.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
