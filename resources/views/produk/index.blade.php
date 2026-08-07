@extends('layouts.app')

@section('title', 'Manajemen Produk - TechZone POS')

@section('content')
<!-- Header Section -->
<div style="margin-bottom: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; color: var(--text-muted); font-size: 0.85rem; margin-bottom: 8px;">
                <i class="fas fa-home"></i>
                <span>/</span>
                <span style="color: var(--primary);">Produk</span>
            </div>
            <h1 style="color: white; font-size: 1.8rem; font-weight: 800; margin: 0 0 8px 0; letter-spacing: -0.5px;">
                Manajemen Produk
            </h1>
            <p style="color: var(--text-secondary); margin: 0; font-size: 0.9rem;">
                Kelola semua produk toko komputer Anda
            </p>
        </div>
        <a href="{{ route('produk.create') }}" class="btn-primary-custom" style="text-decoration: none; padding: 12px 24px;">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 16px 20px; display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 250px; position: relative;">
            <i class="fas fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 0.9rem;"></i>
            <input type="text" 
                   name="search" 
                   placeholder="Cari nama produk..."
                   value="{{ request('search') }}"
                   style="width: 100%; padding: 10px 14px 10px 40px; background: var(--bg-input); border: 1px solid var(--border); border-radius: 8px; color: white; font-size: 0.88rem;">
        </div>
        
        <select name="kategori" style="padding: 10px 14px; background: var(--bg-input); border: 1px solid var(--border); border-radius: 8px; color: white; font-size: 0.88rem; min-width: 160px;">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $kategori)
            <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                {{ $kategori->nama }}
            </option>
            @endforeach
        </select>

        <select name="stok" style="padding: 10px 14px; background: var(--bg-input); border: 1px solid var(--border); border-radius: 8px; color: white; font-size: 0.88rem; min-width: 140px;">
            <option value="">Semua Stok</option>
            <option value="tersedia" {{ request('stok') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="menipis" {{ request('stok') == 'menipis' ? 'selected' : '' }}>Menipis</option>
            <option value="habis" {{ request('stok') == 'habis' ? 'selected' : '' }}>Habis</option>
        </select>

        <button type="submit" form="filterForm" style="padding: 10px 20px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 0.88rem;">
            <i class="fas fa-filter"></i> Filter
        </button>

        @if(request('search') || request('kategori') || request('stok'))
        <a href="{{ route('produk.index') }}" style="padding: 10px 20px; background: var(--bg-hover); color: var(--text-secondary); border: 1px solid var(--border); border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.88rem;">
            <i class="fas fa-times"></i> Reset
        </a>
        @endif
    </div>
</div>

<!-- Stats Cards -->
@php
    $totalStok = $produks->sum('stok');
    $produkTersedia = $produks->where('stok', '>', 5)->count();
    $produkMenipis = $produks->where('stok', '<=', 5)->where('stok', '>', 0)->count();
    $produkHabis = $produks->where('stok', '=', 0)->count();
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: rgba(59, 130, 246, 0.12); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 1.2rem;">
            <i class="fas fa-boxes"></i>
        </div>
        <div>
            <div style="color: var(--text-muted); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Total Stok</div>
            <div style="color: white; font-size: 1.5rem; font-weight: 800;">{{ number_format($totalStok) }}</div>
        </div>
    </div>

    <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.12); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--success); font-size: 1.2rem;">
            <i class="fas fa-check-circle"></i>
        </div>
        <div>
            <div style="color: var(--text-muted); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Tersedia</div>
            <div style="color: white; font-size: 1.5rem; font-weight: 800;">{{ $produkTersedia }}</div>
        </div>
    </div>

    <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: rgba(245, 158, 11, 0.12); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--warning); font-size: 1.2rem;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div>
            <div style="color: var(--text-muted); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Menipis</div>
            <div style="color: white; font-size: 1.5rem; font-weight: 800;">{{ $produkMenipis }}</div>
        </div>
    </div>

    <div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: rgba(239, 68, 68, 0.12); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--danger); font-size: 1.2rem;">
            <i class="fas fa-times-circle"></i>
        </div>
        <div>
            <div style="color: var(--text-muted); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Habis</div>
            <div style="color: white; font-size: 1.5rem; font-weight: 800;">{{ $produkHabis }}</div>
        </div>
    </div>
</div>

<!-- Products Table -->
<div style="background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; overflow: hidden;">
    <!-- Table Header -->
    <div style="padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
        <h3 style="color: white; margin: 0; font-size: 1.05rem; font-weight: 700; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-list" style="color: var(--primary);"></i>
            Daftar Produk
        </h3>
        <span style="color: var(--text-muted); font-size: 0.82rem;">
            {{ $produks->count() }} produk
        </span>
    </div>

    <!-- Table Content -->
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: var(--bg-input);">
                    <th style="padding: 14px 20px; text-align: left; color: var(--text-muted); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border);">No</th>
                    <th style="padding: 14px 20px; text-align: left; color: var(--text-muted); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border); min-width: 280px;">Nama Produk</th>
                    <th style="padding: 14px 20px; text-align: left; color: var(--text-muted); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border);">Kategori</th>
                    <th style="padding: 14px 20px; text-align: right; color: var(--text-muted); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border);">Harga</th>
                    <th style="padding: 14px 20px; text-align: center; color: var(--text-muted); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border);">Stok</th>
                    <th style="padding: 14px 20px; text-align: right; color: var(--text-muted); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border);">Nilai Stok</th>
                    <th style="padding: 14px 20px; text-align: center; color: var(--text-muted); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border);">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produks as $index => $produk)
                @php
                    $nilaiStok = $produk->harga * $produk->stok;
                    $isHabis = $produk->stok <= 0;
                    $isMenipis = $produk->stok > 0 && $produk->stok <= 5;
                @endphp
                <tr style="border-bottom: 1px solid var(--border); transition: background 0.15s;" onmouseover="this.style.background='var(--bg-card-hover)'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 16px 20px; color: var(--text-muted); font-weight: 600; font-size: 0.88rem;">
                        {{ $index + 1 }}
                    </td>
                    <td style="padding: 16px 20px;">
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <div style="width: 42px; height: 42px; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.82rem; flex-shrink: 0;">
                                {{ substr($produk->nama, 0, 2) }}
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="color: white; font-weight: 600; font-size: 0.9rem; margin-bottom: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $produk->nama }}
                                </div>
                                @if($produk->deskripsi)
                                <div style="color: var(--text-muted); font-size: 0.78rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ Str::limit($produk->deskripsi, 45) }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="padding: 16px 20px;">
                        <span style="background: rgba(59, 130, 246, 0.12); color: var(--primary); padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 600;">
                            {{ $produk->kategori->nama ?? '-' }}
                        </span>
                    </td>
                    <td style="padding: 16px 20px; text-align: right; color: var(--primary); font-weight: 700; font-size: 0.9rem;">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </td>
                    <td style="padding: 16px 20px; text-align: center;">
                        @if($isHabis)
                            <span style="background: rgba(239, 68, 68, 0.12); color: var(--danger); padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700;">
                                <i class="fas fa-times"></i> Habis
                            </span>
                        @elseif($isMenipis)
                            <span style="background: rgba(245, 158, 11, 0.12); color: var(--warning); padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700;">
                                <i class="fas fa-exclamation"></i> {{ $produk->stok }}
                            </span>
                        @else
                            <span style="background: rgba(16, 185, 129, 0.12); color: var(--success); padding: 5px 12px; border-radius: 6px; font-size: 0.78rem; font-weight: 700;">
                                <i class="fas fa-check"></i> {{ $produk->stok }}
                            </span>
                        @endif
                    </td>
                    <td style="padding: 16px 20px; text-align: right; color: var(--text-secondary); font-weight: 600; font-size: 0.88rem;">
                        Rp {{ number_format($nilaiStok, 0, ',', '.') }}
                    </td>
                    <td style="padding: 16px 20px; text-align: center;">
                        <div style="display: flex; gap: 8px; justify-content: center;">
                            <a href="{{ route('produk.edit', $produk->id) }}" 
                               style="width: 34px; height: 34px; background: rgba(245, 158, 11, 0.12); color: var(--warning); border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.2s;"
                               onmouseover="this.style.background='rgba(245, 158, 11, 0.2)'"
                               onmouseout="this.style.background='rgba(245, 158, 11, 0.12)'"
                               title="Edit">
                                <i class="fas fa-edit" style="font-size: 0.85rem;"></i>
                            </a>
                            <form action="{{ route('produk.destroy', $produk->id) }}" 
                                  method="POST" 
                                  style="display: inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus {{ $produk->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        style="width: 34px; height: 34px; background: rgba(239, 68, 68, 0.12); color: var(--danger); border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s;"
                                        onmouseover="this.style.background='rgba(239, 68, 68, 0.2)'"
                                        onmouseout="this.style.background='rgba(239, 68, 68, 0.12)'"
                                        title="Hapus">
                                    <i class="fas fa-trash" style="font-size: 0.85rem;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 60px 20px; color: var(--text-muted);">
                        <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.3; display: block;"></i>
                        <h4 style="color: white; margin: 0 0 8px 0; font-size: 1.1rem;">Tidak ada produk</h4>
                        <p style="margin: 0; font-size: 0.88rem;">
                            @if(request('search') || request('kategori') || request('stok'))
                                Coba ubah filter pencarian Anda
                            @else
                                Mulai dengan menambahkan produk baru
                            @endif
                        </p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($produks->count() > 0)
    <div style="padding: 16px 24px; border-top: 1px solid var(--border); background: var(--bg-input); display: flex; justify-content: space-between; align-items: center;">
        <div style="color: var(--text-muted); font-size: 0.82rem;">
            <i class="fas fa-coins" style="margin-right: 6px;"></i>
            Total nilai stok: <strong style="color: var(--primary);">Rp {{ number_format($totalStok * $produks->avg('harga'), 0, ',', '.') }}</strong>
        </div>
        <div style="color: var(--text-muted); font-size: 0.82rem;">
            <i class="fas fa-clock" style="margin-right: 6px;"></i>
            {{ now()->format('d M Y, H:i') }}
        </div>
    </div>
    @endif
</div>

<form id="filterForm" action="{{ route('produk.index') }}" method="GET" style="display: none;">
    <input type="hidden" name="search" value="{{ request('search') }}">
    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
    <input type="hidden" name="stok" value="{{ request('stok') }}">
</form>
@endsection