<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['user', 'pelanggan', 'details'])->latest()->get();
        return view('pesanan.index', compact('pesanans'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'pelanggan', 'details.produk']);
        return view('pesanan.show', compact('pesanan'));
    }

    public function struk(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'pelanggan', 'details']);
        return view('pesanan.struk', compact('pesanan'));
    }
}