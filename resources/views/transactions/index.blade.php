@extends('layout')

@section('content')
{{-- BAGIAN HEADER JUDUL & TOMBOL --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-primary m-0">
        <i class="fas fa-list text-secondary me-2"></i>LIST DATA TRANSAKSI
    </h4>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
        <i class="fas fa-plus me-1"></i> Tambah Baru
    </a>
</div>

{{-- BAGIAN FILTER (Card Terpisah agar Rapi) --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body bg-light rounded-3 p-3">
        <form action="{{ route('transactions.index') }}" method="GET">
            <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
            <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">

            <div class="row g-2 align-items-center justify-content-end">
                {{-- Filter Tanggal --}}
                <div class="col-lg-auto col-12">
                    <div class="input-group shadow-sm">
                        <span class="input-group-text bg-white border-end-0 text-secondary"><i class="far fa-calendar-alt"></i></span>
                        <input type="date" name="start_date" class="form-control border-start-0 ps-0" value="{{ request('start_date') }}" title="Dari Tanggal">
                        <span class="input-group-text bg-white border-start-0 border-end-0">to</span>
                        <input type="date" name="end_date" class="form-control border-start-0 ps-0" value="{{ request('end_date') }}" title="Sampai Tanggal">
                    </div>
                </div>

                {{-- Filter Kategori --}}
                <div class="col-lg-auto col-12">
                    <select name="category_id" class="form-select shadow-sm cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Search --}}
                <div class="col-lg-auto col-12">
                    <div class="input-group shadow-sm">
                        <input type="text" name="search" class="form-control" placeholder="Cari Code / Desc..." value="{{ request('search') }}">
                        <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </div>
                </div>

                {{-- Tombol Reset (Hanya muncul jika ada filter) --}}
                @if(request()->anyFilled(['search', 'start_date', 'end_date', 'category_id']))
                <div class="col-auto">
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="fas fa-undo"></i>
                    </a>
                </div>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- BAGIAN UTAMA (TABEL & PAGINASI MENYATU) --}}
<div class="card border-0 shadow-sm rounded-3 overflow-hidden">

    {{-- Card Body dengan padding 0 agar tabel mentok ke pinggir --}}
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 800px;">
                <thead class="bg-light">
                    <tr>
                        <th width="5%" class="text-center py-3 text-secondary text-uppercase small fw-bold border-bottom">No</th>

                        {{-- Sorting Description --}}
                        <th class="py-3 border-bottom">
                            <a href="{{ route('transactions.index', array_merge(request()->all(), ['sort_by' => 'description', 'sort_dir' => request('sort_by') == 'description' && request('sort_dir') == 'asc' ? 'desc' : 'asc'])) }}"
                                class="text-decoration-none text-secondary text-uppercase small fw-bold d-flex justify-content-between align-items-center">
                                Deskripsi
                                <i class="fas fa-sort{{ request('sort_by') == 'description' ? (request('sort_dir') == 'asc' ? '-up' : '-down') : '' }} text-muted"></i>
                            </a>
                        </th>

                        {{-- Sorting Code --}}
                        <th class="py-3 border-bottom">
                            <a href="{{ route('transactions.index', array_merge(request()->all(), ['sort_by' => 'code', 'sort_dir' => request('sort_by') == 'code' && request('sort_dir') == 'asc' ? 'desc' : 'asc'])) }}"
                                class="text-decoration-none text-secondary text-uppercase small fw-bold d-flex justify-content-between align-items-center">
                                Code
                                <i class="fas fa-sort{{ request('sort_by') == 'code' ? (request('sort_dir') == 'asc' ? '-up' : '-down') : '' }} text-muted"></i>
                            </a>
                        </th>

                        {{-- Sorting Rate --}}
                        <th class="py-3 border-bottom">
                            <a href="{{ route('transactions.index', array_merge(request()->all(), ['sort_by' => 'rate_euro', 'sort_dir' => request('sort_by') == 'rate_euro' && request('sort_dir') == 'asc' ? 'desc' : 'asc'])) }}"
                                class="text-decoration-none text-secondary text-uppercase small fw-bold d-flex justify-content-between align-items-center">
                                Rate (€)
                                <i class="fas fa-sort{{ request('sort_by') == 'rate_euro' ? (request('sort_dir') == 'asc' ? '-up' : '-down') : '' }} text-muted"></i>
                            </a>
                        </th>

                        {{-- Sorting Date --}}
                        <th class="py-3 border-bottom">
                            <a href="{{ route('transactions.index', array_merge(request()->all(), ['sort_by' => 'date_paid', 'sort_dir' => request('sort_by') == 'date_paid' && request('sort_dir') == 'asc' ? 'desc' : 'asc'])) }}"
                                class="text-decoration-none text-secondary text-uppercase small fw-bold d-flex justify-content-between align-items-center">
                                Date Paid
                                <i class="fas fa-sort{{ request('sort_by') == 'date_paid' ? (request('sort_dir') == 'asc' ? '-up' : '-down') : '' }} text-muted"></i>
                            </a>
                        </th>

                        <th class="py-3 border-bottom text-secondary text-uppercase small fw-bold">Kategori</th>
                        <th class="py-3 border-bottom text-secondary text-uppercase small fw-bold">Nama Transaksi</th>
                        <th class="py-3 border-bottom text-secondary text-uppercase small fw-bold text-end">Nominal (IDR)</th>
                        <th width="10%" class="text-center py-3 border-bottom text-secondary text-uppercase small fw-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1 + (($transactions->currentPage() - 1) * $transactions->perPage()); @endphp
                    @forelse($transactions as $trx)
                    {{-- Looping Detail Transaksi --}}
                    @foreach($trx->details as $index => $detail)
                    <tr>
                        {{-- Kolom Grouping (Header Transaksi) --}}
                        @if($index === 0)
                        <td rowspan="{{ $trx->details->count() }}" class="text-center fw-bold text-secondary bg-light bg-opacity-10 border-end">
                            {{ $no++ }}
                        </td>
                        <td rowspan="{{ $trx->details->count() }}" class="text-wrap" style="max-width: 200px;">
                            {{ $trx->description }}
                        </td>
                        <td rowspan="{{ $trx->details->count() }}">
                            <span class="badge bg-light text-dark border shadow-sm px-2">{{ $trx->code }}</span>
                        </td>
                        <td rowspan="{{ $trx->details->count() }}">
                            {{ number_format($trx->rate_euro, 2, ',', '.') }}
                        </td>
                        <td rowspan="{{ $trx->details->count() }}">
                            {{ \Carbon\Carbon::parse($trx->date_paid)->format('d M Y') }}
                        </td>
                        @endif

                        {{-- Kolom Detail (Item) --}}
                        <td class="border-start">
                            @if($detail->category->name == 'Income')
                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">
                                <i class="fas fa-arrow-down me-1"></i> Income
                            </span>
                            @else
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3">
                                <i class="fas fa-arrow-up me-1"></i> Expense
                            </span>
                            @endif
                        </td>
                        <td>{{ $detail->name }}</td>
                        <td class="text-end fw-bold {{ $detail->category->name == 'Income' ? 'text-success' : 'text-danger' }}">
                            {{ number_format($detail->value_idr, 0, ',', '.') }}
                        </td>

                        {{-- Kolom Aksi (Tombol) --}}
                        @if($index === 0)
                        <td rowspan="{{ $trx->details->count() }}" class="text-center border-start">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('transactions.edit', $trx->id) }}" class="btn btn-sm btn-outline-warning shadow-sm border-0" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger shadow-sm border-0" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 text-light"></i>
                            <p class="mb-0">Belum ada data transaksi yang ditemukan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- FOOTER PAGINASI + OPSI DATA PER HALAMAN --}}
    <div class="card-footer bg-light border-top py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            {{-- Info Kiri (Bahasa Indonesia) --}}
            <div class="text-secondary small fw-bold">
                Menampilkan <span class="text-dark">{{ $transactions->firstItem() ?? 0 }}</span>
                s/d <span class="text-dark">{{ $transactions->lastItem() ?? 0 }}</span>
                dari <span class="text-dark">{{ $transactions->total() ?? 0 }}</span> data
            </div>

            {{-- Bagian Kanan: Dropdown & Paginasi --}}
            <div class="d-flex align-items-center gap-2">

                {{-- FORM DROPDOWN PER PAGE --}}
                <form action="{{ route('transactions.index') }}" method="GET" class="d-flex align-items-center">

                    {{-- Hidden Input agar filter tidak hilang --}}
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                    <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                    <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">

                    <select name="per_page" class="form-select form-select-sm shadow-sm me-2" style="width: auto;" onchange="this.form.submit()" title="Jumlah data per halaman">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </form>

                <div class="vr mx-1"></div>

                {{-- Tombol Paginasi --}}
                <div class="pagination-remove-text">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

</div>

{{-- CSS KHUSUS UNTUK MENGHILANGKAN TEXT "SHOWING..." --}}
<style>
    /* Menyembunyikan text "Showing..." bawaan Laravel */
    .pagination-remove-text .small.text-muted {
        display: none !important;
    }

    /* Memastikan margin rapi */
    .pagination-remove-text .pagination {
        margin-bottom: 0 !important;
    }
</style>
@endsection