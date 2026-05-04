<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Barang::create([
            'nama_barang' => 'Seragam praktek training',
            'stok' => 20,
            'satuan' => 'pcs'
        ]);

        Barang::create([
            'nama_barang' => 'Seragam kerja',
            'stok' => 15,
            'satuan' => 'pcs'
        ]);

    }
}
