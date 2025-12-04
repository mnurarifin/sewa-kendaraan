<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MsCategory;
use App\Models\TransactionHeader;
use App\Models\TransactionDetail;
use Faker\Factory as Faker;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Pakai data lokal Indonesia

        // 1. Pastikan Kategori Income & Expense ada
        // Kita pakai firstOrCreate agar tidak duplikat kalau seeder dijalankan 2x
        $income = MsCategory::firstOrCreate(['name' => 'Income']);
        $expense = MsCategory::firstOrCreate(['name' => 'Expense']);

        $categoryIds = [$income->id, $expense->id];

        // 2. Buat 25 Dummy Data Transaksi
        for ($i = 0; $i < 25; $i++) {
            // Buat Header Transaksi
            $header = TransactionHeader::create([
                // Generate Kode unik, misal: TRX-AB123
                'code' => 'TRX-' . strtoupper($faker->bothify('??###')) . $i,
                'description' => $faker->sentence(3), // Kalimat acak
                'rate_euro' => $faker->randomFloat(2, 16000, 17500), // Kurs Euro pura-pura
                'date_paid' => $faker->dateTimeBetween('-1 year', 'now'), // Tanggal setahun terakhir
            ]);

            // Setiap transaksi punya 1 sampai 3 detail item acak
            $jumlahItem = rand(1, 3);

            for ($j = 0; $j < $jumlahItem; $j++) {
                TransactionDetail::create([
                    'transaction_id' => $header->id,
                    'transaction_category_id' => $categoryIds[array_rand($categoryIds)], // Pilih acak Income/Expense
                    'name' => $faker->words(2, true), // Nama barang acak
                    'value_idr' => $faker->numberBetween(50000, 5000000), // Nominal Rupiah
                ]);
            }
        }
    }
}
