@extends('layouts.app')

@section('title', 'Detail Pesanan - TechZone POS')
@section('page-title', 'Detail Pesanan')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h2>Detail Pesanan</h2>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('pesanan.struk', $pesanan->id) }}" class="btn btn-primary">
                <i class="fas fa-receipt"></i> Lihat Struk
            </a>
            <a href="{{ route('pesanan.index') }}" class="btn btn-danger">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    
    <div style="padding: 30px;">
        <!-- Info Pesanan -->
        <div style="background: #0f1419; border-radius: 12px; padding: 25px; margin-bottom: 25px;">
            <h3 style="color: white; margin-bottom: 20px; font-size: 1.3rem;">
                <i class="fas fa-info-circle" style="color: #10b981;"></i> Informasi Pesanan
            </h3>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                <div>
                    <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 5px;">Kode Pesanan</p>
                    <p style="color: white; font-size: 1.1rem; font-weight: 600;">{{ $pesanan->kode_pesanan }}</p>
                </div>
                
                <div>
                    <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 5px;">Tanggal</p>
                    <p style="color: white; font-size: 1.1rem;">{{ $pesanan->created_at->format('d/m/Y H:i') }}</p>
                </div>
                
                <div>
                    <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 5px;">Kasir</p>
                    <p style="color: white; font-size: 1.1rem;">{{ $pesanan->user->name }}</p>
                </div>
                
                <div>
                    <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 5px;">Pelanggan</p>
                    <p style="color: white; font-size: 1.1rem;">
                        {{ $pesanan->pelanggan->nama ?? 'Umum' }}
                    </p>
                </div>
                
                <div>
                    <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 5px;">Status</p>
                    <p>
                        @if($pesanan->status == 'completed')
                            <span class="badge badge-success">Selesai</span>
                        @elseif($pesanan->status == 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @else
                            <span class="badge badge-danger">Dibatalkan</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Detail Produk -->
        <div style="background: #0f1419; border-radius: 12px; padding: 25px; margin-bottom: 25px;">
            <h3 style="color: white; margin-bottom: 20px; font-size: 1.3rem;">
                <i class="fas fa-box" style="color: #10b981;"></i> Detail Produk
            </h3>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>PRODUK</th>
                            <th>HARGA</th>
                            <th>QTY</th>
                            <th>SUBTOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesanan->details as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td style="font-weight: 600;">{{ $detail->nama_produk }}</td>
                            <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                            <td>{{ $detail->qty }}</td>
                            <td style="font-weight: 600;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: #9ca3af;">
                                Tidak ada detail produk
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Ringkasan Pembayaran -->
        <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; padding: 30px;">
            <h3 style="color: white; margin-bottom: 25px; font-size: 1.5rem; text-align: center;">
                <i class="fas fa-calculator"></i> Ringkasan Pembayaran
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: rgba(255,255,255,0.1); border-radius: 8px;">
                    <span style="color: white; font-size: 1.1rem;">Total Belanja</span>
                    <span style="color: white; font-size: 1.5rem; font-weight: 700;">
                        Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: rgba(255,255,255,0.1); border-radius: 8px;">
                    <span style="color: white; font-size: 1.1rem;">Uang Bayar</span>
                    <span style="color: white; font-size: 1.3rem; font-weight: 600;">
                        Rp {{ number_format($pesanan->bayar, 0, ',', '.') }}
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: rgba(255,255,255,0.2); border-radius: 8px; border: 2px solid rgba(255,255,255,0.3);">
                    <span style="color: white; font-size: 1.2rem; font-weight: 600;">Kembalian</span>
                    <span style="color: white; font-size: 1.8rem; font-weight: 700;">
                        Rp {{ number_format($pesanan->kembalian, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <a href="{{ route('pesanan.struk', $pesanan->id) }}" class="btn btn-primary" style="flex: 1; justify-content: center;">
                <i class="fas fa-receipt"></i> Cetak Struk
            </a>
            <a href="{{ route('pesanan.index') }}" class="btn btn-danger" style="flex: 1; justify-content: center;">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection