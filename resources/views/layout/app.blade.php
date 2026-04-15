<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndoApril POS - Premium System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .sidebar-active {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2);
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }
    </style>
</head>

<body class="bg-[#f8fafc] text-slate-700 antialiased">
<div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-72 bg-white border-r border-slate-100 flex flex-col relative z-20 shadow-[10px_0_30px_-15px_rgba(0,0,0,0.02)]">
        <!-- Logo Section -->
        <div class="h-24 flex items-center px-8">
            <div class="w-11 h-11 bg-blue-600 rounded-[1rem] flex items-center justify-center mr-4 shadow-xl shadow-blue-200">
                <i data-lucide="shopping-bag" class="w-6 h-6 text-white stroke-[2.5px]"></i>
            </div>
            <div>
                <h1 class="text-xl font-black text-slate-900 tracking-tight leading-none">IndoApril</h1>
                <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mt-1 opacity-60">Smart POS</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-6 py-4 space-y-2 overflow-y-auto custom-scrollbar">
            
            <p class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Main Navigation</p>

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center px-5 py-3.5 rounded-2xl transition-all duration-300 group
               {{ request()->routeIs('dashboard') 
               ? 'sidebar-active text-white' 
               : 'text-slate-500 hover:bg-blue-50 hover:text-blue-600' }}">
                <i data-lucide="layout-grid" class="w-5 h-5 mr-4 {{ request()->routeIs('dashboard') ? '' : 'group-hover:scale-110 transition-transform' }}"></i>
                <span class="font-bold text-sm tracking-tight">Dashboard</span>
            </a>

            <!-- Produk -->
            <a href="{{ route('produk.index') }}"
               class="flex items-center px-5 py-3.5 rounded-2xl transition-all duration-300 group
               {{ request()->routeIs('produk.*') 
               ? 'sidebar-active text-white' 
               : 'text-slate-500 hover:bg-blue-50 hover:text-blue-600' }}">
                <i data-lucide="package" class="w-5 h-5 mr-4 {{ request()->routeIs('produk.*') ? '' : 'group-hover:scale-110 transition-transform' }}"></i>
                <span class="font-bold text-sm tracking-tight">Data Produk</span>
            </a>

            <!-- Member -->
            <a href="{{ route('pembeli.index') }}"
               class="flex items-center px-5 py-3.5 rounded-2xl transition-all duration-300 group
               {{ request()->routeIs('pembeli.*') 
               ? 'sidebar-active text-white' 
               : 'text-slate-500 hover:bg-blue-50 hover:text-blue-600' }}">
                <i data-lucide="users" class="w-5 h-5 mr-4 {{ request()->routeIs('pembeli.*') ? '' : 'group-hover:scale-110 transition-transform' }}"></i>
                <span class="font-bold text-sm tracking-tight">Manajemen Member</span>
            </a>

            <!-- Pembelian -->
            <a href="{{ route('pembelian.index') }}"
               class="flex items-center px-5 py-3.5 rounded-2xl transition-all duration-300 group
               {{ request()->routeIs('pembelian.*') 
               ? 'sidebar-active text-white' 
               : 'text-slate-500 hover:bg-blue-50 hover:text-blue-600' }}">
                <i data-lucide="shopping-cart" class="w-5 h-5 mr-4 {{ request()->routeIs('pembelian.*') ? '' : 'group-hover:scale-110 transition-transform' }}"></i>
                <span class="font-bold text-sm tracking-tight">Riwayat Transaksi</span>
            </a>

            @if(auth()->check() && in_array(auth()->user()->role, ['admin']))
            <div class="pt-8 pb-4">
                <p class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Management Area</p>
            </div>

            <!-- Users -->
            <a href="{{ route('users.index') }}"
               class="flex items-center px-5 py-3.5 rounded-2xl transition-all duration-300 group
               {{ request()->routeIs('users.*') 
               ? 'sidebar-active text-white' 
               : 'text-slate-500 hover:bg-blue-50 hover:text-blue-600' }}">
                <i data-lucide="user-cog" class="w-5 h-5 mr-4 {{ request()->routeIs('users.*') ? '' : 'group-hover:scale-110 transition-transform' }}"></i>
                <span class="font-bold text-sm tracking-tight">Kelola Pengguna</span>
            </a>

            <!-- Barang Masuk -->
            <a href="{{ route('barang-masuk.index') }}"
               class="flex items-center px-5 py-3.5 rounded-2xl transition-all duration-300 group
               {{ request()->routeIs('barang-masuk.*') 
               ? 'sidebar-active text-white' 
               : 'text-slate-500 hover:bg-blue-50 hover:text-blue-600' }}">
                <i data-lucide="truck" class="w-5 h-5 mr-4 {{ request()->routeIs('barang-masuk.*') ? '' : 'group-hover:scale-110 transition-transform' }}"></i>
                <span class="font-bold text-sm tracking-tight">Barang Masuk</span>
            </a>
            @endif

        </nav>

        <!-- FOOTER SIDEBAR -->
        <div class="p-6">
            <div class="bg-slate-50 rounded-3xl p-5 border border-slate-100 relative overflow-hidden group">
                <div class="relative z-10">
                    <div class="flex items-center mb-3">
                        <div class="w-8 h-8 rounded-xl bg-orange-500 flex items-center justify-center text-white mr-3 shadow-lg shadow-orange-100">
                            <i data-lucide="smile" class="w-4 h-4"></i>
                        </div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Sesi Aktif</span>
                    </div>
                    <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] font-medium text-slate-400 mt-0.5 uppercase tracking-tighter">{{ auth()->user()->role }} Account</p>
                </div>
                <i data-lucide="sparkles" class="absolute -right-2 -bottom-2 w-12 h-12 text-blue-600/5 group-hover:text-blue-600/10 transition-colors duration-500"></i>
            </div>
        </div>
    </aside>

    <!-- CONTENT AREA -->
    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <!-- TOP HEADER -->
        <header class="h-20 flex items-center justify-between px-10 bg-white/80 backdrop-blur-md border-b border-slate-100 relative z-10">
            <div>
                <!-- Dynamic Title based on route can go here if needed -->
            </div>
            
            <div class="flex items-center space-x-6">
                <!-- Notifications -->
                <button class="w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-50 hover:text-blue-600 transition-all relative">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                </button>

                <!-- Profile Dropdown -->
                <div class="relative" id="profileDropdown">
                    <button id="profileBtn" onclick="toggleUserDropdown()" class="flex items-center space-x-3 p-1.5 pr-4 rounded-2xl hover:bg-slate-50 transition-all border border-transparent hover:border-slate-100">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-slate-200 to-slate-100 flex items-center justify-center text-slate-500 overflow-hidden">
                             <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff" alt="Avatar" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left hidden sm:block">
                            <p class="text-xs font-bold text-slate-900 leading-none">{{ auth()->user()->name }}</p>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-1">{{ auth()->user()->role }}</p>
                        </div>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 ml-1"></i>
                    </button>

                    <!-- Dropdown Content -->
                    <div id="dropdownMenu" class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden animate-in fade-in slide-in-from-top-2 duration-200">
                        <div class="px-5 py-4 bg-slate-50/50 border-b border-slate-100">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Akun Saya</p>
                            <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        
                        <div class="p-2">
                             <a href="#" class="flex items-center px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition-all">
                                <i data-lucide="settings" class="w-4 h-4 mr-3"></i> Pengaturan
                            </a>
                        </div>

                        <div class="p-2 border-t border-slate-50">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center px-4 py-2.5 text-xs font-bold text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                    <i data-lucide="log-out" class="w-4 h-4 mr-3"></i> Keluar Sesi
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <div class="flex-1 relative overflow-hidden">
            @yield('content')
        </div>

    </main>
</div>

<script>
    lucide.createIcons();

    function toggleUserDropdown() {
        const menu = document.getElementById('dropdownMenu');
        menu.classList.toggle('hidden');
    }

    window.addEventListener('click', function(e) {
        const menu = document.getElementById('dropdownMenu');
        const btn = document.getElementById('profileBtn');
        
        if (!btn.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
</script>

</body>
</html>