@extends('layouts.app')

@section('title', 'Katalog Produk - TechZone POS')
@section('page-title', 'Katalog Produk')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Katalog Produk</h2>
    </div>
    
    <!-- Filter -->
    <div style="display: flex; gap: 15px; margin-bottom: 25px; padding: 20px; background: rgba(255,255,255,0.02); border-radius: 10px;">
        <form action="{{ route('katalog.index') }}" method="GET" style="display: flex; gap: 10px; flex: 1;">
            <select name="kategori" class="form-control" style="flex: 1;">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama }}
                </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter"></i> Filter
            </button>
        </form>
    </div>

    <!-- Grid Produk -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
        @forelse($produks as $produk)
        <div class="card produk-card" style="margin: 0; display: flex; flex-direction: column; height: 100%; {{ $produk->stok <= 0 ? 'opacity: 0.6;' : '' }}">
            <div style="flex: 1; padding: 20px;">
                <h3 style="color: white; margin-bottom: 10px; font-size: 1.1rem; min-height: 50px;">
                    {{ $produk->nama }}
                </h3>
                <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 10px;">
                    <i class="fas fa-tag"></i> {{ $produk->kategori->nama }}
                </p>
                <p style="color: #10b981; font-size: 1.4rem; font-weight: 700; margin: 15px 0;">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </p>
                <p style="color: {{ $produk->stok <= 0 ? '#ef4444' : ($produk->stok <= 5 ? '#f59e0b' : '#9ca3af') }}; font-size: 0.9rem; margin-bottom: 15px; font-weight: 600;">
                    @if($produk->stok <= 0)
                        <i class="fas fa-times-circle"></i> Stok Habis
                    @elseif($produk->stok <= 5)
                        <i class="fas fa-exclamation-circle"></i> Sisa {{ $produk->stok }} unit
                    @else
                        <i class="fas fa-check-circle"></i> Stok: {{ $produk->stok }}
                    @endif
                </p>
            </div>
            
            @if($produk->stok > 0)
                <form action="{{ route('keranjang.tambah', $produk->id) }}" method="POST" style="margin-top: auto; padding: 0 20px 20px;">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                    </button>
                </form>
            @else
                <div style="margin-top: auto; padding: 0 20px 20px;">
                    <button class="btn" style="width: 100%; background: #4b5563; color: #9ca3af; cursor: not-allowed;" disabled>
                        <i class="fas fa-ban"></i> Stok Habis
                    </button>
                </div>
            @endif
        </div>
        @empty
        <p style="text-align: center; color: #9ca3af; grid-column: 1/-1; padding: 40px;">
            <i class="fas fa-box-open" style="font-size: 3rem; display: block; margin-bottom: 15px;"></i>
            Tidak ada produk ditemukan
        </p>
        @endforelse
    </div>
</div>

<style>
    /* Pastikan semua card memiliki tinggi yang sama */
    .produk-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .produk-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }
    
    /* Tombol selalu di bawah */
    .produk-card form,
    .produk-card > div:last-child {
        margin-top: auto;
    }
</style>
@endsection