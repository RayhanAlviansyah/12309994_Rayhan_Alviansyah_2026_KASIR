@extends('layout.app')

@section('content')
<div class="p-8 flex-1 overflow-y-auto bg-gray-50/50">
    <div class="flex items-center text-sm text-gray-400 mb-4 space-x-2">
        <i data-lucide="home" class="w-4 h-4"></i>
        <span>&rsaquo;</span>
        <a href="{{ route('produk.index') }}" class="hover:text-gray-600 transition-colors">Produk</a>
        <span>&rsaquo;</span>
        <span class="text-gray-600 font-medium">Edit Produk</span>
    </div>

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Edit Data Produk</h2>
        <a href="{{ route('produk.index') }}" class="px-4 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md transition-colors flex items-center">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i> Kembali
        </a>
    </div>

    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-8 max-w-4xl">
        <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    @error('nama_produk') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Produk (Opsional)</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-sm file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100">
                    <p class="mt-1 text-xs text-gray-400">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                    @error('gambar') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    @error('harga') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stok <span class="text-rose-500">*</span></label>
                    <input type="number" value="{{ $produk->stok }}" readonly class="w-full px-4 py-2.5 border border-gray-200 bg-gray-50 text-gray-500 rounded-lg text-sm focus:outline-none cursor-not-allowed">
                    <p class="mt-1.5 text-xs text-gray-500">Gunakan fitur Update Stok di tabel untuk mengubah jumlah.</p>
                </div>

            </div>

            <div class="flex justify-end pt-5 border-t border-gray-100 space-x-3">
                <a href="{{ route('produk.index') }}" class="px-6 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-medium rounded-lg transition-colors">Batal</a>
                <button type="submit" class="px-8 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-medium rounded-lg transition-colors shadow-sm shadow-blue-200">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection