@extends('layouts.app')

@section('title', 'Struk Pesanan - TechZone POS')
@section('page-title', 'Struk Pembayaran')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="text-align: center; padding: 20px 0; border-bottom: 2px dashed #2d3748; margin-bottom: 20px;">
        <h2 style="color: white; margin-bottom: 5px;">TechZone</h2>
        <p style="color: #9ca3af; font-size: 0.9rem;">Computer Store</p>
        <p style="color: #9ca3af; font-size: 0.85rem; margin-top: 10px;">
            Jl. Teknologi No. 123, Jakarta<br>
            Telp: 021-12345678
        </p>
    </div>

    <div style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span style="color: #9ca3af;">No. Struk</span>
            <span style="color: white; font-weight: 600;">{{ $pesanan->kode_pesanan }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span style="color: #9ca3af;">Tanggal</span>
            <span style="color: white;">{{ $pesanan->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span style="color: #9ca3af;">Kasir</span>
            <span style="color: white;">{{ $pesanan->user->name }}</span>
        </div>
        @if($pesanan->pelanggan)
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span style="color: #9ca3af;">Pelanggan</span>
            <span style="color: white;">{{ $pesanan->pelanggan->nama }}</span>
        </div>
        @endif
    </div>

    <div style="border-top: 2px dashed #2d3748; border-bottom: 2px dashed #2d3748; padding: 20px 0; margin-bottom: 20px;">
        <table style="width: 100%;">
            <thead>
                <tr style="border-bottom: 1px solid #2d3748;">
                    <th style="text-align: left; padding: 10px 0; color: #9ca3af;">Item</th>
                    <th style="text-align: center; padding: 10px 0; color: #9ca3af;">Qty</th>
                    <th style="text-align: right; padding: 10px 0; color: #9ca3af;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanan->details as $detail)
                <tr>
                    <td style="padding: 10px 0; color: white;">
                        <div style="font-weight: 600;">{{ $detail->nama_produk }}</div>
                        <div style="font-size: 0.85rem; color: #9ca3af;">@ Rp {{ number_format($detail->harga, 0, ',', '.') }}</div>
                    </td>
                    <td style="text-align: center; padding: 10px 0; color: white;">{{ $detail->qty }}</td>
                    <td style="text-align: right; padding: 10px 0; color: white; font-weight: 600;">
                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 1.1rem;">
            <span style="color: white; font-weight: 600;">Total</span>
            <span style="color: #10b981; font-weight: 700; font-size: 1.3rem;">
                Rp {{ number_format($pesanan->total, 0, ',', '.') }}
            </span>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span style="color: #9ca3af;">Bayar</span>
            <span style="color: white;">Rp {{ number_format($pesanan->bayar, 0, ',', '.') }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span style="color: #9ca3af;">Kembalian</span>
            <span style="color: white;">Rp {{ number_format($pesanan->kembalian, 0, ',', '.') }}</span>
        </div>
    </div>

    <div style="text-align: center; padding-top: 20px; border-top: 2px dashed #2d3748;">
        <p style="color: #9ca3af; margin-bottom: 20px;">
            Terima kasih atas kunjungan Anda!<br>
            Barang yang sudah dibeli tidak dapat ditukar
        </p>
    </div>

    <div style="display: flex; gap: 10px; margin-top: 30px;">
        <button onclick="window.print()" class="btn btn-primary" style="flex: 1; justify-content: center;">
            <i class="fas fa-print"></i> Cetak Struk
        </button>
        <a href="{{ route('pesanan.index') }}" class="btn btn-danger" style="flex: 1; justify-content: center;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<style>
    @media print {
        .sidebar, .topbar, .btn {
            display: none !important;
        }
        
        .main-content {
            margin-left: 0 !important;
        }
        
        .card {
            box-shadow: none !important;
            border: none !important;
        }
        
        body {
            background: white !important;
            color: black !important;
        }
    }
</style>
@endsection
