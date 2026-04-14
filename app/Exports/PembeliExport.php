<?php

namespace App\Exports;

use App\Models\pembelian;
use App\Models\DetailPembelian;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Font;

class PembeliExport implements FromCollection, WithHeadings, WithStyles, WithColumnFormatting, WithColumnWidths, WithTitle
{
    protected $judul;

    public function __construct($judul = 'Laporan Detail Pembelian')
    {
        $this->judul = $judul;
    }

    public function collection()
    {
        return DetailPembelian::join('pembelian', 'detail_pembelian.pembelian_id', '=', 'pembelian.id')
            ->join('produk', 'detail_pembelian.produk_id', '=', 'produk.id')
            ->select(
                'pembelian.id as pembelian_id',
                'pembelian.nama_pelanggan',
                'produk.id as produk_id',
                'produk.nama_produk',
                'detail_pembelian.qty',
                'detail_pembelian.harga',
                'pembelian.total_harga',
                'pembelian.diskon',
                'pembelian.total_bayar',
                'pembelian.kembalian'
            )
            ->get();
    }

    public function headings(): array
    {
        return [
            'Pembelian ID',
            'Nama Pelanggan',
            'Produk ID',
            'Nama Produk',
            'Qty',
            'Harga',
            'Total Harga',
            'Diskon',
            'Total Bayar',
            'Kembalian'
        ];
    }

    public function title(): string
    {
        return $this->judul ?? 'Laporan Detail Pembelian';
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow(); // 🚀 Otomatis detect row terakhir
        $highestRowWithHeader = $highestRow + 3; // +3 untuk judul

        return [
            // 1. JUDUL BESAR (Row 1)
            1 => [
                'font' => ['bold' => true, 'size' => 18, 'color' => ['rgb' => '1E40AF']],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E3A8A']
                ],
                
            ],

            // 2. SUBJUDUL (Row 2)
            2 => [
                'font' => ['italic' => true, 'size' => 12, 'color' => ['rgb' => '6B7280']],
                'alignment' => [ 'horizontal' => Alignment::HORIZONTAL_CENTER ]
            ],

            // 3. HEADER TABEL (Row 4)
            4 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E3A8A']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true
                ],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_MEDIUM]
                ]
            ],

            // 4. SEMUA DATA ROWS (Row 5 sampai akhir)
            "5:{$highestRowWithHeader}" => [ // ✅ Format BENAR
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true]
            ]
        ];
    }

    public function columnFormats(): array
    {
        return [
            'E' => '0',        // Qty
            'F' => '#,##0',    // Harga
            'G' => '#,##0',    // Total Harga
            'H' => '#,##0',    // Diskon
            'I' => '#,##0',    // Total Bayar
            'J' => '#,##0'     // Kembalian
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 13, 'B' => 22, 'C' => 13, 'D' => 28,
            'E' => 10, 'F' => 16, 'G' => 16, 'H' => 14, 
            'I' => 16, 'J' => 16
        ];
    }
}