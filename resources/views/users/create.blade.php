@extends('layout.app')

@section('content')
<div class="p-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
            <a href="{{ route('users.index') }}" class="hover:text-blue-600 transition-colors">Users</a>
            <span>&rsaquo;</span>
            <span class="text-gray-600 font-medium">Tambah Akun</span>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Tambah Akun Baru</h2>
                    <p class="text-sm text-gray-500 mt-1">Buat kredensial akses untuk staf baru Anda.</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-plus-2" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>

            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Petugas Kasir" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('name') border-red-500 @enderror" required>
                        @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="kasir@indoapril.com" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('email') border-red-500 @enderror" required>
                        @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan / Role <span class="text-red-500">*</span></label>
                            <select name="role" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm bg-white" required>
                                <option value="employee" selected>Employee (Kasir)</option>
                                <option value="admin">Admin (Full Access)</option>
                            </select>
                            @error('role') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Kata Sandi <span class="text-red-500">*</span></label>
                            <input type="password" name="password" placeholder="••••••••" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm @error('password') border-red-500 @enderror" required>
                            @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 mt-10 pt-6 border-t border-gray-50">
                    <a href="{{ route('users.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center">
                        <i data-lucide="shield-check" class="w-4 h-4 mr-2"></i> Buat Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection