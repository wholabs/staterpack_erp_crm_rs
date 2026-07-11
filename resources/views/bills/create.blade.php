@extends('layouts.app')
@section('title', 'Tambah Transaksi')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Transaksi Penjualan Obat</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('bills.store') }}">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Pasien (opsional)</label>
                            <select name="patient_id" class="form-select">
                                <option value="">- Walk-in / Tanpa Pasien -</option>
                                @foreach($patients as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <h6 class="fw-semibold mb-3">Item Obat</h6>
                    <div id="items">
                        <div class="item row g-2 mb-2 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label small">Obat</label>
                                <select name="items[0][medicine_id]" class="form-select" required>
                                    <option value="">Pilih Obat</option>
                                    @foreach($medicines as $m)
                                    <option value="{{ $m->id }}" data-price="{{ $m->price }}" data-stock="{{ $m->stock }}">
                                        {{ $m->name }} ({{ $m->unit }}) - Rp {{ number_format($m->price,0,',','.') }} [Stok: {{ $m->stock }}]
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">Jumlah</label>
                                <input type="number" name="items[0][quantity]" class="form-control" min="1" value="1" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Subtotal</label>
                                <input type="text" class="form-control subtotal-view" readonly value="Rp 0">
                            </div>
                            <div class="col-md-2 d-flex align-items-end gap-1">
                                <button type="button" class="btn btn-success btn-sm add-row"><i class="bi bi-plus-lg"></i></button>
                                <button type="button" class="btn btn-danger btn-sm remove-row"><i class="bi bi-x-lg"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6 offset-md-6">
                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <span>Total:</span>
                                <span id="grandTotal">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Simpan Tagihan</button>
                        <a href="{{ route('bills.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let itemIndex = 1;

document.addEventListener('change', function(e) {
    if (e.target.matches('[name$="[medicine_id]"]')) {
        updateSubtotal(e.target.closest('.item'));
    }
});

document.addEventListener('input', function(e) {
    if (e.target.matches('[name$="[quantity]"]')) {
        updateSubtotal(e.target.closest('.item'));
    }
});

document.addEventListener('click', function(e) {
    if (e.target.closest('.add-row')) {
        const container = document.getElementById('items');
        const template = container.querySelector('.item');
        const clone = template.cloneNode(true);
        clone.querySelectorAll('input, select').forEach(el => {
            el.value = '';
            el.name = el.name.replace(/\[\d+\]/, '[' + itemIndex + ']');
        });
        clone.querySelector('.subtotal-view').value = 'Rp 0';
        container.appendChild(clone);
        itemIndex++;
    }
    if (e.target.closest('.remove-row')) {
        const items = document.querySelectorAll('#items .item');
        if (items.length > 1) {
            e.target.closest('.item').remove();
            updateGrandTotal();
        }
    }
});

function updateSubtotal(row) {
    const select = row.querySelector('[name$="[medicine_id]"]');
    const qty = parseInt(row.querySelector('[name$="[quantity]"]').value) || 0;
    const price = select.selectedOptions.length ? parseFloat(select.selectedOptions[0].dataset.price || 0) : 0;
    const subtotal = price * qty;
    row.querySelector('.subtotal-view').value = 'Rp ' + subtotal.toLocaleString('id-ID');
    updateGrandTotal();
}

function updateGrandTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal-view').forEach(el => {
        const val = el.value.replace(/[^0-9]/g, '');
        total += parseInt(val) || 0;
    });
    document.getElementById('grandTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>
@endsection
