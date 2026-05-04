<?php
namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::all();
        return view('home.Karyawan.index', compact('karyawan'));
    }

    public function create()
    {
        return view('home.Karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'id_card' => 'required|unique:karyawan,id_card', // nama tabel diperbaiki
        ]);

        Karyawan::create($request->all());

        return redirect()->route('karyawan.index');
    }

    public function edit($id)
    {
        $data = Karyawan::findOrFail($id);
        return view('home.Karyawan.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Karyawan::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'id_card' => 'required|unique:karyawan,id_card,' . $id, 
            // id_card unik tapi kecuali record yang sedang diupdate
        ]);

        $data->update($request->all());

        return redirect()->route('karyawan.index');
    }

    public function destroy($id)
    {
        Karyawan::findOrFail($id)->delete();
        return redirect()->route('karyawan.index');
    }
}