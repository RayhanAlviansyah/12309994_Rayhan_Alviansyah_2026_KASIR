@extends('layout.app')

@section('content')
<div class="p-8 flex-1 overflow-y-auto bg-gray-50/50">
    <div class="flex items-center text-sm text-gray-400 mb-6 space-x-2">
        <a href="{{ route('pembelian.index') }}" class="hover:text-blue-600 transition-colors">Riwayat</a>
        <span>&rsaquo;</span>
        <span class="text-gray-600 font-medium">Invoice #{{ $pembelian->id }}</span>
    </div>

    <div class="max-w-4xl mx-auto">
        <!-- Success State Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
            <div class="flex items-center">
                <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center mr-4 shadow-sm shadow-green-100">
                    <i data-lucide="check-circle-2" class="w-8 h-8 text-green-600"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Pembayaran Berhasil</h2>
                    <p class="text-sm text-gray-500 font-medium">Transaksi telah selesai diproses dan stok telah diperbarui.</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('pembelian.exportPdf', $pembelian->id) }}" class="flex items-center bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-blue-200 transition-all active:scale-95">
                    <i data-lucide="printer" class="w-4 h-4 mr-2"></i> Cetak / Unduh PDF
                </a>
                <a href="{{ route('pembelian.index') }}" class="flex items-center bg-white border border-gray-100 text-gray-600 hover:text-gray-900 hover:bg-gray-50 px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all">
                    Kembali
                </a>
            </div>
        </div>

        <!-- Receipt Card -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden relative">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-600 to-indigo-600"></div>
            
            <div class="p-10">
                <!-- Invoice Header -->
                <div class="flex flex-col md:flex-row justify-between gap-10 border-b border-gray-50 pb-10 mb-10">
                    <div class="space-y-4">
                        <div class="flex items-center space-x-2">
                            <div class="bg-blue-600 p-1.5 rounded-lg">
                                <i data-lucide="shopping-basket" class="w-5 h-5 text-white"></i>
                            </div>
                            <span class="text-xl font-black text-gray-900 tracking-tighter">Indo<span class="text-blue-600">April</span></span>
                        </div>
                        <p class="text-xs text-gray-400 font-medium leading-relaxed max-w-[200px]">
                            Digital Park Indonesia, Blok A2 Jakarta Selatan, 12240
                        </p>
                    </div>
                    
                    <div class="text-right">
                        <p class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em] mb-1">Nomor Invoice</p>
                        <p class="text-2xl font-black text-gray-900 mb-4">#INV-{{ str_pad($pembelian->id, 6, '0', STR_PAD_LEFT) }}</p>
                        
                        <div class="flex flex-col gap-2">
                            <div class="flex justify-end items-center text-xs font-bold text-gray-500">
                                <span class="uppercase tracking-widest mr-3">TANGGAL</span>
                                <span class="text-gray-900">{{ $pembelian->created_at->translatedFormat('d F Y') }}</span>
                            </div>
                            <div class="flex justify-end items-center text-xs font-bold text-gray-500">
                                <span class="uppercase tracking-widest mr-3">WAKTU</span>
                                <span class="text-gray-900">{{ $pembelian->created_at->format('H:i') }} WIB</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="grid grid-cols-2 gap-10 mb-10">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Dibayar Oleh</p>
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 mr-3 border border-gray-100">
                                <i data-lucide="user" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">{{ $pembelian->nama_pelanggan ?? 'Pelanggan Umum' }}</p>
                                <p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest mt-0.5">
                                    {{ $pembelian->nama_pelanggan ? 'Member Aktif' : 'Non-Member' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Kasir Bertugas</p>
                        <p class="text-sm font-bold text-gray-900">{{ auth()->user()->name ?? 'System' }}</p>
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-0.5">ID: KSR-{{ auth()->id() }}</p>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="mb-10">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-100">
                                <th class="pb-4">Deskripsi Produk</th>
                                <th class="pb-4 text-center">Harga</th>
                                <th class="pb-4 text-center w-20">Qty</th>
                                <th class="pb-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($pembelian->detail as $item)
                            <tr class="group">
                                <td class="py-4 font-bold text-gray-900 text-sm">
                                    {{ $item->produk->nama_produk }}
                                </td>
                                <td class="py-4 text-center text-gray-500 text-sm font-medium">
                                    Rp {{ number_format($item->harga ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="py-4 text-center">
                                    <span class="px-3 py-1 bg-gray-50 rounded-lg text-xs font-bold text-gray-700">
                                        {{ $item->qty }}
                                    </span>
                                </td>
                                <td class="py-4 text-right font-black text-sm text-gray-900">
                                    Rp {{ number_format($item->subtotal ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Totals Section -->
                <div class="bg-gray-50 rounded-3xl p-8 flex flex-col md:flex-row items-center justify-between gap-8 border border-gray-100">
                    <div class="flex-1 flex flex-wrap gap-8 justify-center md:justify-start">
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Tunai Diterima</p>
                            <p class="text-sm font-black text-gray-900">Rp {{ number_format($pembelian->total_bayar ?? 0, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-px h-8 bg-gray-200 hidden md:block"></div>
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Kembalian</p>
                            <p class="text-sm font-black text-green-600">Rp {{ number_format($pembelian->kembalian ?? 0, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-px h-8 bg-gray-200 hidden md:block"></div>
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Metode Bayar</p>
                            <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-[9px] font-black text-blue-700 rounded-lg uppercase tracking-widest">Tunai</span>
                        </div>
                    </div>

                    <div class="w-full md:w-[280px] space-y-3">
                        <div class="flex justify-between text-xs font-bold">
                            <span class="text-gray-400 uppercase tracking-widest">Subtotal</span>
                            <span class="text-gray-900">Rp {{ number_format($pembelian->total_harga ?? 0, 0, ',', '.') }}</span>
                        </div>
                        @if($pembelian->diskon > 0)
                        <div class="flex justify-between text-xs font-bold text-red-500 bg-red-50 p-2 rounded-xl border border-red-100">
                            <span class="uppercase tracking-widest">Potongan Diskon</span>
                            <span>- Rp {{ number_format($pembelian->diskon ?? 0, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="pt-3 border-t border-gray-200 flex justify-between items-center mt-2">
                            <span class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em]">Total Akhir</span>
                            <span class="text-3xl font-black text-gray-900 tracking-tighter">
                                Rp {{ number_format($pembelian->total_akhir ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-12 text-center text-gray-400">
                    <p class="text-xs font-bold uppercase tracking-[0.4em] text-gray-300 mb-2">Terima Kasih</p>
                    <p class="text-[10px] font-medium leading-relaxed italic">
                        "Terima kasih telah berbelanja di IndoApril. Kepuasan Anda adalah prioritas kami. Simpan invoice ini sebagai bukti sah pembelian."
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection