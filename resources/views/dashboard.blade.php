@extends('layout.app')

@section('content')
<div class="p-8 flex-1 overflow-y-auto bg-gray-50/50">
    
    <div class="flex items-center text-sm text-gray-400 mb-6 space-x-2">
        <i data-lucide="home" class="w-4 h-4"></i>
        <span>&rsaquo;</span>
        <span class="text-gray-600 font-medium">Dashboard</span>
    </div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Dashboard Ringkasan</h2>
            <p class="text-sm text-gray-500 mt-1 font-medium">Pantau kinerja penjualan dan stok Anda secara real-time.</p>
        </div>
        <div class="flex items-center space-x-3">
             <div class="px-4 py-2.5 bg-white border border-gray-100 rounded-xl shadow-sm flex items-center">
                <i data-lucide="calendar" class="w-4 h-4 text-blue-600 mr-2.5"></i>
                <div>
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest leading-none mb-1">Hari Ini</p>
                    <p class="text-sm font-bold text-gray-700 leading-none">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        
        <!-- Total Penjualan -->
        <div class="bg-white border border-gray-100 rounded-[2rem] p-8 shadow-sm hover:shadow-xl hover:shadow-blue-900/5 transition-all group overflow-hidden relative">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200">
                        <i data-lucide="line-chart" class="w-7 h-7 text-white"></i>
                    </div>
                    <span class="text-[10px] font-black text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg border border-blue-100 uppercase tracking-widest">OMZET</span>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Penjualan</p>
                <h3 class="text-3xl font-black text-gray-900 mt-2">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h3>
                <div class="mt-6 flex items-center text-[10px] font-bold text-green-600">
                    <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i> +12% dari kemarin
                </div>
            </div>
        </div>

        <!-- Total Barang (ADMIN ONLY) -->
        @if(auth()->user()->role == 'admin')
        <div class="bg-white border border-gray-100 rounded-[2rem] p-8 shadow-sm hover:shadow-xl hover:shadow-green-900/5 transition-all group overflow-hidden relative">
             <div class="absolute -right-4 -top-4 w-24 h-24 bg-green-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-14 h-14 bg-green-500 rounded-2xl flex items-center justify-center shadow-lg shadow-green-100">
                        <i data-lucide="package" class="w-7 h-7 text-white"></i>
                    </div>
                    <span class="text-[10px] font-black text-green-600 bg-green-50 px-3 py-1.5 rounded-lg border border-green-100 uppercase tracking-widest">STOK</span>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Barang Terjual</p>
                <h3 class="text-3xl font-black text-gray-900 mt-2">{{ number_format($totalBarang, 0, ',', '.') }} <span class="text-sm font-bold text-gray-400 uppercase tracking-widest">Item</span></h3>
                <div class="mt-6 flex items-center text-[10px] font-bold text-blue-600">
                    <i data-lucide="check-circle" class="w-3 h-3 mr-1"></i> Data Real-time
                </div>
            </div>
        </div>
        @endif

        <!-- Total Pembeli -->
        <div class="bg-white border border-gray-100 rounded-[2rem] p-8 shadow-sm hover:shadow-xl hover:shadow-orange-900/5 transition-all group overflow-hidden relative">
             <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-14 h-14 bg-orange-500 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-100">
                        <i data-lucide="users" class="w-7 h-7 text-white"></i>
                    </div>
                    <span class="text-[10px] font-black text-orange-600 bg-orange-50 px-3 py-1.5 rounded-lg border border-orange-100 uppercase tracking-widest">TRAFFIC</span>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Transaksi</p>
                <h3 class="text-3xl font-black text-gray-900 mt-2">{{ number_format($totalPembeli, 0, ',', '.') }} <span class="text-sm font-bold text-gray-400 uppercase tracking-widest">Customer</span></h3>
                <div class="mt-6 flex items-center text-[10px] font-bold text-orange-600">
                    <i data-lucide="users" class="w-3 h-3 mr-1"></i> {{ $totalPembeli }} Pengunjung
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- CHART SECTION -->
        <div class="lg:col-span-2 bg-white border border-gray-100 rounded-[2rem] p-8 shadow-sm">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Grafik Penjualan Mingguan</h3>
                    <p class="text-xs text-gray-400 font-medium">Total pendapatan kotor selama 7 hari terakhir.</p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 bg-blue-600 rounded-full ring-4 ring-blue-50"></span>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Sesi Aktif</span>
                </div>
            </div>
            <div class="h-[300px] mt-4">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- RIGHT SIDE: INFO & ALERTS -->
        <div class="flex flex-col gap-6">
            <!-- WELCOME MESSAGE -->
            <div class="bg-blue-600 rounded-[2rem] p-8 relative overflow-hidden shadow-xl shadow-blue-200 flex-1 min-h-[220px]">
                <div class="relative z-10">
                    <p class="text-[10px] font-black text-blue-200 uppercase tracking-[0.2em] mb-3">Selamat Datang,</p>
                    <h3 class="text-white text-2xl font-black mb-4 leading-tight">{{ auth()->user()->name }}!</h3>
                    <div class="inline-flex items-center px-4 py-1.5 bg-white/10 backdrop-blur-md rounded-full border border-white/20 text-[10px] font-black text-white hover:bg-white/20 transition-colors uppercase tracking-widest">
                        <i data-lucide="shield" class="w-3 h-3 mr-2"></i> Role: {{ auth()->user()->role }}
                    </div>
                </div>
                
                <div class="absolute -right-16 -bottom-16 w-56 h-56 bg-white/10 rounded-full blur-[80px]"></div>
                <div class="absolute left-1/2 top-0 -translate-x-1/2 w-40 h-40 bg-blue-400/20 rounded-full blur-[60px]"></div>
                
                <i data-lucide="zap" class="absolute right-6 top-1/2 -translate-y-1/2 w-32 h-32 text-white/5 pointer-events-none stroke-[1px]"></i>
            </div>

            <!-- QUICK ALERT -->
            <div class="bg-white border border-gray-100 rounded-[2rem] p-6 shadow-sm">
                <div class="flex items-center space-x-3 text-orange-600 mb-4 font-bold text-sm">
                    <i data-lucide="info" class="w-4 h-4"></i>
                    <span>Informasi Sistem</span>
                </div>
                <p class="text-xs text-gray-500 leading-relaxed font-medium">
                    Pastikan untuk melakukan backup data transaksi secara berkala melalui fitur export excel untuk menjaga keamanan data usaha Anda.
                </p>
                <div class="mt-4 pt-4 border-t border-gray-50">
                    <a href="{{ route('pembelian.index') }}" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:text-blue-700 transition-colors flex items-center">
                        LIHAT RIWAYAT <i data-lucide="chevron-right" class="w-3 h-3 ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- CHART.JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        // Gradient For Chart
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(37, 99, 235, 0.2)');
        gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($salesLabels),
                datasets: [{
                    label: 'Total Penjualan',
                    data: @json($salesData),
                    borderColor: '#2563eb',
                    borderWidth: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    tension: 0.4,
                    fill: true,
                    backgroundColor: gradient,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleFont: { size: 12, weight: 'bold' },
                        bodyFont: { size: 14, weight: '900' },
                        padding: 12,
                        cornerRadius: 12,
                        callbacks: {
                            label: function(context) {
                                return ' Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 10, weight: '600' },
                            color: '#94a3b8'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f1f5f9',
                            drawBorder: false
                        },
                        ticks: {
                            font: { size: 10, weight: '600' },
                            color: '#94a3b8',
                            callback: function(value) {
                                if (value >= 1000000) return (value / 1000000) + 'jt';
                                if (value >= 1000) return (value / 1000) + 'rb';
                                return value;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection