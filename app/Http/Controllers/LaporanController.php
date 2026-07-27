<?php

namespace App\Http\Controllers;

use App\Exports\PenjualanExport;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function exportExcel(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $fileName = 'Laporan_Penjualan_' . date('Y-m-d') . '.xlsx';

        return Excel::download(
            new PenjualanExport($request->start_date, $request->end_date),
            $fileName
        );
    }
}