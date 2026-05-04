<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Karyawan::create([
            'nama' => 'Budi Santoso',
            'jabatan' => 'Admin',
            'id_card' => 'KRY001'
        ]);

        Karyawan::create([
            'nama' => 'Siti Aminah',
            'jabatan' => 'Staff Gudang',
            'id_card' => 'KRY002'
        ]);
    }
}
