<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'id_barang',
        'id_karyawan',
        'jenis',
        'jumlah',
        'tanggal',
    ];

    // Relasi ke Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id');
    }

    // Relasi ke Karyawan
    public function karyawan()
    {
        // Parameter 2: foreign key di tabel transaksi
        // Parameter 3: primary key di tabel karyawan
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id');
    }
}
