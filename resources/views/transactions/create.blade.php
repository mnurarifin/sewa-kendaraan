@extends('layout')

@section('content')
<div class="card-custom p-4">
    <div class="d-flex align-items-center mb-4 border-bottom pb-3">
        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
            <i class="fas fa-pen-nib"></i>
        </div>
        <div>
            <h4 class="fw-bold text-primary m-0">Input Data Transaksi</h4>
            <small class="text-muted">Silahkan isi form di bawah ini dengan lengkap</small>
        </div>
    </div>

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf

        <div class="row g-4 mb-4">
            <div class="col-md-7">
                <label class="form-label fw-bold text-secondary">Description</label>
                <textarea name="description" class="form-control shadow-sm" rows="5" placeholder="Masukkan deskripsi transaksi..." required>{{ old('description') }}</textarea>
            </div>

            <div class="col-md-5">
                <div class="card bg-light border-0 rounded-3 p-3">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Code Transaksi</label>
                        <input type="text" name="code" class="form-control shadow-sm" value="{{ old('code') }}" placeholder="Contoh: TRX-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Rate Euro (€)</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-white">€</span>
                            <input type="number" step="0.01" name="rate_euro" class="form-control" value="{{ old('rate_euro') }}" required>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small text-uppercase">Date Paid</label>
                        <input type="datetime-local" name="date_paid" class="form-control shadow-sm" value="{{ old('date_paid') }}" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border rounded-3 overflow-hidden mb-4 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-dark"><i class="fas fa-list-ul me-2"></i>Rincian Item Transaksi</h6>
                <button type="button" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm" onclick="addItem()">
                    <i class="fas fa-plus me-1"></i> Tambah Item
                </button>
            </div>
            <div class="card-body bg-light" id="items-container">
                {{-- Item akan ditambahkan di sini oleh Javascript --}}
                <div class="text-center text-muted py-5" id="empty-state">
                    <i class="fas fa-shopping-basket fa-3x mb-3 text-secondary opacity-50"></i>
                    <p>Belum ada item transaksi. Klik tombol <b>Tambah Item</b>.</p>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('transactions.index') }}" class="btn btn-light border px-4">Batal</a>
            <button type="submit" class="btn btn-primary px-5 shadow-sm fw-bold">
                <i class="fas fa-save me-2"></i> Simpan Transaksi
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let itemIndex = 0;
    const categories = @json($categories);

    function addItem() {
        // Hapus pesan kosong jika ada
        $('#empty-state').hide();

        let options = categories.map(cat => {
            // Tentukan warna ikon berdasarkan kategori (Simple logic)
            let icon = cat.name.toLowerCase() === 'income' ? '🟢' : '🔴';
            return `<option value="${cat.id}">${icon} ${cat.name}</option>`;
        }).join('');

        let html = `
        <div class="card mb-3 border-0 shadow-sm item-row fade-in" id="row-${itemIndex}">
            <div class="card-body position-relative border-start border-4 border-primary rounded-end bg-white">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-2" aria-label="Close" onclick="removeItem(${itemIndex})" title="Hapus Baris"></button>
                
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Kategori</label>
                        <select name="details[${itemIndex}][transaction_category_id]" class="form-select bg-light">
                            ${options}
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-muted">Nama Transaksi</label>
                        <input type="text" name="details[${itemIndex}][name]" class="form-control" placeholder="Uraian transaksi..." required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Nominal (IDR)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">Rp</span>
                            <input type="number" name="details[${itemIndex}][value_idr]" class="form-control border-start-0" placeholder="0" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;

        $('#items-container').append(html);

        // Efek animasi smooth saat muncul
        $(`#row-${itemIndex}`).hide().fadeIn(300);

        itemIndex++;
    }

    function removeItem(id) {
        $(`#row-${id}`).fadeOut(300, function() {
            $(this).remove();
            // Cek jika kosong, tampilkan empty state
            if ($('.item-row').length === 0) {
                $('#empty-state').fadeIn();
            }
        });
    }

    // Auto add 1 row saat load
    $(document).ready(function() {
        addItem();
    });
</script>
@endpush
@endsection