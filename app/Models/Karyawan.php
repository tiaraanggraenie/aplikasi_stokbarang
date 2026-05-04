<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    // Primary key
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'nama',
        'jabatan',
        'id_card' // pastikan kolom ini ada di database
    ];

    // Jika ingin timestamps otomatis
    public $timestamps = true;
}