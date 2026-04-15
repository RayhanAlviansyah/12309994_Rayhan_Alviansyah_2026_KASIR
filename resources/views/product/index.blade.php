@extends('layout.app')

@section('content')
<div class="p-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Daftar Produk</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola stok dan harga barang dagangan Anda.</p>
        </div>
        <div class="flex items-center space-x-3">
            @if(auth()->check() && in_array(auth()->user()->role, ['admin']))
                <a href="{{ route('produk.export') }}" class="px-4 py-2.5 bg-green-50 text-green-700 border border-green-200 hover:bg-green-100 text-sm font-semibold rounded-xl transition-all flex items-center shadow-sm">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 mr-2"></i> Export Excel
                </a>
            @endif
            <a href="{{ route('produk.create') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Produk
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
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Info Produk</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Harga Jual</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sisa Stok</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($produk as $index => $item)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-6 py-4 text-center text-sm text-gray-400 font-medium">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-14 h-14 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center overflow-hidden shadow-sm mr-4 group-hover:scale-105 transition-transform">
                                        @if($item->gambar)
                                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover">
                                        @else
                                            <i data-lucide="image" class="w-6 h-6 text-gray-300"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-900">{{ $item->nama_produk }}</div>
                                        <div class="text-[11px] text-gray-400 mt-0.5">ID: PRD-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-900">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($item->stok <= 5)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-red-100 text-red-700 ring-1 ring-inset ring-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-600 mr-2 animate-pulse"></span>
                                        {{ $item->stok }} Terbatas
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-100">
                                        {{ $item->stok }} Unit
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <button onclick="openStockModal({{ $item->id }}, '{{ $item->nama_produk }}', {{ $item->stok }})" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Update Stok">
                                        <i data-lucide="package-plus" class="w-4 h-4 text-blue-600"></i>
                                    </button>
                                    <a href="{{ route('produk.edit', $item->id) }}" class="p-2 text-orange-600 hover:bg-orange-50 rounded-lg transition-colors" title="Edit Produk">
                                        <i data-lucide="edit-3" class="w-4 h-4 text-orange-600"></i>
                                    </a>
                                    <form action="{{ route('produk.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Produk">
                                            <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                        <i data-lucide="shopping-bag" class="w-8 h-8 text-gray-300"></i>
                                    </div>
                                    <p class="text-sm text-gray-500">Belum ada data produk yang terdaftar.</p>
                                    <a href="{{ route('produk.create') }}" class="mt-4 text-sm font-bold text-blue-600 hover:text-blue-700 underline">Tambah produk pertama sekarang</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Update Stok -->
<div id="stockModal" class="fixed inset-0 z-50 hidden bg-gray-900/40 backdrop-blur-sm flex items-center justify-center transition-all p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all scale-95 opacity-0 duration-300" id="modalContainer">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center mr-3">
                    <i data-lucide="package-search" class="w-5 h-5 text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Update Stok</h3>
                    <p class="text-[11px] text-gray-500 font-medium">Lakukan perubahan jumlah stok fisik.</p>
                </div>
            </div>
            <button onclick="closeStockModal()" class="text-gray-400 hover:text-gray-600 p-2">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        
        <form id="formUpdateStok" method="POST">
            @csrf
            @method('PATCH')
            <div class="p-8 space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Produk Terpilih</label>
                    <input type="text" id="modalNamaProduk" readonly class="w-full px-4 py-3 bg-gray-100 border border-transparent rounded-xl text-sm font-medium text-gray-600 focus:outline-none cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Stok Baru <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" id="modalStok" name="stok" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-center placeholder:text-gray-300" placeholder="Masukkan angka..." required>
                    </div>
                </div>
            </div>
            
            <div class="px-8 py-5 bg-gray-50 flex items-center justify-end space-x-3 border-t border-gray-100">
                <button type="button" onclick="closeStockModal()" class="px-6 py-2 text-sm font-semibold text-gray-500 hover:text-gray-800 transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openStockModal(id, nama, stok) {
        const modal = document.getElementById('stockModal');
        const container = document.getElementById('modalContainer');
        
        document.getElementById('formUpdateStok').action = `/produk/${id}/stok`;
        document.getElementById('modalNamaProduk').value = nama;
        document.getElementById('modalStok').value = stok;
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            container.classList.remove('scale-95', 'opacity-0');
        }, 10);
    }

    function closeStockModal() {
        const modal = document.getElementById('stockModal');
        const container = document.getElementById('modalContainer');
        
        container.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>
@endsection