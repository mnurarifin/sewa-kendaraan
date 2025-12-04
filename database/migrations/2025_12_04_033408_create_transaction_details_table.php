<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id(); // PK: ID

            // FK ke Header (Jika header dihapus, detail ikut terhapus/cascade)
            $table->foreignId('transaction_id')->constrained('transaction_headers')->onDelete('cascade');

            // FK ke Category
            $table->foreignId('transaction_category_id')->constrained('ms_categories');

            $table->string('name'); // Nama Item Transaksi
            $table->double('value_idr'); // Nominal Rupiah
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};
