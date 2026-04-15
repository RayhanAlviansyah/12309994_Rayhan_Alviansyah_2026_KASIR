@extends('layout.app')

@section('content')
<div class="p-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
            <a href="{{ route('pembeli.index') }}" class="hover:text-blue-600">Member</a>
            <span>&rsaquo;</span>
            <span class="text-gray-600 font-medium">Tambah Member</span>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Tambah Member Baru</h2>
                    <p class="text-sm text-gray-500 mt-1">Daftarkan pelanggan baru ke program membership.</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-plus" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>

            <form action="{{ route('pembeli.store') }}" method="POST">
                @csrf
                
                <div class="space-y-6">
                    <div>
                        <label for="nama_pembeli" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama_pembeli" id="nama_pembeli" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('nama_pembeli') border-red-500 @enderror" placeholder="Contoh: John Doe" value="{{ old('nama_pembeli') }}" required>
                        @error('nama_pembeli')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_hp" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 text-sm">
                                +62
                            </span>
                            <input type="number" name="no_hp" id="no_hp" class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('no_hp') border-red-500 @enderror" placeholder="8123456789" value="{{ old('no_hp') }}" required>
                        </div>
                        <p class="text-xs text-gray-400 mt-2">Nomor ini digunakan untuk identifikasi saat transaksi.</p>
                        @error('no_hp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 mt-10 pt-6 border-t border-gray-50">
                    <a href="{{ route('pembeli.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                        <i data-lucide="check" class="w-4 h-4 mr-2"></i> Simpan Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
