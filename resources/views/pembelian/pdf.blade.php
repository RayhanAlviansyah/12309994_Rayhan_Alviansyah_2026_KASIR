<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
        }

        .container {
            width: 100%;
            padding: 20px;
        }

        .header {
            margin-bottom: 20px;
        }

        .flex {
            display: flex;
            justify-content: space-between;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .small {
            font-size: 11px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #f5f5f5;
            text-align: left;
            padding: 8px;
            border: 1px solid #ddd;
        }

        td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        .text-right {
            text-align: right;
        }

        .summary {
            margin-top: 20px;
            width: 100%;
        }

        .summary td {
            border: none;
            padding: 5px 0;
        }

        .total {
            font-size: 16px;
            font-weight: bold;
        }

        .box {
            border: 1px solid #ddd;
            padding: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="flex header">
        <div class="text-left">
            <div><b>Invoice #{{ $pembelian->id }}</b></div>
            <div class="small">{{ $pembelian->created_at->format('d M Y H:i') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembelian->detail as $item)
            <tr>
                <td>{{ $item->produk->nama_produk }}</td>
                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td>{{ $item->qty }}</td>
                <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td>Subtotal</td>
            <td class="text-right">Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}</td>
        </tr>

        @if($pembelian->diskon > 0)
        <tr>
            <td>Diskon</td>
            <td class="text-right">- Rp {{ number_format($pembelian->diskon, 0, ',', '.') }}</td>
        </tr>
        @endif

        <tr class="total">
            <td>Total</td>
            <td class="text-right">Rp {{ number_format($pembelian->total_akhir, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="box">
        <div>Uang Bayar: Rp {{ number_format($pembelian->total_bayar, 0, ',', '.') }}</div>
        <div>Kembalian: Rp {{ number_format($pembelian->kembalian, 0, ',', '.') }}</div>
        <div>Kasir: {{ auth()->user()->name ?? 'Kasir Tidak Diketahui' }}</div>
    </div>

</div>

</body>
</html>