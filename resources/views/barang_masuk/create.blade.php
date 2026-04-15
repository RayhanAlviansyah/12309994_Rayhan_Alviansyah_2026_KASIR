@extends('layout.app')

@section('content')
<div class="p-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
            <a href="{{ route('barang-masuk.index') }}" class="hover:text-blue-600">Barang Masuk</a>
            <span>&rsaquo;</span>
            <span class="text-gray-600 font-medium">Input Stok</span>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Input Barang Masuk</h2>
                    <p class="text-sm text-gray-500 mt-1">Tambahkan stok produk yang baru diterima.</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="package-plus" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>

            <form action="{{ route('barang-masuk.store') }}" method="POST">
                @csrf
                
                <div class="space-y-6">
                    <div>
                        <label for="produk_id" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Produk</label>
                        <select name="produk_id" id="produk_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('produk_id') border-red-500 @enderror" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($produk as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nama_produk }} (Stok Saat Ini: {{ $item->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('produk_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Masuk</label>
                        <input type="number" name="jumlah" id="jumlah" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('jumlah') border-red-500 @enderror" placeholder="Contoh: 50" min="1" required>
                        <p class="text-xs text-gray-400 mt-2 italic">*Stok produk akan otomatis bertambah setelah disimpan.</p>
                        @error('jumlah')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 mt-10 pt-6 border-t border-gray-50">
                    <a href="{{ route('barang-masuk.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                        <i data-lucide="arrow-down-to-dot" class="w-4 h-4 mr-2"></i> Update Stok
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
