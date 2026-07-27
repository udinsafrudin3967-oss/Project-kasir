<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    /**
     * Tampilkan halaman keranjang
     */
    public function index()
    {
        $keranjang = session()->get('keranjang', []);
        $total = 0;

        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        $pelanggans = Pelanggan::all();

        return view('keranjang.index', compact('keranjang', 'total', 'pelanggans'));
    }

    /**
     * Tambah produk ke keranjang
     */
   public function tambah(Request $request, $id)
{
    $produk = Produk::findOrFail($id);
    
    // ✅ CEK STOK SEBELUM TAMBAH
    if ($produk->stok <= 0) {
        return redirect()->route('keranjang.index')
            ->with('error', "Maaf, produk '{$produk->nama}' stok habis!");
    }
    
    $keranjang = session()->get('keranjang', []);
    
    // ✅ CEK JUMLAH DI KERANJANG + 1 TIDAK MELEBIHI STOK
    $qtyDiKeranjang = isset($keranjang[$id]) ? $keranjang[$id]['qty'] : 0;
    
    if ($qtyDiKeranjang + 1 > $produk->stok) {
        return redirect()->route('keranjang.index')
            ->with('error', "Stok tidak mencukupi! Sisa stok: {$produk->stok}");
    }
    
    if (isset($keranjang[$id])) {
        $keranjang[$id]['qty']++;
    } else {
        $keranjang[$id] = [
            'id' => $produk->id,
            'nama' => $produk->nama,
            'harga' => $produk->harga,
            'qty' => 1,
            'stok_tersedia' => $produk->stok, // Simpan info stok
        ];
    }
    
    session()->put('keranjang', $keranjang);
    return redirect()->route('keranjang.index')
        ->with('success', "Produk '{$produk->nama}' ditambahkan ke keranjang!");
}

    /**
     * Hapus produk dari keranjang
     */
    public function hapus($id)
    {
        $keranjang = session()->get('keranjang', []);
        unset($keranjang[$id]);
        session()->put('keranjang', $keranjang);
        return redirect()->route('keranjang.index');
    }

    /**
     * Update qty produk di keranjang
     */
    public function updateQty($id, $action)
    {
        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$id])) {
            if ($action === 'tambah') {
                $keranjang[$id]['qty']++;
            } elseif ($action === 'kurang') {
                $keranjang[$id]['qty']--;
                if ($keranjang[$id]['qty'] <= 0) {
                    unset($keranjang[$id]);
                }
            }
            session()->put('keranjang', $keranjang);
        }

        return redirect()->route('keranjang.index');
    }

    /**
     * Proses transaksi
     */
    public function proses(Request $request)
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang kosong!');
        }

        // Validasi input
        $request->validate([
            'nama_pelanggan' => 'nullable|string|max:255',
            'email_pelanggan' => 'nullable|email|max:255',
            'telepon_pelanggan' => 'nullable|string|max:20',
            'pelanggan_id' => 'nullable|exists:pelanggans,id',
            'bayar' => 'required|numeric|min:1',
        ]);

        // Hitung total
        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        $bayar = (int) $request->bayar;

        if ($bayar < $total) {
            return redirect()->route('keranjang.index')->with('error', 'Uang bayar kurang!');
        }

        // Tentukan pelanggan_id dengan logika cerdas
        $pelangganId = null;

        if ($request->filled('pelanggan_id')) {
            // Opsi 1: Gunakan pelanggan yang dipilih dari dropdown
            $pelangganId = $request->pelanggan_id;

        } elseif ($request->filled('email_pelanggan')) {
            // Opsi 2: Cek apakah email sudah ada di database
            $pelangganExisting = Pelanggan::where('email', $request->email_pelanggan)->first();

            if ($pelangganExisting) {
                // Email sudah ada → gunakan pelanggan existing
                $pelangganId = $pelangganExisting->id;

                // Update data jika ada perubahan
                $updateData = [];
                if ($request->filled('nama_pelanggan')) {
                    $updateData['nama'] = $request->nama_pelanggan;
                }
                if ($request->filled('telepon_pelanggan')) {
                    $updateData['telepon'] = $request->telepon_pelanggan;
                }
                if (!empty($updateData)) {
                    $pelangganExisting->update($updateData);
                }
            } else {
                // Email belum ada → buat pelanggan baru
                $pelangganBaru = Pelanggan::create([
                    'nama' => $request->nama_pelanggan ?: 'Customer',
                    'email' => $request->email_pelanggan,
                    'telepon' => $request->telepon_pelanggan,
                    'alamat' => null,
                ]);
                $pelangganId = $pelangganBaru->id;
            }

        } elseif ($request->filled('nama_pelanggan')) {
            // Opsi 3: Hanya nama diisi → generate email unik
            $emailUnik = strtolower(str_replace(' ', '.', $request->nama_pelanggan)) . '_' . time() . '@customer.com';

            $pelangganBaru = Pelanggan::create([
                'nama' => $request->nama_pelanggan,
                'email' => $emailUnik,
                'telepon' => $request->telepon_pelanggan,
                'alamat' => null,
            ]);
            $pelangganId = $pelangganBaru->id;
        }

        // Database Transaction
        DB::beginTransaction();

        try {
            // 1. Buat pesanan baru
            $pesanan = Pesanan::create([
                'kode_pesanan' => 'TRX-' . date('YmdHis'),
                'user_id' => auth()->id(),
                'pelanggan_id' => $pelangganId,
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $bayar - $total,
                'status' => 'completed',
            ]);

            // 2. Simpan detail pesanan & kurangi stok
            foreach ($keranjang as $item) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $item['id'],
                    'nama_produk' => $item['nama'],
                    'harga' => $item['harga'],
                    'qty' => $item['qty'],
                    'subtotal' => $item['harga'] * $item['qty'],
                ]);

                // Kurangi stok produk
                $produk = Produk::find($item['id']);
                $produk->stok -= $item['qty'];
                $produk->save();
            }

            DB::commit();
            session()->forget('keranjang');

            return redirect()->route('pesanan.struk', $pesanan->id)->with('success', 'Transaksi berhasil!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('keranjang.index')->with('error', 'Gagal transaksi: ' . $e->getMessage());
        }
    }
}