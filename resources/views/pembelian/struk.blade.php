@extends('layout.app')

@section('content')
<div class="p-8 flex-1 overflow-y-auto bg-gray-50/50">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Pembayaran Berhasil</h2>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-4xl">
        
        <div class="flex space-x-3 mb-10">
            <button onclick="window.print()" class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm transition">
                Unduh / Cetak
            </button>

            <a href="{{ route('pembelian.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm transition">
                Kembali
            </a>
        </div>

        <div class="flex justify-between items-start mb-8">
            <div class="space-y-1">
                @if($pembelian->pembeli)
                    <p class="font-bold text-gray-700 text-base uppercase">
                        {{ $pembelian->pembeli->nama_pembeli }} <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full ml-1">MEMBER</span>
                    </p>
                    <p class="text-gray-500 uppercase text-xs">
                        MEMBER SEJAK : {{ $pembelian->pembeli->created_at->format('M Y') }}
                    </p>
                    <p class="text-gray-500 uppercase text-xs">
                        POIN SAAT INI : {{ $pembelian->pembeli->point_of_sale }}
                    </p>
                @else
                    <p class="font-bold text-gray-700 text-base uppercase">
                        NON MEMBER
                    </p>
                    <p class="text-gray-500 uppercase text-xs">
                        MEMBER SEJAK : -
                    </p>
                    <p class="text-gray-500 uppercase text-xs">
                        POIN SAAT INI : 0
                    </p>
                @endif
            </div>

            <div class="text-right space-y-1 text-sm text-gray-500">
                <p class="font-bold text-gray-700">Invoice - #{{ $pembelian->id }}</p>
                <p>{{ $pembelian->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        <table class="w-full text-left mb-8">
            <thead>
                <tr class="text-gray-500 text-sm border-b border-gray-100">
                    <th class="pb-3">Produk</th>
                    <th class="pb-3">Harga</th>
                    <th class="pb-3 text-center">Qty</th>
                    <th class="pb-3 text-right">Sub Total</th>
                </tr>
            </thead>

            <tbody class="text-sm">
                @foreach($pembelian->detail as $item)
                <tr class="border-b border-gray-50">
                    <td class="py-4 font-medium">
                        {{ $item->produk->nama_produk }}
                    </td>
                    <td class="py-4">
                        Rp {{ number_format($item->harga ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="py-4 text-center">
                        {{ $item->qty }}
                    </td>
                    <td class="py-4 text-right font-medium">
                        Rp {{ number_format($item->subtotal ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex bg-gray-50 rounded-xl overflow-hidden border border-gray-100">
            
            <div class="flex-1 flex px-6 py-4 items-center space-x-12">
                
                <div>
                    <p class="text-xs text-gray-500 uppercase mb-1">Uang Bayar</p>
                    <p class="text-lg font-bold text-gray-800">
                        Rp {{ number_format($pembelian->total_bayar ?? 0, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase mb-1">Kembalian</p>
                    <p class="text-lg font-bold text-gray-800">
                        Rp {{ number_format($pembelian->kembalian ?? 0, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase mb-1">Kasir</p>
                    <p class="text-lg font-bold text-gray-800">
                        Admin
                    </p>
                </div>

            </div>
            
            <div class="bg-[#2a303c] text-white px-6 py-5 flex flex-col justify-center min-w-[260px]">

                <div class="flex justify-between text-sm text-gray-400 mb-1">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($pembelian->total_harga ?? 0, 0, ',', '.') }}</span>
                </div>
                
                @if($pembelian->diskon > 0)
                <div class="flex justify-between text-sm text-red-400 mb-2 border-b border-gray-600 pb-2">
                    <span>Diskon Member</span>
                    <span>- Rp {{ number_format($pembelian->diskon ?? 0, 0, ',', '.') }}</span>
                </div>
                @else
                <div class="border-b border-gray-600 mb-2 pb-1"></div>
                @endif

                <p class="text-xs text-gray-400 uppercase mb-1 mt-1">Total Akhir</p>
                <p class="text-3xl font-bold">
                    Rp {{ number_format($pembelian->total_akhir ?? 0, 0, ',', '.') }}
                </p>
            </div>

        </div>

    </div>
</div>
@endsection