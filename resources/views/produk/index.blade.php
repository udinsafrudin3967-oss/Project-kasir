@extends('layouts.app')

@section('title', 'Produk - TechZone POS')
@section('page-title', 'Produk')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Daftar Produk</h2>
        <a href="{{ route('produk.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>
    <div class="table-container">
        <table>
    <thead>
        <tr>
            <th>NO</th>  <!-- ← Ganti dari ID ke NO -->
            <th>NAMA</th>
            <th>KATEGORI</th>
            <th>HARGA</th>
            <th>STOK</th>
            <th>AKSI</th>
        </tr>
    </thead>
    <tbody>
        @forelse($produks as $index => $produk)
        <tr>
            <td>{{ $index + 1 }}</td>  <!-- ← Nomor urut otomatis -->
            <td>{{ $produk->nama }}</td>
            ...
                    <td>{{ $produk->kategori->nama }}</td>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td>
                        @if($produk->stok == 0)
                            <span class="badge badge-danger">Habis</span>
                        @elseif($produk->stok <= 5)
                            <span class="badge badge-warning">{{ $produk->stok }}</span>
                        @else
                            <span class="badge badge-success">{{ $produk->stok }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px;">
                        Belum ada produk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection