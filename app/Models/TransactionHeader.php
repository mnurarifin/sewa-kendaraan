<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionHeader extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi: Satu Transaksi punya BANYAK Detail
    public function details()
    {
        return $this->hasMany(TransactionDetail::class, 'transaction_id');
    }
}
