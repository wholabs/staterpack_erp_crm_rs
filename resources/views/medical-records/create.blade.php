@extends('layouts.app')
@section('title', 'Tambah Rekam Medis')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3"><h5 class="mb-0 fw-semibold">Rekam Medis - {{ $visit->patient->name }} ({{ $visit->visit_number }})</h5></div>
            <div class="card-body">
                <div class="row g-3 mb-3 text-muted small">
                    <div class="col-auto"><strong>Dokter:</strong> {{ $visit->doctor->name }}</div>
                    <div class="col-auto"><strong>Poli:</strong> {{ $visit->polyclinic->name }}</div>
                    <div class="col-auto"><strong>Tanggal:</strong> {{ $visit->visit_date->format('d/m/Y') }}</div>
                </div>
                <form method="POST" action="{{ route('medical-records.store', $visit) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Keluhan <span class="text-danger">*</span></label>
                            <textarea name="complaint" class="form-control" rows="2" required>{{ old('complaint') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Diagnosis <span class="text-danger">*</span></label>
                            <input type="text" name="diagnosis" class="form-control" required value="{{ old('diagnosis') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tindakan <span class="text-danger">*</span></label>
                            <input type="text" name="action" class="form-control" required value="{{ old('action') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Resep Obat</label>
                            <div id="prescriptions">
                                <div class="item row g-2 mb-2 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label small">Obat</label>
                                        <select name="medicines[0][medicine_id]" class="form-select">
                                            <option value="">Pilih Obat</option>
                                            @foreach($medicines as $m)
                                            <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->unit }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">Jumlah</label>
                                        <input type="number" name="medicines[0][quantity]" class="form-control" placeholder="Jumlah" min="1">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Dosis</label>
                                        <input type="text" name="medicines[0][dosage]" class="form-control" placeholder="Contoh: 3x1">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Aturan Pakai</label>
                                        <input type="text" name="medicines[0][instructions]" class="form-control" placeholder="Setelah makan">
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="addRow()">+ Tambah Obat</button>
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan & Selesai</button>
                        <a href="{{ route('visits.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
let rowIndex = 1;
function addRow(){
    const container = document.getElementById('prescriptions');
    const template = container.querySelector('.item');
    const clone = template.cloneNode(true);
    clone.querySelectorAll('input, select').forEach(e => {
        e.value = '';
        e.name = e.name.replace(/\[\d+\]/, '[' + rowIndex + ']');
    });
    container.appendChild(clone);
    rowIndex++;
}
</script>
@endsection
