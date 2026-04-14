@extends('layout.app')

@section('content')
<div class="p-8 flex-1 overflow-y-auto bg-white">

    <!-- HEADER -->
    
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Pembelian</h2>
        <div class="flex justify-end mb-6">
            @if(auth()->check() && in_array(auth()->user()->role, ['admin']))
            <div class="flex justify-end mb-6 mr-4">
                <a href="{{ route('pembelian.exportExcel') }}" 
                class="px-4 py-2 bg-green-700 hover:bg-green-800 text-white text-sm font-medium rounded-md transition-colors shadow-sm"
                onclick="return confirm('Export semua data pembelian ke Excel?')">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 mr-2 inline"></i>
                    Export Excel
                </a>
            </div>
            @endif
            <div class="flex justify-end mb-6">
        <a href="{{ route('pembelian.create') }}"
           class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded text-sm shadow">
            + Tambah Pembelian
        </a>
            </div>
    </div>

    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto border-t border-gray-100 pt-2">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-600 text-sm border-b border-gray-200">
                    <th class="py-3">#</th>
                    <th class="py-3">Nama Pelanggan</th>
                    <th class="py-3">Tanggal</th>
                    <th class="py-3">Total</th>
                    <th class="py-3">Kasir</th>
                    <th class="py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="text-sm">
                @forelse($pembelian as $item)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-3">{{ $loop->iteration }}</td>

                    <td class="py-3">
                        {{ $item->nama_pelanggan ?? 'NON MEMBER' }}
                    </td>

                    <td class="py-3">
                        {{ $item->created_at->format('d M Y') }}
                    </td>

                    <td class="py-3">
                        Rp {{ number_format($item->total_harga) }}
                    </td>

                    <td class="py-3">
                        Petugas
                    </td>

                    <td class="py-3 text-center space-x-2">

                        <!-- LIHAT STRUK -->
                        <a href="{{ route('pembelian.show', $item->id) }}"
                           class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-white rounded text-xs">
                            Lihat
                        </a>

                        <!-- HAPUS -->
                        <form action="{{ route('pembelian.destroy', $item->id) }}"
                              method="POST"
                              class="inline">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Yakin hapus?')"
                                class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-400">
                        Belum ada data pembelian
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection