@extends('layouts.master')

@section('title', 'Laporan Transaksi')

@section('content')
<style>

    @media print {
        .main-sidebar,
        .main-header,
        .content-header,
        .btn,
        form,
        .card-header,
        footer {
            display: none !important;
        }
        /* Lebarkan konten utama */
        .content-wrapper {
            margin-left: 0 !important;
            padding: 0 !important;
            background: white !important;
        }
        /* Pastikan tabel rapi */
        .table {
            width: 100% !important;
            border: 1px solid #000 !important;
        }
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #000 !important;
        }
        .print-only {
            display: block !important;
            text-align: center;
            margin-bottom: 20px;
        }
    }
    .print-only {
        display: none;
    }
</style>

<div class="content-wrapper">
    <div class="print-only">
        <h2 style="margin-bottom: 5px;">LAPORAN TRANSAKSI STOK BARANG</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($tgl_mulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tgl_selesai)->format('d/m/Y') }}</p>
        <hr style="border: 1px solid #000;">
    </div>

    <div class="content-header">
        <div class="container-fluid">
            <h1>Laporan Transaksi Stok</h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card mb-3 no-print">
                <div class="card-body">
                    <form action="{{ route('laporan.index') }}" method="GET" class="row">
                        <div class="col-md-4">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="tgl_mulai" class="form-control" value="{{ $tgl_mulai }}">
                        </div>
                        <div class="col-md-4">
                            <label>Tanggal Selesai</label>
                            <input type="date" name="tgl_selesai" class="form-control" value="{{ $tgl_selesai }}">
                        </div>
                        <div class="col-md-4">
                            <label>&nbsp;</label><br>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <button type="button" onclick="window.print()" class="btn btn-success">
                                <i class="fas fa-print"></i> Cetak PDF
                            </button>
                            <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-light">
                            <tr class="text-center">
                                <th width="50px">No</th>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Karyawan</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $row)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $row->barang->nama_barang ?? 'N/A' }}</td>
                                {{-- Pakai 'nama' sesuai fix model Karyawan sebelumnya --}}
                                <td>{{ $row->karyawan->nama ?? 'N/A' }}</td>
                                <td class="text-center">
                                    {{-- Badge tetap muncul di print karena CSS Bootstrap --}}
                                    <span class="badge badge-{{ strtolower($row->jenis) == 'masuk' ? 'success' : 'danger' }}">
                                        {{ $row->jenis }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $row->jumlah }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Data tidak ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
