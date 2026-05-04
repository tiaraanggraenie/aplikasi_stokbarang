@extends('layouts.master')

@section('title', 'Tambah Karyawan')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Karyawan</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6"> <div class="card card-warning"> <div class="card-header">
                            <h3 class="card-title">Form Tambah Karyawan</h3>
                        </div>

                        <form action="{{ route('karyawan.store') }}" method="POST">
                            @csrf
                            <div class="card-body">

                                <div class="form-group">
                                    <label for="nama">Nama:</label>
                                    <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan Nama" required>
                                </div>

                                <div class="form-group">
                                    <label for="jabatan">Jabatan:</label>
                                    <input type="text" name="jabatan" id="jabatan" class="form-control" placeholder="Masukkan Jabatan" required>
                                </div>

                                <div class="form-group">
                                    <label for="id_card">ID Card:</label>
                                    <input type="text" name="id_card" id="id_card" class="form-control" placeholder="Masukkan ID Card" required>
                                </div>

                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">Simpan</button>
                                <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                    </div>
            </div>
        </div>
    </section>
</div>
@endsection
