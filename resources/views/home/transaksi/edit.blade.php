@extends('layouts.master')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Edit Transaksi</h2>

    <form action="{{ route('transaksi.update', $data->id_transaksi) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label>Barang</label>
            <select name="barang_id" class="w-full p-2 border">
                @foreach($barang as $b)
                    <option value="{{ $b->id_barang }}" {{ $b->id_barang == $data->id_barang ? 'selected' : '' }}>
                        {{ $b->nama_barang }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label>Jumlah</label>
            <input type="number" name="jumlah" value="{{ $data->jumlah }}" class="w-full p-2 border">
        </div>

        <button type="submit" class="btn btn-warning">Update Data</button>
    </form>
</div>
@endsection
