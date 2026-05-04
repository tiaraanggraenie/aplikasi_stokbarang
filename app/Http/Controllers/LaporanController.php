<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // 1. Menampilkan data (Bisa difilter)
   public function index(Request $request)
{
    $tgl_mulai = $request->tgl_mulai;
    $tgl_selesai = $request->tgl_selesai;

    // Ambil data langsung dari tabel Transaksi agar OTOMATIS muncul
    $query = Transaksi::with(['barang', 'karyawan']);

    if ($tgl_mulai && $tgl_selesai) {
        $query->whereBetween('tanggal', [$tgl_mulai, $tgl_selesai]);
    }

    // Urutkan berdasarkan tanggal terbaru
    $data = $query->orderBy('tanggal', 'desc')->get();

    return view('home.laporan.index', compact('data', 'tgl_mulai', 'tgl_selesai'));
}

    // 2. Menampilkan form tambah (Ini yang dipanggil oleh /laporan/create)
    public function create()
{
    // Mengambil data transaksi untuk dipilih di dropdown form tambah laporan
    $transaksi = \App\Models\Transaksi::all();
    return view('home.laporan.create', compact('transaksi'));
}

    // 3. MENYIMPAN DATA (Ini yang tadi hilang/error)
    public function store(Request $request)
{
    $request->validate([
        'id_transaksi' => 'required',
        'tanggal' => 'required|date',
        'keterangan' => 'nullable',
    ]);

    \App\Models\Laporan::create($request->all());

    return redirect()->route('laporan.index')->with('success', 'Laporan berhasil disimpan!');
}
    // 4. Form Edit
    public function edit($id)
    {
        $data = Laporan::findOrFail($id);
        $transaksi = Transaksi::all();
        return view('home.laporan.edit', compact('data', 'transaksi'));
    }

    // 5. Update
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

    // 6. Delete
    public function destroy($id)
    {
        Laporan::findOrFail($id)->delete();
        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus');
    }
}
