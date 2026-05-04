@extends('layouts.master')

@section('content')
<div class="content-wrapper"> <div class="content-header">
        <h1>Tambah Transaksi Baru</h1>
    </div>
    <div class="content">
        <div class="card">
            <div class="card-body">
                <form action="{{ url('/transaksi/store') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label>Pilih Barang</label>
                        <select name="id_barang" class="form-control">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $b)
                                <option value="{{ $b->id_barang }}">{{ $b->nama_barang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Pilih Karyawan</label>
                        <select name="id_karyawan" class="form-control">
                            <option value="">-- Pilih Karyawan --</option>
                            @foreach($karyawan as $k)
                                <option value="{{ $k->id_karyawan }}">{{ $k->nama_karyawan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                    <a href="{{ url('/transaksi') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection