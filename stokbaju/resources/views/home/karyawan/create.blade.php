@extends('layouts.master')

@section('title', 'Tambah Karyawan')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <h1>Tambah Karyawan</h1>
    </section>

    <section class="content">
        <form action="{{ route('karyawan.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label>Nama:</label><br>
                <input type="text" name="nama" placeholder="Nama" class="border p-2 w-full" required>
            </div>

            <div>
                <label>Jabatan:</label><br>
                <input type="text" name="jabatan" placeholder="Jabatan" class="border p-2 w-full" required>
            </div>

            <div>
                <label>ID Card:</label><br>
                <input type="text" name="id_card" placeholder="ID Card" class="border p-2 w-full" required>
            </div>

            <div class="flex gap-2 mt-2">
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </section>
</div>
@endsection