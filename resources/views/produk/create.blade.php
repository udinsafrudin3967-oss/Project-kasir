@extends('layouts.app')

@section('title', 'Tambah Produk - TechZone POS')
@section('page-title', 'Tambah Produk')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Tambah Produk Baru</h2>
    </div>
    <form action="{{ route('produk.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
       <div class="form-group">
    <label>Kategori</label>
    <select name="kategori_id" class="form-control" required>
        <option value="">-- Pilih Kategori --</option>
        
        {{-- Gunakan $kategoris --}}
        @foreach($kategoris as $kategori)
            <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
        @endforeach
    </select>
</div>
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('produk.index') }}" class="btn btn-danger">Batal</a>
    </form>
</div>
@endsection