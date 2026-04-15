@extends('layout.app')

@section('content')
<div class="p-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
            <a href="{{ route('produk.index') }}" class="hover:text-blue-600 transition-colors">Produk</a>
            <span>&rsaquo;</span>
            <span class="text-gray-600 font-medium">Tambah Produk</span>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Tambah Produk Baru</h2>
                    <p class="text-sm text-gray-500 mt-1">Lengkapi informasi detail produk di bawah ini.</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="plus-circle" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>

            <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Contoh: Indomie Goreng" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('nama_produk') border-red-500 @enderror" required>
                        @error('nama_produk') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                            <input type="number" name="harga" value="{{ old('harga') }}" placeholder="3000" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('harga') border-red-500 @enderror" required>
                            @error('harga') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Stok Awal <span class="text-red-500">*</span></label>
                            <input type="number" name="stok" value="{{ old('stok') }}" placeholder="50" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('stok') border-red-500 @enderror" required>
                            @error('stok') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Produk <span class="text-red-500">*</span></label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-100 border-dashed rounded-xl hover:border-blue-400 transition-colors bg-gray-50 group">
                            <div class="space-y-1 text-center">
                                <i data-lucide="image-plus" class="mx-auto h-12 w-12 text-gray-300 group-hover:text-blue-500 transition-colors"></i>
                                <div class="flex text-sm text-gray-600">
                                    <label for="gambar" class="relative cursor-pointer bg-transparent rounded-md font-bold text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                        <span>Unggah file</span>
                                        <input id="gambar" name="gambar" type="file" class="sr-only" accept="image/*" required>
                                    </label>
                                    <p class="pl-1">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-400">PNG, JPG, GIF up to 5MB</p>
                            </div>
                        </div>
                        @error('gambar') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 mt-10 pt-6 border-t border-gray-50">
                    <a href="{{ route('produk.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                        <i data-lucide="check" class="w-4 h-4 mr-2"></i> Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection