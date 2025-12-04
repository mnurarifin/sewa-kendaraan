<?php

namespace App\Http\Controllers;

use App\Models\TransactionHeader;
use App\Models\MsCategory;
use App\Http\Requests\StoreTransactionRequest; // Import validasi tadi
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Import DB untuk transaksi database

class TransactionController extends Controller
{
    // MENAMPILKAN DATA (List, Filter, Sort, Pagination)
    public function index(Request $request)
    {
        $query = TransactionHeader::query();

        // 1. Fitur Pencarian (Code atau Description)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        // 2. Filter Range Tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date_paid', [$request->start_date, $request->end_date]);
        }

        // 3. Filter Kategori (Relasi ke detail)
        if ($request->filled('category_id')) {
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('transaction_category_id', $request->category_id);
            });
        }

        // ... kode filter sebelumnya (search, date, category) ...

        // 4. Sorting
        $sortColumn = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_dir', 'desc');

        if (in_array($sortColumn, ['code', 'rate_euro', 'date_paid', 'created_at', 'description'])) {
            $query->orderBy($sortColumn, $sortDirection);
        }

        // --- UPDATE BAGIAN INI ---
        // Ambil input 'per_page' dari user, kalau kosong default-nya 10
        $perPage = $request->input('per_page', 10);

        // Pastikan angka valid (agar user tidak iseng input huruf)
        $perPage = in_array($perPage, [10, 20, 50, 100]) ? $perPage : 10;

        $transactions = $query->with('details.category')
            ->paginate($perPage)
            ->withQueryString();

        // Ambil data kategori untuk dropdown filter
        $categories = MsCategory::all();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    // FORM TAMBAH DATA
    public function create()
    {
        $categories = MsCategory::all();
        return view('transactions.create', compact('categories'));
    }

    // SIMPAN DATA BARU
    public function store(StoreTransactionRequest $request)
    {
        // DB::transaction menjamin data header & detail tersimpan semua, atau gagal semua (aman)
        DB::transaction(function () use ($request) {
            // 1. Simpan Header
            $header = TransactionHeader::create([
                'code' => $request->code,
                'description' => $request->description,
                'rate_euro' => $request->rate_euro,
                'date_paid' => $request->date_paid,
            ]);

            // 2. Simpan Detail (Looping array dari form)
            foreach ($request->details as $detail) {
                $header->details()->create([
                    'transaction_category_id' => $detail['transaction_category_id'],
                    'name' => $detail['name'],
                    'value_idr' => $detail['value_idr'],
                ]);
            }
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    // FORM EDIT DATA
    public function edit(TransactionHeader $transaction)
    {
        // Load relasi details agar muncul di form edit
        $transaction->load('details');
        $categories = MsCategory::all();
        return view('transactions.edit', compact('transaction', 'categories'));
    }

    // UPDATE DATA
    public function update(StoreTransactionRequest $request, TransactionHeader $transaction)
    {
        DB::transaction(function () use ($request, $transaction) {
            // 1. Update Header
            $transaction->update([
                'code' => $request->code,
                'description' => $request->description,
                'rate_euro' => $request->rate_euro,
                'date_paid' => $request->date_paid,
            ]);

            // 2. Update Details 
            // Strategi: Hapus semua detail lama, lalu buat baru (lebih mudah untuk one-to-many dinamis)
            $transaction->details()->delete();

            foreach ($request->details as $detail) {
                $transaction->details()->create([
                    'transaction_category_id' => $detail['transaction_category_id'],
                    'name' => $detail['name'],
                    'value_idr' => $detail['value_idr'],
                ]);
            }
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    // HAPUS DATA
    public function destroy(TransactionHeader $transaction)
    {
        $transaction->delete(); // Detail otomatis terhapus karena 'cascade' di database
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
