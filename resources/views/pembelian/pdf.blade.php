<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $pembelian->id }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #334155;
            margin: 0;
            padding: 0;
        }

        .container {
            padding: 40px;
        }

        .header-table {
            width: 100%;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            color: #1e293b;
        }

        .brand-blue {
            color: #2563eb;
        }

        .invoice-title {
            font-size: 24px;
            font-weight: 900;
            color: #0f172a;
            margin: 0;
            text-align: right;
        }

        .info-table {
            width: 100%;
            margin-bottom: 30px;
        }

        .info-label {
            font-size: 9px;
            font-weight: bold;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 11px;
            font-weight: bold;
            color: #1e293b;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .items-table th {
            text-align: left;
            padding: 12px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .total-section {
            width: 100%;
        }

        .total-box {
            background: #f8fafc;
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #e2e8f0;
        }

        .summary-table {
            width: 100%;
        }

        .summary-label {
            font-size: 10px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
        }

        .summary-value {
            text-align: right;
            font-size: 11px;
            font-weight: bold;
            color: #1e293b;
        }

        .grand-total-label {
            font-size: 10px;
            font-weight: bold;
            color: #2563eb;
            text-transform: uppercase;
            padding-top: 10px;
        }

        .grand-total-value {
            text-align: right;
            font-size: 20px;
            font-weight: 900;
            color: #0f172a;
            padding-top: 10px;
        }

        .footer {
            text-align: center;
            margin-top: 50px;
            color: #94a3b8;
            font-style: italic;
            font-size: 10px;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <table class="header-table">
        <tr>
            <td>
                <div class="logo">Indo<span class="brand-blue">April</span></div>
                <div style="color: #94a3b8; font-size: 9px; margin-top: 5px;">Aplikasi POS Modern Indonesia</div>
            </td>
            <td>
                <h1 class="invoice-title">INVOICE</h1>
                <div style="text-align: right; color: #64748b; font-weight: bold;">#INV-{{ str_pad($pembelian->id, 6, '0', STR_PAD_LEFT) }}</div>
            </td>
        </tr>
    </table>

    <!-- Info -->
    <table class="info-table">
        <tr>
            <td width="50%">
                <div class="info-label">Diterbitkan Untuk</div>
                <div class="info-value">{{ $pembelian->nama_pelanggan ?? 'Pelanggan Umum' }}</div>
                <div style="font-size: 9px; color: #64748b; margin-top: 2px;">{{ $pembelian->nama_pelanggan ? 'Status: Member Aktif' : 'Status: Non-Member' }}</div>
            </td>
            <td width="25%">
                <div class="info-label">Tanggal</div>
                <div class="info-value">{{ $pembelian->created_at->translatedFormat('d F Y') }}</div>
            </td>
            <td width="25%">
                <div class="info-label">Waktu</div>
                <div class="info-value">{{ $pembelian->created_at->format('H:i') }} WIB</div>
            </td>
        </tr>
    </table>

    <!-- Items -->
    <table class="items-table">
        <thead>
            <tr>
                <th>Deskripsi Produk</th>
                <th class="text-center">Harga Satuan</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembelian->detail as $item)
            <tr>
                <td style="font-weight: bold; color: #0f172a;">{{ $item->produk->nama_produk }}</td>
                <td class="text-center">Rp {{ number_format($item->harga ?? 0, 0, ',', '.') }}</td>
                <td class="text-center">{{ $item->qty }}</td>
                <td class="text-right" style="font-weight: bold;">Rp {{ number_format($item->subtotal ?? 0, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary -->
    <table width="100%">
        <tr>
            <td width="50%" style="vertical-align: bottom;">
                <div style="padding: 15px; border-left: 3px solid #e2e8f0; color: #64748b; font-size: 9px; line-height: 1.5;">
                    <b>Catatan Pembelian:</b><br>
                    Terima kasih telah berbelanja di IndoApril.<br>
                    Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan.<br>
                    Kasir: {{ auth()->user()->name ?? 'System' }}
                </div>
            </td>
            <td width="50%">
                <div class="total-box">
                    <table class="summary-table">
                        <tr>
                            <td class="summary-label">Subtotal</td>
                            <td class="summary-value">Rp {{ number_format($pembelian->total_harga ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        @if($pembelian->diskon > 0)
                        <tr>
                            <td class="summary-label" style="color: #ef4444;">Diskon</td>
                            <td class="summary-value" style="color: #ef4444;">- Rp {{ number_format($pembelian->diskon ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="grand-total-label">Total Akhir</td>
                            <td class="grand-total-value">Rp {{ number_format($pembelian->total_akhir ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <table width="100%" style="margin-top: 15px; padding: 10px; border: 1px dashed #e2e8f0; border-radius: 10px;">
        <tr>
            <td class="text-center" width="50%">
                <div class="info-label">Tunai Diterima</div>
                <div class="info-value">Rp {{ number_format($pembelian->total_bayar ?? 0, 0, ',', '.') }}</div>
            </td>
            <td class="text-center" width="50%">
                <div class="info-label">Kembalian</div>
                <div class="info-value" style="color: #16a34a;">Rp {{ number_format($pembelian->kembalian ?? 0, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        "Terima kasih atas kunjungan Anda"
    </div>
</div>

</body>
</html>