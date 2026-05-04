@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <h1>Data Transaksi</h1>
    </div>
    <div class="content">
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <a href="{{ url('/transaksi/create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Transaksi
                    </a>
                </div>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Barang</th>
                            <th>Karyawan</th> <th>Jenis</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $t)
                        <tr>
                            <td>{{ $t->id_transaksi }}</td>
                            <td>{{ $t->barang->nama_barang ?? 'Data Terhapus' }}</td>
                            <td>{{ $t->karyawan->nama_karyawan ?? 'Tidak Ada' }}</td>
                            <td>
                                <span class="badge {{ $t->jenis == 'masuk' ? 'badge-success' : 'badge-danger' }}">
                                    {{ ucfirst($t->jenis) }}
                                </span>
                            </td>
                            <td>{{ $t->jumlah }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection