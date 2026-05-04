@extends('layouts.master')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Edit Transaksi</h2>

    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf
        @method('PUT') {{-- PENTING: Untuk proses update --}}

        <div class="mb-4">
            <label>Barang</label>
            <select name="barang_id" class="w-full p-2 border">
                @foreach($barang as $b)
                    <option value="{{ $b->id }}" {{ $b->id == $transaksi->barang_id ? 'selected' : '' }}>
                        {{ $b->nama_barang }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label>Jumlah</label>
            <input type="number" name="jumlah" value="{{ $transaksi->jumlah }}" class="w-full p-2 border">
        </div>

        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>
@endsection
