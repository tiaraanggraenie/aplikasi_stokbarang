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
    Schema::create('laporan', function (Blueprint $table) {
        $table->id('id_laporan');
        $table->unsignedBigInteger('id_transaksi');
        $table->date('tanggal');
        $table->text('keterangan')->nullable();
        $table->timestamps();

        // PERBAIKAN DI SINI:
        // references('id_transaksi') sesuai dengan Primary Key di tabel transaksi
        $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->onDelete('cascade');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
