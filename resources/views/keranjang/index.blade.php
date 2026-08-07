@extends('layouts.app')

@section('title', 'Keranjang Belanja - TechZone POS')
@section('page-title', 'Keranjang Belanja')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Keranjang Belanja</h2>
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
                    <th>STOK</th>
                    <th>QTY</th>
                    <th>SUBTOTAL</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($keranjang as $item)
                @php
                    $produk = \App\Models\Produk::find($item['id']);
                    $stokTersedia = $produk ? $produk->stok : 0;
                    $melebihiStok = $item['qty'] > $stokTersedia;
                @endphp
                <tr style="{{ $melebihiStok ? 'background: rgba(239, 68, 68, 0.1);' : '' }}">
                    <td style="font-weight: 600;">{{ $item['nama'] }}</td>
                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td>
                        @if($stokTersedia <= 0)
                            <span class="badge badge-danger">Habis</span>
                        @elseif($stokTersedia <= 5)
                            <span class="badge badge-warning">{{ $stokTersedia }}</span>
                        @else
                            <span class="badge badge-success">{{ $stokTersedia }}</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            @if($item['qty'] > 1)
                                <a href="{{ route('keranjang.updateQty', ['id' => $item['id'], 'action' => 'kurang']) }}" class="btn btn-sm" style="background: #f59e0b; color: white;">-</a>
                            @else
                                <span style="width: 30px; text-align: center; color: #6b7280;">-</span>
                            @endif
                            
                            <span style="color: white; min-width: 30px; text-align: center; font-weight: 600;">{{ $item['qty'] }}</span>
                            
                            @if($item['qty'] < $stokTersedia)
                                <a href="{{ route('keranjang.updateQty', ['id' => $item['id'], 'action' => 'tambah']) }}" class="btn btn-sm" style="background: #10b981; color: white;">+</a>
                            @else
                                <span style="color: #ef4444; font-size: 0.85rem;">Max</span>
                            @endif
                        </div>
                    </td>
                    <td style="font-weight: 600;">Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('keranjang.hapus', $item['id']) }}" class="btn btn-sm" style="background: #ef4444; color: white;" onclick="return confirm('Hapus item ini?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @php
        $adaYangMelebihiStok = false;
        foreach($keranjang as $item) {
            $produk = \App\Models\Produk::find($item['id']);
            if ($produk && $item['qty'] > $produk->stok) {
                $adaYangMelebihiStok = true;
                break;
            }
        }
    @endphp

    @if($adaYangMelebihiStok)
    <div class="alert" style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 15px; border-radius: 8px; margin-top: 20px;">
        <i class="fas fa-exclamation-triangle"></i> 
        <strong>Perhatian!</strong> Ada produk yang jumlahnya melebihi stok tersedia. Silakan kurangi qty terlebih dahulu.
    </div>
    @endif

    <!-- INI ADALAH FORM YANG BENAR. JANGAN HAPUS TAG <form> DAN </form> -->
    <!-- Total & Form Pembayaran -->
<div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #2d3748;">
    <h3 style="color: white; margin-bottom: 20px; font-size: 1.5rem;">
        Total: Rp {{ number_format($total, 0, ',', '.') }}
    </h3>

    <form action="{{ route('keranjang.proses') }}" method="POST">
        @csrf
        
        <!-- Informasi Pelanggan -->
        <div style="background: rgba(16, 185, 129, 0.05); padding: 20px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #10b981;">
            <h4 style="color: white; margin-bottom: 15px; font-size: 1.1rem;">
                <i class="fas fa-user"></i> Informasi Pelanggan
            </h4>
            
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="nama_pelanggan" style="color: #9ca3af; display: block; margin-bottom: 5px;">
                    Nama Pelanggan <span style="color: #ef4444;">*</span>
                </label>
                <input type="text" 
                       name="nama_pelanggan" 
                       id="nama_pelanggan" 
                       class="form-control" 
                       placeholder="Ketik nama pelanggan baru..."
                       value="{{ old('nama_pelanggan') }}"
                       required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div class="form-group">
                    <label for="email_pelanggan" style="color: #9ca3af; display: block; margin-bottom: 5px;">
                        Email Pelanggan <span style="color: #ef4444;"></span>
                    </label>
                    <input type="email" 
                           name="email_pelanggan" 
                           id="email_pelanggan" 
                           class="form-control" 
                           placeholder="email@contoh.com"
                           value="{{ old('email_pelanggan') }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="telepon_pelanggan" style="color: #9ca3af; display: block; margin-bottom: 5px;">
                        Nomor Telepon <span style="color: #ef4444;"></span>
                    </label>
                    <input type="tel" 
                           name="telepon_pelanggan" 
                           id="telepon_pelanggan" 
                           class="form-control" 
                           placeholder="081234567890"
                           value="{{ old('telepon_pelanggan') }}"
                           required>
                </div>
            </div>

            <div style="border-top: 1px solid #2d3748; padding-top: 15px; margin-top: 15px;">
                <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 10px;">
                    <i class="fas fa-info-circle"></i> Atau pilih pelanggan yang sudah terdaftar:
                </p>
                <select name="pelanggan_id" id="pelanggan_id" class="form-control">
                    <option value="">-- Pilih Pelanggan Terdaftar --</option>
                    @foreach($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id }}" 
                            data-nama="{{ $pelanggan->nama }}"
                            data-email="{{ $pelanggan->email }}"
                            data-telepon="{{ $pelanggan->telepon }}"
                            {{ old('pelanggan_id') == $pelanggan->id ? 'selected' : '' }}>
                        {{ $pelanggan->nama }} - {{ $pelanggan->email }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Uang Bayar -->
        <div class="form-group">
            <label for="bayar" style="color: white; display: block; margin-bottom: 5px;">
                Uang Bayar <span style="color: #ef4444;">*</span>
            </label>
            <input type="number" 
                   name="bayar" 
                   id="bayar" 
                   class="form-control" 
                   placeholder="Masukkan uang bayar"
                   value="{{ old('bayar') }}"
                   required 
                   min="{{ $total }}">
            @error('bayar')
                <div class="error-text" style="color: #ef4444; margin-top: 5px; font-size: 0.9rem;">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Tombol -->
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <a href="{{ route('katalog.index') }}" 
               class="btn" 
               style="flex: 1; background: #2d3748; color: #9ca3af; text-align: center; text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Kembali Belanja
            </a>
            
            <button type="submit" 
                    class="btn btn-primary" 
                    style="flex: 1;"
                    {{ $adaYangMelebihiStok ? 'disabled' : '' }}>
                <i class="fas fa-check-circle"></i> Proses Transaksi
            </button>
        </div>
    </form>
</div>

<script>
// Auto-fill form ketika pilih pelanggan terdaftar
document.getElementById('pelanggan_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    
    if (this.value) {
        // Isi field dengan data pelanggan yang dipilih
        document.getElementById('nama_pelanggan').value = selectedOption.dataset.nama || '';
        document.getElementById('email_pelanggan').value = selectedOption.dataset.email || '';
        document.getElementById('telepon_pelanggan').value = selectedOption.dataset.telepon || '';
        
        // Disable input (optional - hapus jika ingin tetap bisa edit)
        document.getElementById('nama_pelanggan').readOnly = true;
        document.getElementById('email_pelanggan').readOnly = true;
        document.getElementById('telepon_pelanggan').readOnly = true;
    } else {
        // Kosongkan field jika tidak ada pilihan
        document.getElementById('nama_pelanggan').value = '';
        document.getElementById('email_pelanggan').value = '';
        document.getElementById('telepon_pelanggan').value = '';
        
        // Enable input
        document.getElementById('nama_pelanggan').readOnly = false;
        document.getElementById('email_pelanggan').readOnly = false;
        document.getElementById('telepon_pelanggan').readOnly = false;
    }
});
</script>
    @endif
</div>
@endsection