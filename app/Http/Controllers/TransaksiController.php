<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\Karyawan;

class TransaksiController extends Controller
{
    public function index()
    {
        $data = Transaksi::with(['barang', 'karyawan'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('home.transaksi.index', compact('data'));
    }

    public function create()
    {
        $barang = Barang::all();
        $karyawan = Karyawan::all();

        return view('home.transaksi.create', compact('barang', 'karyawan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'     => 'required|date',
            'id_barang'   => 'required|exists:barang,id', // ✅ FIX DI SINI
            'id_karyawan' => 'required',
            'jenis'       => 'required|in:Masuk,Keluar',
            'jumlah'      => 'required|integer|min:1',
        ]);

        $barang = Barang::findOrFail($request->id_barang);

        if ($request->jenis == 'Keluar') {

            if ($barang->stok < $request->jumlah) {
                return back()->with('error', 'Stok tidak cukup!');
            }

            $barang->decrement('stok', $request->jumlah);

        } else {
            $barang->increment('stok', $request->jumlah);
        }

        Transaksi::create($request->all());

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = Transaksi::findOrFail($id);
        $barang = Barang::all();
        $karyawan = Karyawan::all();

        return view('home.transaksi.edit', compact('data', 'barang', 'karyawan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal'     => 'required|date',
            'id_barang'   => 'required|exists:barang,id', // ✅ FIX DI SINI
            'id_karyawan' => 'required',
            'jenis'       => 'required|in:Masuk,Keluar',
            'jumlah'      => 'required|integer|min:1',
        ]);

        $transaksi = Transaksi::findOrFail($id);

        // 🔁 rollback stok lama
        $barangLama = Barang::findOrFail($transaksi->id_barang);

        if ($transaksi->jenis == 'Keluar') {
            $barangLama->increment('stok', $transaksi->jumlah);
        } else {
            $barangLama->decrement('stok', $transaksi->jumlah);
        }

        // 🔁 apply stok baru
        $barangBaru = Barang::findOrFail($request->id_barang);

        if ($request->jenis == 'Keluar') {

            if ($barangBaru->stok < $request->jumlah) {
                return back()->with('error', 'Stok tidak cukup!');
            }

            $barangBaru->decrement('stok', $request->jumlah);

        } else {
            $barangBaru->increment('stok', $request->jumlah);
        }

        $transaksi->update($request->all());

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $barang = Barang::findOrFail($transaksi->id_barang);

        if ($transaksi->jenis == 'Keluar') {
            $barang->increment('stok', $transaksi->jumlah);
        } else {
            $barang->decrement('stok', $transaksi->jumlah);
        }

        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
