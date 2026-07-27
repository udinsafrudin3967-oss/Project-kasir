@extends('layouts.app')

@section('title', 'Keranjang Belanja - TechZone POS')
@section('page-title', 'Keranjang Belanja')

@section('content')
<div class="card">
    <div class="card-header">
        
    </div>
    
    @if(empty($keranjang))
    <div style="text-align: center; padding: 40px; color: #9ca3af;">
        <i class="fas fa-shopping-cart" style="font-size: 3rem; margin-bottom: 20px;"></i>
        <p>Keranjang kosong</p>
        <a href="{{ route('katalog.index') }}" class="btn btn-primary" style="margin-top: 20px;">
            <i class="fas fa-store"></i> Belanja Sekarang
        </a>
    </div>
    @else
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>PRODUK</th>
                    <th>HARGA</th>
                    <th>QTY</th>
                    <th>SUBTOTAL</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($keranjang as $item)
                <tr>
                    <td style="font-weight: 600;">{{ $item['nama'] }}</td>
                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <a href="{{ route('keranjang.updateQty', ['id' => $item['id'], 'action' => 'kurang']) }}" 
                               class="btn btn-sm" 
                               style="background: #f59e0b; color: white;">
                                <i class="fas fa-minus"></i>
                            </a>
                            <span style="color: white; min-width: 30px; text-align: center;">{{ $item['qty'] }}</span>
                            <a href="{{ route('keranjang.updateQty', ['id' => $item['id'], 'action' => 'tambah']) }}" 
                               class="btn btn-sm" 
                               style="background: #10b981; color: white;">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>
                    </td>
                    <td style="font-weight: 600;">Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('keranjang.hapus', $item['id']) }}" 
                           class="btn btn-sm" 
                           style="background: #ef4444; color: white;"
                           onclick="return confirm('Hapus item ini?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Total & Form Pembayaran -->
    <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #2d3748;">
        <h3 style="color: white; margin-bottom: 20px; font-size: 1.5rem;">
            Total: Rp {{ number_format($total, 0, ',', '.') }}
        </h3>

        <!-- ✅ FORM YANG BENAR -->
        <form action="{{ route('keranjang.proses') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="pelanggan_input">
                    Pelanggan (Opsional)
                </label>
                <input type="text" 
                       name="nama_pelanggan" 
                       id="nama_pelanggan" 
                       class="form-control" 
                       placeholder="Ketik nama pelanggan baru..."
                       value="{{ old('nama_pelanggan') }}">
                
                <small style="color: #9ca3af; margin-top: 5px; display: block;">
                    Atau pilih pelanggan yang sudah terdaftar:
                </small>

                 <select name="pelanggan_id" id="pelanggan_id" class="form-control" style="margin-top: 5px;">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id }}" 
                            {{ old('pelanggan_id') == $pelanggan->id ? 'selected' : '' }}>
                        {{ $pelanggan->nama }}
                    </option>
                    @endforeach
                </select>

                <input type="email" 
           name="email_pelanggan" 
           id="email_pelanggan" 
           class="form-control" 
           placeholder="Email pelanggan (opsional)..."
           value="{{ old('email_pelanggan') }}"
           style="margin-top: 10px;">

           <input type="text" 
           name="telepon_pelanggan" 
           id="telepon_pelanggan" 
           class="form-control" 
           placeholder="Nomor telepon (opsional)..."
           value="{{ old('telepon_pelanggan') }}"
           style="margin-top: 10px;">
    
                
               
            </div>

            <div class="form-group">
                <label for="bayar">Uang Bayar <span style="color: #ef4444;">*</span></label>
                <input type="number" 
                       name="bayar" 
                       id="bayar" 
                       class="form-control" 
                       placeholder="Masukkan uang bayar"
                       value="{{ old('bayar') }}"
                       required
                       min="{{ $total }}">
                @error('bayar')
                    <div class="error-text" style="margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-check-circle"></i> Proses Transaksi
                </button>
                <a href="{{ route('katalog.index') }}" class="btn" style="flex: 1; background: #2d3748; color: #9ca3af;">
                    <i class="fas fa-arrow-left"></i> Kembali Belanja
                </a>

                
            </div>
        </form>
    </div>
    @endif
</div>
@endsection