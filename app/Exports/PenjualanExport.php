<?php

namespace App\Exports;

use App\Models\Pesanan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PenjualanExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = Pesanan::with(['pelanggan', 'user']);
        
        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }
        
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }
        
        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Pesanan',
            'Tanggal',
            'Pelanggan',
            'Kasir',
            'Total',
            'Bayar',
            'Kembalian',
            'Status'
        ];
    }

    public function map($pesanan): array
    {
        static $no = 0;
        $no++;
        
        return [
            $no,
            $pesanan->kode_pesanan,
            $pesanan->created_at->format('d/m/Y H:i'),
            $pesanan->pelanggan->nama ?? 'Umum',
            $pesanan->user->name,
            'Rp ' . number_format($pesanan->total, 0, ',', '.'),
            'Rp ' . number_format($pesanan->bayar, 0, ',', '.'),
            'Rp ' . number_format($pesanan->kembalian, 0, ',', '.'),
            ucfirst($pesanan->status)
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }

    public function title(): string
    {
        return 'Laporan Penjualan';
    }
}