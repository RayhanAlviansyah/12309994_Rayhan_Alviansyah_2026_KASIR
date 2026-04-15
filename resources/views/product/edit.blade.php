@extends('layout.app')

@section('content')
<div class="p-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
            <a href="{{ route('produk.index') }}" class="hover:text-blue-600 transition-colors">Produk</a>
            <span>&rsaquo;</span>
            <span class="text-gray-600 font-medium">Edit Produk</span>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Edit Data Produk</h2>
                    <p class="text-sm text-gray-500 mt-1">Perbarui informasi detail produk atau ganti gambar.</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="edit-3" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>

            <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('nama_produk') border-red-500 @enderror" required>
                        @error('nama_produk') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                            <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('harga') border-red-500 @enderror" required>
                            @error('harga') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Stok Saat Ini (Read Only)</label>
                            <div class="relative">
                                <input type="number" value="{{ $produk->stok }}" readonly class="w-full px-4 py-3 bg-gray-100 border border-transparent rounded-xl text-sm font-bold text-gray-400 cursor-not-allowed">
                                <i data-lucide="lock" class="absolute right-4 top-3.5 w-4 h-4 text-gray-300"></i>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-1.5">*Gunakan tombol "Update Stok" di tabel untuk mengubah jumlah.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Produk</label>
                        <div class="flex items-center space-x-6 p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <div class="w-24 h-24 bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm">
                                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <input id="gambar" name="gambar" type="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer" accept="image/*">
                                <p class="text-[11px] text-gray-400 mt-2">Pilih file baru jika ingin mengganti gambar sebelumnya.</p>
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
                        <i data-lucide="save" class="w-4 h-4 mr-2"></i> Perbarui Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection