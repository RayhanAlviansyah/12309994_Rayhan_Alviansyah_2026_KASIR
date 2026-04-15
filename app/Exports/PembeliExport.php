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

class PembeliExport implements FromCollection, WithHeadings, WithStyles, WithColumnFormatting, WithColumnWidths, WithTitle, WithMapping, WithCustomStartCell, WithEvents
{
    protected $judul;
    private $rowNumber = 1;

    public function __construct($judul = 'Laporan Detail Pembelian')
    {
        $this->judul = $judul;
    }

    public function collection()
    {
        return DetailPembelian::join('pembelian', 'detail_pembelian.pembelian_id', '=', 'pembelian.id')
            ->join('produk', 'detail_pembelian.produk_id', '=', 'produk.id')
            ->select(
                'pembelian.created_at',
                'pembelian.nama_pelanggan',
                'produk.nama_produk',
                'detail_pembelian.qty',
                'detail_pembelian.harga',
                'detail_pembelian.subtotal',
                'pembelian.diskon',
                'pembelian.total_akhir'
            )
            ->get();
    }

    public function map($item): array
    {
        return [
            $this->rowNumber++,
            \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i'),
            $item->nama_pelanggan ?? 'Umum',
            $item->nama_produk,
            $item->qty,
            $item->harga,
            $item->subtotal,
            $item->diskon,
            $item->total_akhir
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Waktu Transaksi',
            'Pelanggan',
            'Produk',
            'Qty',
            'Harga Satuan',
            'Subtotal Item',
            'Diskon Transaksi',
            'Nominal Akhir'
        ];
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function title(): string
    {
        return 'Laporan Penjualan';
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();

        return [
            // Header Tabel (Row 4) - Biru Navy Premium
            4 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E3A8A']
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
            "A5:I{$highestRow}" => [
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']]
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER]
            ],
            
            // Kolom Center
            "A5:A{$highestRow}" => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            "E5:E{$highestRow}" => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => '#,##0',
            'G' => '#,##0',
            'H' => '#,##0',
            'I' => '#,##0',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,   // No
            'B' => 20,  // Waktu
            'C' => 20,  // Pelanggan
            'D' => 30,  // Produk
            'E' => 10,  // Qty
            'F' => 16,  // Harga Satuan
            'G' => 16,  // Subtotal
            'H' => 18,  // Diskon
            'I' => 18,  // Akhir
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // Judul Utama (Row 1)
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', strtoupper($this->judul));
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '1E3A8A']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);

                // Subtitle (Row 2)
                $sheet->mergeCells('A2:I2');
                $sheet->setCellValue('A2', 'Dicetak pada: ' . now()->format('d F Y H:i'));
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '6B7280']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);
            },
        ];
    }
}