<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi balik ke Header
    public function header()
    {
        return $this->belongsTo(TransactionHeader::class, 'transaction_id');
    }

    // Relasi ke Category
    public function category()
    {
        return $this->belongsTo(MsCategory::class, 'transaction_category_id');
    }
}
