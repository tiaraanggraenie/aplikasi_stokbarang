<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi; // 🧠 Wajib ada agar class Transaksi dikenali

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        // Menambah data contoh ke tabel transaksi
        Transaksi::create([
            'id_barang'   => 1, // Pastikan ID barang 1 sudah ada di tabel barang
            'id_karyawan' => 1, // Pastikan ID karyawan 1 sudah ada di tabel karyawan
            'jenis'       => 'masuk',
            'jumlah'      => 5,
            'tanggal'     => now(),
        ]);
    }
}