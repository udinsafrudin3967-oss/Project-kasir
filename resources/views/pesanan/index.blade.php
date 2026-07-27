@extends('layouts.app')

@section('title', 'Riwayat Pesanan - TechZone POS')
@section('page-title', 'Riwayat Pesanan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Riwayat</h2>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanans as $pesanan)
                <tr>
                    <td>{{ $pesanan->kode_pesanan }}</td>
                    <td>{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $pesanan->pelanggan->nama ?? 'Umum' }}</td>
                    <td>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                    <td>
                        @if($pesanan->status == 'completed')
                            <span class="badge badge-success">Selesai</span>
                        @elseif($pesanan->status == 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @else
                            <span class="badge badge-danger">Dibatalkan</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('pesanan.show', $pesanan->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px;">
                        Belum ada pesanan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection