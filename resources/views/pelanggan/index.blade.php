@extends('layouts.app')

@section('title', 'Pelanggan - TechZone POS')
@section('page-title', 'Daftar Pelanggan')

@section('content')
<div class="card">
    <div class="card-header">
        
        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Pelanggan
        </a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>NO</th>  
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Total Pesanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggans as $index => $pelanggan)  <!-- ← Tambah $index -->
                <tr>
                    <td>{{ $index + 1 }}</td>  <!-- ← Nomor urut -->
                    <td>{{ $pelanggan->nama }}</td>
                    <td>{{ $pelanggan->email }}</td>
                    <td>{{ $pelanggan->telepon ?? '-' }}</td>
                    <td>
                        <span class="badge badge-success">
                            {{ $pelanggan->pesanans_count }} pesanan
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('pelanggan.edit', $pelanggan->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('pelanggan.destroy', $pelanggan->id) }}" method="POST" style="display: inline;">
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
                        Belum ada pelanggan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection