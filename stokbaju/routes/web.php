<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;


Route::get('/', function () {
    return view('home.dashboard');
});

Route::resource('karyawan', KaryawanController::class);
Route::resource('barang', BarangController::class);
Route::resource('transaksi', TransaksiController::class);
Route::resource('laporan', LaporanController::class);

