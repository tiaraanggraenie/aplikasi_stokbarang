@extends('layouts.master')

@section('title', 'Tambah Barang')

@section('content')
<form action="{{ route('barang.store') }}" method="POST">
    @csrf
    <input type="text" name="nama_barang" placeholder="Nama Barang" required>
    <input type="number" name="stok" placeholder="Stok" required min="0">
    <input type="text" name="satuan" placeholder="Satuan" required>
    <button type="submit">Simpan</button>
</form>

@if ($errors->any())
<div style="color:red;">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@endsection