@extends('layouts.app')

@section('title', 'Katalog - TechZone POS')
@section('page-title', 'Katalog Produk')

@section('content')
<div class="card">
   
    <form method="GET" style="margin-bottom: 20px; display: flex; gap: 15px;">
        
        <select name="kategori" class="form-control" style="width: 200px;">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $kategori)
            <option value="{{ $kategori->id }}" 
                    {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                {{ $kategori->nama }}
            </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>
    
    <!-- Product Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
        @forelse($produks as $produk)
        <div class="card" style="margin: 0;">
            <h3 style="color: white; margin-bottom: 10px;">{{ $produk->nama }}</h3>
            <p style="color: #9ca3af; font-size: 0.9rem;">{{ $produk->kategori->nama }}</p>
            <p style="color: #10b981; font-size: 1.3rem; font-weight: 700; margin: 15px 0;">
                Rp {{ number_format($produk->harga, 0, ',', '.') }}
            </p>
            <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 15px;">
                Stok: {{ $produk->stok }}
            </p>
            

            <form action="{{ route('keranjang.tambah', $produk->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                </button>
            </form>
        </div>
        @empty
        <p style="text-align: center; color: #9ca3af; grid-column: 1/-1; padding: 40px;">
            Tidak ada produk ditemukan
        </p>
        @endforelse
    </div>
</div>
@endsection