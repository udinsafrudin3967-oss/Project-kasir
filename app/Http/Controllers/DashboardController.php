<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Kategori;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik
        $totalPenjualan = Pesanan::where('status', 'completed')->sum('total');
        $totalPesanan = Pesanan::where('status', 'completed')->count();
        $totalProduk = Produk::count();
        $totalPelanggan = Pelanggan::count();
        
        // Grafik 7 hari terakhir
        $chartLabels = [];
        $chartData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subDays($i);
            $chartLabels[] = $tanggal->format('D, d');
            
            $penjualan = Pesanan::where('status', 'completed')
                ->whereDate('created_at', $tanggal)
                ->sum('total');
            
            $chartData[] = $penjualan;
        }
        
        // Kategori terlaris - PERBAIKAN DI SINI
        $kategoriTerlaris = Kategori::withCount(['produks as total_terjual' => function($query) {
            $query->select(DB::raw('COALESCE(SUM(detail_pesanans.qty), 0)'))
                  ->join('detail_pesanans', 'produks.id', '=', 'detail_pesanans.produk_id')
                  ->join('pesanans', 'detail_pesanans.pesanan_id', '=', 'pesanans.id')
                  ->where('pesanans.status', 'completed');
        }])->get();
        
        return view('dashboard', compact(
            'totalPenjualan',
            'totalPesanan',
            'totalProduk',
            'totalPelanggan',
            'chartLabels',
            'chartData',
            'kategoriTerlaris'
        ));
    }
}