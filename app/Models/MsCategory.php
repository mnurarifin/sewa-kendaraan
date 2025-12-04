<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MsCategory extends Model
{
    use HasFactory;

    // Ini agar semua kolom selain 'id' bisa diisi secara massal (mass assignment)
    protected $guarded = ['id'];
}
