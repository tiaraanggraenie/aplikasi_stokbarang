<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan'; // Pastikan nama tabelnya 'laporan'
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_transaksi', 
        'tanggal', 
        'keterangan'
    ];

    // Relasi ke Transaksi
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi');
    }
}