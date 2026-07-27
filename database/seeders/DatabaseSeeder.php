<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@techzone.id',
            'password' => bcrypt('admin123'),
            'role' => 'admin'
        ]);

        // Create Kasir User
        User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@techzone.id',
            'password' => bcrypt('kasir123'),
            'role' => 'kasir'
        ]);

        // Create Categories
        $kategoris = [
            ['nama' => 'Laptop', 'slug' => 'laptop', 'icon' => 'fa-laptop'],
            ['nama' => 'Komputer', 'slug' => 'komputer', 'icon' => 'fa-desktop'],
            ['nama' => 'Aksesoris', 'slug' => 'aksesoris', 'icon' => 'fa-keyboard'],
            ['nama' => 'Monitor', 'slug' => 'monitor', 'icon' => 'fa-tv'],
            ['nama' => 'Networking', 'slug' => 'networking', 'icon' => 'fa-network-wired'],
        ];

        foreach ($kategoris as $kat) {
            Kategori::create($kat);
        }

        // Create Products
        $produkData = [
            ['nama' => 'Laptop ASUS ROG', 'kategori' => 1, 'harga' => 15000000, 'stok' => 10],
            ['nama' => 'Laptop Lenovo ThinkPad', 'kategori' => 1, 'harga' => 12000000, 'stok' => 15],
            ['nama' => 'PC Gaming Ryzen 7', 'kategori' => 2, 'harga' => 18000000, 'stok' => 5],
            ['nama' => 'PC Office Intel i5', 'kategori' => 2, 'harga' => 8000000, 'stok' => 20],
            ['nama' => 'Keyboard Mechanical', 'kategori' => 3, 'harga' => 500000, 'stok' => 50],
            ['nama' => 'Mouse Gaming Logitech', 'kategori' => 3, 'harga' => 350000, 'stok' => 100],
            ['nama' => 'Monitor LG 24"', 'kategori' => 4, 'harga' => 2500000, 'stok' => 30],
            ['nama' => 'Monitor Samsung 27"', 'kategori' => 4, 'harga' => 3500000, 'stok' => 25],
            ['nama' => 'Router TP-Link', 'kategori' => 5, 'harga' => 450000, 'stok' => 40],
            ['nama' => 'Switch Network 8 Port', 'kategori' => 5, 'harga' => 650000, 'stok' => 35],
        ];

        foreach ($produkData as $produk) {
            Produk::create([
                'nama' => $produk['nama'],
                'slug' => Str::slug($produk['nama']),
                'kategori_id' => $produk['kategori'],
                'harga' => $produk['harga'],
                'stok' => $produk['stok'],
                'deskripsi' => 'Produk berkualitas tinggi',
            ]);
        }

        // Create Pelanggan
        $pelangganData = [
            ['nama' => 'Budi Santoso', 'email' => 'budi@email.com', 'telepon' => '081234567890'],
            ['nama' => 'Siti Aminah', 'email' => 'siti@email.com', 'telepon' => '081234567891'],
            ['nama' => 'Ahmad Rizki', 'email' => 'ahmad@email.com', 'telepon' => '081234567892'],
        ];

        foreach ($pelangganData as $pel) {
            Pelanggan::create($pel);
        }

        // Create Dummy Pesanan (7 hari terakhir)
        $user = User::where('email', 'admin@techzone.id')->first();
        
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subDays($i);
            $jumlahTransaksi = rand(2, 5);
            
            for ($j = 0; $j < $jumlahTransaksi; $j++) {
                $produk = Produk::inRandomOrder()->first();
                $qty = rand(1, 3);
                $total = $produk->harga * $qty;
                
                $pesanan = Pesanan::create([
                    'kode_pesanan' => 'TRX-' . $tanggal->format('Ymd') . '-' . str_pad($j+1, 3, '0', STR_PAD_LEFT),
                    'user_id' => $user->id,
                    'pelanggan_id' => Pelanggan::inRandomOrder()->first()->id,
                    'total' => $total,
                    'bayar' => $total,
                    'kembalian' => 0,
                    'status' => 'completed',
                    'created_at' => $tanggal,
                    'updated_at' => $tanggal,
                ]);

                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $produk->id,
                    'nama_produk' => $produk->nama,
                    'harga' => $produk->harga,
                    'qty' => $qty,
                    'subtotal' => $total,
                    'created_at' => $tanggal,
                    'updated_at' => $tanggal,
                ]);
            }
        }
    }
}