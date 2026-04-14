<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndoApril App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <div class="flex h-screen overflow-hidden bg-white">
<aside class="w-64 border-r border-gray-100 flex flex-col bg-white">
            <div class="h-20 flex items-center px-6 border-b border-gray-50">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3 shadow-sm">
                    <i data-lucide="store" class="w-4 h-4 text-white"></i>
                </div>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight">IndoApril</h1>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 bg-blue-600 text-white rounded-xl shadow-sm shadow-blue-200/50 transition-all">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>
                
                <a href="{{ route('produk.index') }}" class="group flex items-center px-4 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition-all duration-200">
                    <i data-lucide="package" class="w-5 h-5 mr-3 text-gray-400 group-hover:text-blue-600 transition-colors"></i>
                    <span class="font-medium text-sm">Produk</span>
                </a>
                
                <a href="{{ route('pembelian.index') }}" class="group flex items-center px-4 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition-all duration-200">
                    <i data-lucide="shopping-bag" class="w-5 h-5 mr-3 text-gray-400 group-hover:text-blue-600 transition-colors"></i>
                    <span class="font-medium text-sm">Pembelian</span>
                </a>

                <div class="pt-4 pb-2">
                    <div class="border-t border-gray-100"></div>
                </div>

                <a href="{{ route('users.index') }}" class="group flex items-center px-4 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition-all duration-200">
                    <i data-lucide="users" class="w-5 h-5 mr-3 text-gray-400 group-hover:text-blue-600 transition-colors"></i>
                    <span class="font-medium text-sm">Users</span>
                </a>
            </nav>
            
            <div class="p-4 border-t border-gray-100">
                <div class="flex items-center px-4 py-3 rounded-xl hover:bg-gray-50 cursor-pointer transition-colors">
                    <div class="w-8 h-8 rounded-full bg-orange-300 flex items-center justify-center text-white mr-3 shrink-0">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 flex flex-col min-w-0">
            <header class="flex items-center justify-between px-8 py-5 bg-white">
                <div class="flex items-center">
                    <div class="relative w-72">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input type="text" placeholder="Cari sesuatu..." class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white">
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <button class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                    </button>
                    <div class="relative" id="userDropdownWrapper">
                        <button id="userDropdownBtn" onclick="toggleDropdown()" class="flex items-center space-x-2 text-sm border-2 border-transparent rounded-full focus:outline-none">
                            <div class="w-9 h-9 rounded-full bg-orange-400 flex items-center justify-center text-white shadow-sm">
                                <i data-lucide="user" class="w-5 h-5"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">
                                {{ auth()->user()->name }}
                            </span>
                        </button>

                        <div id="dropdownUser" class="hidden absolute right-0 mt-3 w-48 bg-white rounded-lg shadow-lg border border-gray-100 z-50">
                            <div class="px-4 py-3 border-b text-sm">
                                <p class="font-medium text-gray-800">{{ auth()->user()?->name }}</p>
                                <p class="text-gray-500 text-xs">{{ auth()->user()?->email }}</p>
                            </div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            @yield('content')

        </main>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>

<script>
    function toggleDropdown() {
        document.getElementById('dropdownUser').classList.toggle('hidden');
    }
window.addEventListener('click', function(e) {
    const dropdown = document.getElementById('dropdownUser');
    const isButton = e.target.closest('#userDropdownBtn');

    if (!isButton && dropdown) {
        dropdown.classList.add('hidden');
    }
});
</script>