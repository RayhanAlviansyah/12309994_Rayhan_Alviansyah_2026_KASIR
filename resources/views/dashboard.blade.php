@extends('layout.app')
@section('content')
<div class="p-8 flex-1 overflow-y-auto bg-white">
    
    <div class="flex items-center text-sm text-gray-400 mb-4 space-x-2">
        <i data-lucide="home" class="w-4 h-4"></i>
        <span>&rsaquo;</span>
        <span class="text-gray-600 font-medium">Dashboard</span>
    </div>

    <h2 class="text-2xl font-bold text-gray-900 mb-6">Dashboard</h2>

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-8">
        <h3 class="text-lg font-medium text-gray-800 mb-4">Selamat Datang, Petugas!</h3>
        
        <div class="bg-gray-50 rounded-lg p-6 text-center border border-gray-100">
            <p class="text-sm font-medium text-gray-500 mb-4">Total Penjualan Hari Ini</p>
            <h1 class="text-4xl font-bold text-gray-800 mb-4">0</h1>
            <p class="text-xs text-gray-400">Jumlah total penjualan yang terjadi hari ini.</p>
        </div>
        
        <div class="mt-4 text-center">
            <p class="text-xs text-gray-400">Terakhir diperbarui: 30 Mar 2026 16:03</p>
        </div>
    </div>

</div>
@endsection