@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Tambah Laporan</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Buat Laporan Baru</h3>
                </div>
                
                <form action="{{ route('laporan.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>Pilih ID Transaksi</label>
                            <select name="id_transaksi" class="form-control" required>
                                <option value="">-- Pilih Transaksi --</option>
                                @foreach($transaksi as $t)
                                    <option value="{{ $t->id }}">ID: {{ $t->id }} - {{ $t->nama_barang ?? 'Transaksi' }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Laporan</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan detail laporan..."></textarea>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Simpan Laporan</button>
                        <a href="{{ route('laporan.index') }}" class="btn btn-default">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection