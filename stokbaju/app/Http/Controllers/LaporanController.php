<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Transaksi; // 🧠 Penting: Import model Transaksi
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // 1. Menampilkan semua data laporan
    public function index()
    {
        // Menggunakan with('transaksi') agar data relasi ikut terbawa
        $data = Laporan::with('transaksi')->get();
        return view('home.laporan.index', compact('data'));
    }

    // 2. Menampilkan form tambah laporan
    public function create()
    {
        // Ambil semua transaksi untuk pilihan di dropdown
        $transaksi = Transaksi::all();
        return view('home.laporan.create', compact('transaksi'));
    }

    // 3. Menyimpan laporan baru
    public function store(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable',
        ]);

        Laporan::create($request->all());

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil ditambahkan');
    }

    // 4. Menampilkan form edit
    public function edit($id)
    {
        $data = Laporan::findOrFail($id);
        $transaksi = Transaksi::all(); // Tetap butuh data transaksi untuk pilihan edit
        return view('home.laporan.edit', compact('data', 'transaksi'));
    }

    // 5. Mengupdate data laporan
    public function update(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);
        
        $request->validate([
            'id_transaksi' => 'required',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable',
        ]);

        $laporan->update($request->all());

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil diperbarui');
    }

    // 6. Menghapus laporan
    public function destroy($id)
    {
        Laporan::findOrFail($id)->delete();
        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus');
    }
}