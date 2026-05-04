<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // 1. TAMPIL DATA
    public function index()
    {
        $data = Transaksi::with('barang', 'karyawan')->get();
        // Arahkan ke folder home/transaksi
        return view('home.transaksi.index', compact('data'));
    }

    // 2. FORM TAMBAH
    public function create()
    {
        $barang = Barang::all();
        $karyawan = Karyawan::all();
        return view('home.transaksi.create', compact('barang', 'karyawan'));
    }

    // 3. SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required',
            'id_karyawan' => 'required',
            'jenis' => 'required',
            'jumlah' => 'required|numeric',
            'tanggal' => 'required|date',
        ]);

        Transaksi::create($request->all());
        return redirect('/transaksi')->with('success', 'Transaksi berhasil disimpan!');
    }

    // 4. FORM EDIT
    public function edit($id)
    {
        // Mencari berdasarkan id_transaksi sesuai pengaturan di Model
        $data = Transaksi::findOrFail($id);
        $barang = Barang::all();
        $karyawan = Karyawan::all();

        return view('home.transaksi.edit', compact('data', 'barang', 'karyawan'));
    }

    // 5. UPDATE DATA
    public function update(Request $request, $id)
    {
        $data = Transaksi::findOrFail($id);
        $data->update($request->all());

        return redirect('/transaksi')->with('success', 'Transaksi berhasil diperbarui!');
    }

    // 6. HAPUS DATA
    public function destroy($id)
    {
        Transaksi::destroy($id);
        return redirect('/transaksi')->with('success', 'Transaksi berhasil dihapus!');
    }
}