<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    // 🔒 Mengunci nama tabel agar tidak mencari 'transaksis'
    protected $table = 'transaksi';

    // 🔑 Menentukan primary key jika bukan 'id'
    protected $primaryKey = 'id_transaksi';

    // 📝 Daftar kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'id_barang',
        'id_karyawan',
        'jenis',
        'jumlah',
        'tanggal',
    ];

    /**
     * Relasi: Transaksi ini milik satu Barang
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    /**
     * Relasi: Transaksi ini dilakukan oleh satu Karyawan
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan');
    }
}