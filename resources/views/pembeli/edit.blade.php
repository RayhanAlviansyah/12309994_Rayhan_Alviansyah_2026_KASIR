@extends('layout.app')

@section('content')
<div class="p-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
            <a href="{{ route('pembeli.index') }}" class="hover:text-blue-600">Member</a>
            <span>&rsaquo;</span>
            <span class="text-gray-600 font-medium">Edit Member</span>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Edit Data Member</h2>
                    <p class="text-sm text-gray-500 mt-1">Perbarui informasi member dan saldo poin.</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-cog" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>

            <form action="{{ route('pembeli.update', $member->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <div>
                        <label for="nama_pembeli" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama_pembeli" id="nama_pembeli" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('nama_pembeli') border-red-500 @enderror" value="{{ old('nama_pembeli', $member->nama_pembeli) }}" required>
                        @error('nama_pembeli')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_hp" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon</label>
                        <input type="number" name="no_hp" id="no_hp" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('no_hp') border-red-500 @enderror" value="{{ old('no_hp', $member->no_hp) }}" required>
                        @error('no_hp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="p-5 bg-orange-50/50 rounded-2xl border border-orange-100">
                        <label for="point_of_sale" class="flex items-center text-sm font-semibold text-orange-900 mb-3">
                            <i data-lucide="award" class="w-4 h-4 mr-2"></i>
                            Saldo Poin Member
                        </label>
                        <div class="relative">
                            <input type="number" name="point_of_sale" id="point_of_sale" class="w-full px-4 py-3 bg-white border border-orange-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all text-sm font-bold text-orange-700 @error('point_of_sale') border-red-500 @enderror" value="{{ old('point_of_sale', $member->point_of_sale) }}" min="0" required>
                        </div>
                        <p class="text-[11px] text-orange-600 mt-2 font-medium">Lakukan perubahan saldo poin hanya untuk penyesuaian data atau hadiah khusus.</p>
                        @error('point_of_sale')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 mt-10 pt-6 border-t border-gray-50">
                    <a href="{{ route('pembeli.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                        <i data-lucide="save" class="w-4 h-4 mr-2"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
