@extends('layout.app')

@section('content')
<div class="p-8 flex-1 overflow-y-auto bg-gray-50/50">
    <div class="flex items-center text-sm text-gray-400 mb-4 space-x-2">
        <i data-lucide="home" class="w-4 h-4"></i>
        <span>&rsaquo;</span>
        <span class="text-gray-600 font-medium">Produk</span>
    </div>

    <h2 class="text-2xl font-bold text-gray-900 mb-6">Produk</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-end gap-4 mb-6">
            <div class="flex justify-end mb-6">
                
                <input type="file" id="excelFile" name="file" class="hidden" accept=".xlsx, .xls" onchange="handleFileUpload(event)">
            </div>
            @if(auth()->check() && in_array(auth()->user()->role, ['admin']))
                <div class="flex justify-end mb-6">
                    <a href="{{ route('produk.export') }}" class="px-4 py-2 bg-green-700 hover:bg-green-800 text-white text-sm font-medium rounded-md transition-colors shadow-sm">
                        export excel
                    </a>
                </div>
            @endif
                <div class="flex justify-end mb-6">
                    <a href="{{ route('produk.create') }}" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md transition-colors shadow-sm">
                        Tambah Produk
                    </a>
                </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-sm border-b border-gray-100">
                        <th class="pb-3 font-medium w-16">#</th>
                        <th class="pb-3 font-medium">Nama Produk</th>
                        <th class="pb-3 font-medium">Harga</th>
                        <th class="pb-3 font-medium">Stok</th>
                        <th class="pb-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($produk as $index => $item)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 text-gray-900 font-medium">{{ $index + 1 }}</td>
                        <td class="py-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 rounded object-cover bg-gray-100 flex items-center justify-center overflow-hidden">
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover">
                                </div>
                                <span class="text-gray-700">{{ $item->nama_produk }}</span>
                            </div>
                        </td>
                        <td class="py-4 text-gray-600">Rp. {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="py-4 text-gray-600">{{ $item->stok }}</td>
                        <td class="py-4 text-right space-x-2">
                            <a href="{{ route('produk.edit', $item->id) }}" class="inline-block px-3 py-1.5 bg-yellow-400 hover:bg-yellow-500 text-white rounded text-xs font-medium transition-colors">Edit</a>
                            
                            <button onclick="openStockModal({{ $item->id }}, '{{ $item->nama_produk }}', {{ $item->stok }})" class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded text-xs font-medium transition-colors">Update Stok</button>
                            
                            <form action="{{ route('produk.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-rose-500 hover:bg-rose-600 text-white rounded text-xs font-medium transition-colors">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-gray-500">Belum ada data produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="stockModal" class="fixed inset-0 z-50 hidden bg-black/40 flex items-center justify-center backdrop-blur-sm transition-opacity">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-sm mx-4 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-sm font-bold text-gray-800">Update Stok Produk</h3>
            <button onclick="closeStockModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        
        <form id="formUpdateStok" method="POST">
            @csrf
            @method('PATCH')
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Nama Produk</label>
                    <input type="text" id="modalNamaProduk" readonly class="w-full px-3 py-2 bg-gray-100 border border-transparent rounded-md text-sm text-gray-600 focus:outline-none cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Stok <span class="text-rose-500">*</span></label>
                    <input type="number" id="modalStok" name="stok" class="w-full px-3 py-2 border border-gray-200 rounded-md text-sm text-gray-800 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-all" required>
                </div>
            </div>
            
            <div class="px-6 py-4 bg-gray-50/50 flex justify-end space-x-2 border-t border-gray-100">
                <button type="button" onclick="closeStockModal()" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-medium rounded-md transition-colors">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md transition-colors">Update</button>
            </div>
        </form>
    </div>
</div>



<script>
    function openStockModal(id, nama, stok) {
        // Dinamis mengubah action form berdasarkan ID Produk
        document.getElementById('formUpdateStok').action = `/produk/${id}/stok`;
        document.getElementById('modalNamaProduk').value = nama;
        document.getElementById('modalStok').value = stok;
        document.getElementById('stockModal').classList.remove('hidden');
    }
    function closeStockModal() {
        document.getElementById('stockModal').classList.add('hidden');
    }
</script>
@endsection