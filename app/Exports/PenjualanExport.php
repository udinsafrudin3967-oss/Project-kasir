<?php

namespace App\Exports;

use App\Models\Pesanan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PenjualanExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, WithColumnWidths, WithEvents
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
            $pesanan->total,
            $pesanan->bayar,
            $pesanan->kembalian,
            ucfirst($pesanan->status)
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style untuk header (baris 1)
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '10B981'], // Warna hijau
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,   // No
            'B' => 22,  // Kode Pesanan
            'C' => 18,  // Tanggal
            'D' => 18,  // Pelanggan
            'E' => 12,  // Kasir
            'F' => 18,  // Total
            'G' => 18,  // Bayar
            'H' => 18,  // Kembalian
            'I' => 14,  // Status
        ];
    }

    public function title(): string
    {
        return 'Laporan Penjualan';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // Format kolom Total, Bayar, Kembalian sebagai Currency (Rp)
                $sheet->getStyle('F2:I' . ($sheet->getHighestRow()))
                    ->getNumberFormat()
                    ->setFormatCode('Rp #,##0');
                
                // Format kolom Tanggal
                $sheet->getStyle('C2:C' . $sheet->getHighestRow())
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // Format kolom No
                $sheet->getStyle('A2:A' . $sheet->getHighestRow())
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // Format kolom Status
                $sheet->getStyle('I2:I' . $sheet->getHighestRow())
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // Tambahkan border ke semua cell yang ada data
                $lastRow = $sheet->getHighestRow();
                $lastCol = 'I';
                $range = "A1:{$lastCol}{$lastRow}";
                
                $sheet->getStyle($range)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                
                // Freeze top row (header tetap terlihat saat scroll)
                $sheet->freezePane('A2');
                
                // Auto-filter untuk header
                $sheet->setAutoFilter("A1:{$lastCol}1");
            },
        ];
    }
}