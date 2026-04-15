@extends('layout.app')

@section('content')
<div class="p-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Riwayat Pembelian</h2>
            <p class="text-sm text-gray-500 mt-1">Daftar transaksi penjualan yang telah diproses.</p>
        </div>
        <div class="flex items-center space-x-3">
            @if(auth()->check() && in_array(auth()->user()->role, ['admin']))
                <a href="{{ route('pembelian.exportExcel') }}" 
                   class="px-4 py-2.5 bg-green-50 text-green-700 border border-green-200 hover:bg-green-100 text-sm font-semibold rounded-xl transition-all flex items-center shadow-sm"
                   onclick="return confirm('Export semua data pembelian ke Excel?')">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 mr-2"></i> Export Excel
                </a>
            @endif
            <a href="{{ route('pembelian.create') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Transaksi
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-100 text-green-700 text-sm rounded-xl flex items-center">
            <i data-lucide="check-circle" class="w-4 h-4 mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider w-16 text-center">#</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal & Waktu</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status Member</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Belanja</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pembelian as $item)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-6 py-4 text-center text-sm text-gray-400 font-medium font-mono">
                                {{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 mr-3 text-xs font-bold">
                                        {{ strtoupper(substr($item->nama_pelanggan ?? 'NM', 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">{{ $item->nama_pelanggan ?? 'Pelanggan Umum' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($item->nama_pelanggan)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">
                                        MEMBER
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500">
                                        REGULER
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('pembelian.show', $item->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Lihat Struk">
                                        <i data-lucide="receipt" class="w-4 h-4 text-blue-600"></i>
                                    </a>
                                    <form action="{{ route('pembelian.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data transaksi ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Transaksi">
                                            <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                        <i data-lucide="shopping-cart" class="w-8 h-8 text-gray-300"></i>
                                    </div>
                                    <p class="text-sm text-gray-500">Belum ada riwayat transaksi hari ini.</p>
                                    <a href="{{ route('pembelian.create') }}" class="mt-4 text-sm font-bold text-blue-600 hover:text-blue-700 underline">Buat transaksi pertama</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection