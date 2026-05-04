<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Laporan; // 🧠 Penting: Memberitahu Laravel lokasi model Laporan

class LaporanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 📝 Menambah data contoh ke tabel laporan
        Laporan::create([
            'id_transaksi' => 1, // 🔍 Pastikan ID 1 ini ada di tabel transaksi kamu
            'tanggal'      => now(),
            'keterangan'   => 'Stok masuk awal dari supplier'
        ]);
    }
}