<?php

namespace App\Exports;

use App\Models\Produk;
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

class ProdukExport implements FromCollection, WithHeadings, WithStyles, WithColumnFormatting, WithColumnWidths, WithTitle
{
    protected $judul;

    public function __construct($judul = 'Laporan Data Produk')
    {
        $this->judul = $judul;
    }

    public function collection()
    {
        return Produk::select('nama_produk', 'harga', 'stok')->get();
    }

    public function headings(): array
    {
        return ['Nama Produk', 'Harga', 'Stok'];
    }

    public function title(): string
    {
        return $this->judul ?? 'Data Produk';
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();
        $highestRowWithHeader = $highestRow + 3;

        return [
            // 1. JUDUL BESAR (Row 1)
            1 => [
                'font' => ['bold' => true, 'size' => 18, 'color' => ['rgb' => '10B981']],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ],

            // 2. SUBJUDUL (Row 2)
            2 => [
                'font' => ['italic' => true, 'size' => 12, 'color' => ['rgb' => '6B7280']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ],

            // 3. HEADER TABEL (Row 4) - HIJAU EMERALD
            4 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '10B981'] // Emerald Green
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

            // 4. SEMUA DATA ROWS
            "5:{$highestRowWithHeader}" => [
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
            'B' => '"Rp" #,##0',  // Harga: Rp 25.000
            'C' => '0'            // Stok: 50
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 35,  // Nama Produk (Lebar)
            'B' => 18,  // Harga
            'C' => 12   // Stok
        ];
    }
}