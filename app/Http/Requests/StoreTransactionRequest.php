<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    // Ubah jadi true agar user boleh akses
    public function authorize(): bool
    {
        return true;
    }

    // Aturan validasi
    public function rules(): array
    {
        // Cek apakah sedang update atau create untuk validasi unique code
        // Jika update, kita abaikan ID transaksi saat ini agar tidak dianggap duplikat diri sendiri
        $transactionId = $this->route('transaction') ? $this->route('transaction')->id : null;

        return [
            // Validasi Header
            'code' => 'required|string|unique:transaction_headers,code,' . $transactionId,
            'rate_euro' => 'required|numeric|min:1',
            'date_paid' => 'required|date',
            'description' => 'nullable|string|max:255',

            // Validasi Detail (Array)
            'details' => 'required|array|min:1', // Wajib ada minimal 1 item
            'details.*.transaction_category_id' => 'required|exists:ms_categories,id',
            'details.*.name' => 'required|string|max:255',
            'details.*.value_idr' => 'required|numeric|min:0',
        ];
    }

    // Custom pesan error (opsional, biar bahasa manusia)
    public function messages()
    {
        return [
            'details.required' => 'Minimal harus ada satu item transaksi.',
            'code.unique' => 'Kode transaksi ini sudah terpakai.',
        ];
    }
}
