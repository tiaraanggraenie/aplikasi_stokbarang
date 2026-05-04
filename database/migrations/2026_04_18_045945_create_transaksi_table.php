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
    Schema::create('transaksi', function (Blueprint $table) {
        $table->id('id_transaksi'); // Primary Key
        $table->unsignedBigInteger('id_barang'); // Kolom id_barang
        $table->unsignedBigInteger('id_karyawan'); // Kolom id_karyawan
        $table->string('jenis');
        $table->integer('jumlah');
        $table->date('tanggal');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
