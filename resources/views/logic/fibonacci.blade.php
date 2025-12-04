@extends('layout')

@section('content')
<div class="card-custom p-4">
    <div class="d-flex align-items-center mb-4 border-bottom pb-3">
        <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
            <i class="fas fa-calculator"></i>
        </div>
        <div>
            <h4 class="fw-bold text-dark m-0">Penjumlahan Fibonacci</h4>
            <small class="text-muted">Masukkan urutan ke-n untuk menjumlahkan nilainya</small>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <form action="{{ route('logic.fibonacci.calculate') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Input N1 (Urutan ke-)</label>
                            <input type="number" name="n1" class="form-control" placeholder="Contoh: 1" value="{{ session('n1') ?? old('n1') }}" required min="1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Input N2 (Urutan ke-)</label>
                            <input type="number" name="n2" class="form-control" placeholder="Contoh: 4" value="{{ session('n2') ?? old('n2') }}" required min="1">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            <i class="fas fa-equals me-1"></i> Hitung Hasil
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            @if(session('success'))
            <div class="card border-0 shadow-sm h-100" style="background: #e8f5e9;">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <h5 class="text-muted text-uppercase fw-bold mb-3">Hasil Perhitungan</h5>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="bg-white p-2 rounded shadow-sm border">
                                <small class="text-muted d-block">Fibonacci ke-{{ session('n1') }}</small>
                                <span class="fw-bold fs-4 text-primary">{{ number_format(session('fib1')) }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white p-2 rounded shadow-sm border">
                                <small class="text-muted d-block">Fibonacci ke-{{ session('n2') }}</small>
                                <span class="fw-bold fs-4 text-primary">{{ number_format(session('fib2')) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="display-1 fw-bold text-success mb-2">
                        {{ number_format(session('total')) }}
                    </div>
                    <div class="text-muted fw-bold">
                        Total Penjumlahan
                    </div>
                </div>
            </div>
            @else
            <div class="card border-0 shadow-sm h-100 bg-white">
                <div class="card-body text-center d-flex flex-column justify-content-center text-muted">
                    <i class="fas fa-hourglass-start fa-3x mb-3 opacity-25"></i>
                    <p>Silakan masukkan angka N1 dan N2 lalu tekan tombol hitung untuk melihat hasil.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection