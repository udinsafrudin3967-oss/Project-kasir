@extends('layouts.app')

@section('title', 'Tambah Pelanggan - TechZone POS')
@section('page-title', 'Tambah Pelanggan')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h2>Tambah Pelanggan Baru</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="nama">Nama Pelanggan</label>
                <input type="text" 
                       name="nama" 
                       id="nama" 
                       class="form-control" 
                       value="{{ old('nama') }}" 
                       required
                       placeholder="Masukkan nama pelanggan">
                @error('nama')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" 
                       name="email" 
                       id="email" 
                       class="form-control" 
                       value="{{ old('email') }}" 
                       required
                       placeholder="nama@email.com">
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="telepon">Telepon</label>
                <input type="text" 
                       name="telepon" 
                       id="telepon" 
                       class="form-control" 
                       value="{{ old('telepon') }}" 
                       placeholder="081234567890">
                @error('telepon')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" 
                          id="alamat" 
                          class="form-control" 
                          rows="3"
                          placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('pelanggan.index') }}" class="btn btn-danger">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection