@extends('layout')

@section('content')
<div class="card-custom p-4">
    <div class="d-flex align-items-center mb-4 border-bottom pb-3">
        <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
            <i class="fas fa-edit"></i>
        </div>
        <div>
            <h4 class="fw-bold text-dark m-0">Edit Data Transaksi</h4>
            <small class="text-muted">Perbarui data transaksi dengan teliti</small>
        </div>
    </div>

    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- Wajib untuk update --}}

        <div class="row g-4 mb-4">
            <div class="col-md-7">
                <label class="form-label fw-bold text-secondary">Description</label>
                <textarea name="description" class="form-control shadow-sm" rows="5" required>{{ old('description', $transaction->description) }}</textarea>
            </div>

            <div class="col-md-5">
                <div class="card bg-light border-0 rounded-3 p-3">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Code Transaksi</label>
                        <input type="text" name="code" class="form-control shadow-sm" value="{{ old('code', $transaction->code) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Rate Euro (€)</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-white">€</span>
                            <input type="number" step="0.01" name="rate_euro" class="form-control" value="{{ old('rate_euro', $transaction->rate_euro) }}" required>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small text-uppercase">Date Paid</label>
                        <input type="datetime-local" name="date_paid" class="form-control shadow-sm" value="{{ old('date_paid', $transaction->date_paid) }}" required>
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

                {{-- LOAD DATA LAMA (EXISTING) --}}
                @php
                // Prioritaskan data dari 'old' input jika ada error validasi, jika tidak ambil dari database
                $currentDetails = old('details', $transaction->details);
                @endphp

                @foreach($currentDetails as $index => $detail)
                {{-- Ubah objek ke array jika dari database, agar kompatibel dengan logic old() --}}
                @php
                $catId = is_array($detail) ? $detail['transaction_category_id'] : $detail->transaction_category_id;
                $name = is_array($detail) ? $detail['name'] : $detail->name;
                $val = is_array($detail) ? $detail['value_idr'] : $detail->value_idr;
                @endphp

                <div class="card mb-3 border-0 shadow-sm item-row" id="row-{{ $index }}">
                    <div class="card-body position-relative border-start border-4 border-warning rounded-end bg-white">
                        <button type="button" class="btn-close position-absolute top-0 end-0 m-2" onclick="removeItem({{ $index }})" title="Hapus Baris"></button>

                        <div class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted">Kategori</label>
                                <select name="details[{{ $index }}][transaction_category_id]" class="form-select bg-light">
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $catId == $cat->id ? 'selected' : '' }}>
                                        {{ strtolower($cat->name) == 'income' ? '🟢' : '🔴' }} {{ $cat->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-bold text-muted">Nama Transaksi</label>
                                <input type="text" name="details[{{ $index }}][name]" class="form-control" value="{{ $name }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted">Nominal (IDR)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">Rp</span>
                                    <input type="number" name="details[{{ $index }}][value_idr]" class="form-control border-start-0" value="{{ $val }}" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('transactions.index') }}" class="btn btn-light border px-4">Batal</a>
            <button type="submit" class="btn btn-warning px-5 shadow-sm fw-bold text-white">
                <i class="fas fa-save me-2"></i> Update Perubahan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // PENTING: Mulai index dari jumlah item yang sudah ada agar ID tidak bentrok
    let itemIndex = {
        {
            count($currentDetails)
        }
    };
    const categories = @json($categories);

    function addItem() {
        let options = categories.map(cat => {
            let icon = cat.name.toLowerCase() === 'income' ? '🟢' : '🔴';
            return `<option value="${cat.id}">${icon} ${cat.name}</option>`;
        }).join('');

        // Warna border biru (primary) untuk item BARU, agar beda dengan item LAMA (warning/kuning)
        let html = `
        <div class="card mb-3 border-0 shadow-sm item-row fade-in" id="row-${itemIndex}">
            <div class="card-body position-relative border-start border-4 border-primary rounded-end bg-white">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-2" onclick="removeItem(${itemIndex})" title="Hapus Baris"></button>
                
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Kategori</label>
                        <select name="details[${itemIndex}][transaction_category_id]" class="form-select bg-light">
                            ${options}
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-muted">Nama Transaksi</label>
                        <input type="text" name="details[${itemIndex}][name]" class="form-control" placeholder="Item baru..." required>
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
        $(`#row-${itemIndex}`).hide().fadeIn(300);
        itemIndex++;
    }

    function removeItem(id) {
        $(`#row-${id}`).fadeOut(300, function() {
            $(this).remove();
            // Validasi: Jika semua dihapus, sebaiknya tampilkan pesan atau cegah (opsional)
        });
    }
</script>
@endpush
@endsection