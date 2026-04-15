@extends('layout.app')

@section('content')
<div class="p-8 flex-1 overflow-y-auto bg-gray-50/50">
    <div class="flex items-center text-sm text-gray-400 mb-6 space-x-2">
        <i data-lucide="users" class="w-4 h-4"></i>
        <span>&rsaquo;</span>
        <span class="text-gray-600 font-medium">Manajemen Member</span>
    </div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight uppercase">Daftar Member</h2>
            <p class="text-sm text-gray-500 mt-1 font-medium">Kelola pelanggan loyal dan pantau akumulasi poin mereka.</p>
        </div>
        <a href="{{ route('pembeli.create') }}" class="flex items-center bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-blue-200 transition-all active:scale-95">
            <i data-lucide="user-plus" class="w-4 h-4 mr-2"></i> Tambah Member Baru
        </a>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-green-50 border border-green-100 text-green-700 text-xs font-bold rounded-2xl flex items-center animate-in fade-in slide-in-from-top-4 duration-300">
            <i data-lucide="check-circle" class="w-4 h-4 mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-gray-100 rounded-[2rem] shadow-sm overflow-hidden text-slate-700">
        <div class="overflow-x-auto text-slate-700">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-50">
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Data Pelanggan</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Nomor Kontak</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Akumulasi Poin</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($members as $member)
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            <td class="px-8 py-5">
                                <div class="flex items-center">
                                    <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-blue-600 to-blue-400 flex items-center justify-center text-white mr-4 shadow-lg shadow-blue-100 font-black text-sm">
                                        {{ strtoupper(substr($member->nama_pembeli, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-gray-900">{{ $member->nama_pembeli }}</p>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">ID: MBR-{{ $member->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center text-sm font-bold text-gray-600">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 mr-2 text-gray-300"></i>
                                    {{ $member->no_hp ?? '-' }}
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-orange-50 text-orange-600 border border-orange-100">
                                    <i data-lucide="award" class="w-3 h-3 mr-2"></i>
                                    {{ number_format($member->point_of_sale, 0, ',', '.') }} Poin
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('pembeli.edit', $member->id) }}" class="p-2.5 bg-gray-50 text-gray-400 hover:bg-blue-600 hover:text-white rounded-xl transition-all shadow-sm" title="Edit Member">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('pembeli.destroy', $member->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus member ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-gray-50 text-gray-400 hover:bg-red-600 hover:text-white rounded-xl transition-all shadow-sm" title="Hapus Member">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mb-4 text-gray-200">
                                        <i data-lucide="users" class="w-10 h-10"></i>
                                    </div>
                                    <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Belum ada member terdaftar</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
