@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Edit Laporan</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-warning">
                        <div class="card-header">
                            <h3 class="card-title">Form Perubahan Laporan</h3>
                        </div>
                        
                        <form action="{{ route('laporan.update', $data->id_laporan) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Transaksi</label>
                                    <select name="id_transaksi" class="form-control" required>
                                        @foreach($transaksi as $t)
                                            <option value="{{ $t->id }}" {{ $data->id_transaksi == $t->id ? 'selected' : '' }}>
                                                ID: {{ $t->id }} - {{ $t->nama_barang ?? 'Detail Transaksi' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ $data->tanggal }}" required>
                                </div>

                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan" class="form-control" rows="3">{{ $data->keterangan }}</textarea>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                                <a href="{{ route('laporan.index') }}" class="btn btn-default">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection