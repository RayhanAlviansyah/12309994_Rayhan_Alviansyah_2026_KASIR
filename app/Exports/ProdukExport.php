<?php

namespace App\Exports;

use App\Models\Produk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Font;

class ProdukExport implements FromCollection, WithHeadings, WithStyles, WithColumnFormatting, WithColumnWidths, WithTitle, WithMapping, WithCustomStartCell, WithEvents
{
    protected $judul;
    private $rowNumber = 1;

    public function __construct($judul = 'Laporan Data Produk')
    {
        $this->judul = $judul;
    }

    public function collection()
    {
        return Produk::select('nama_produk', 'harga', 'stok')->get();
    }

    public function map($produk): array
    {
        return [
            $this->rowNumber++,
            $produk->nama_produk,
            $produk->harga,
            $produk->stok,
        ];
    }

    public function headings(): array
    {
        return ['No', 'Nama Produk', 'Harga', 'Stok'];
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function title(): string
    {
        return 'Data Produk';
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();

        return [
            // Header Tabel (Row 4) - Hijau Emerald Premium
            4 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '10B981']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => 'FFFFFF']]
                ]
            ],

            // Semua Baris Data
            "A5:D{$highestRow}" => [
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']]
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER]
            ],
            
            // Kolom No & Stok (Center)
            "A5:A{$highestRow}" => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            "D5:D{$highestRow}" => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
        ];
    }

    public function columnFormats(): array
    {
        return [
            'C' => '"Rp" #,##0',  // Harga
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,   // No
            'B' => 45,  // Nama Produk
            'C' => 20,  // Harga
            'D' => 12   // Stok
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // Judul Utama (Row 1)
                $sheet->mergeCells('A1:D1');
                $sheet->setCellValue('A1', strtoupper($this->judul));
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '065F46']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);

                // Subtitle (Row 2)
                $sheet->mergeCells('A2:D2');
                $sheet->setCellValue('A2', 'Dicetak pada: ' . now()->format('d F Y H:i'));
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '6B7280']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);
            },
        ];
    }
}