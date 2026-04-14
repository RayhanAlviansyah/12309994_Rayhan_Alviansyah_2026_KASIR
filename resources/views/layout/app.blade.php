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

    <!-- SIDEBAR -->
    <aside class="w-64 border-r border-gray-100 flex flex-col bg-white">
        <div class="h-20 flex items-center px-6 border-b border-gray-50">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3 shadow-sm">
                <i data-lucide="store" class="w-4 h-4 text-white"></i>
            </div>
            <h1 class="text-xl font-bold text-gray-900 tracking-tight">IndoApril</h1>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center px-4 py-3 rounded-xl transition-all
               {{ request()->routeIs('dashboard') 
               ? 'bg-blue-600 text-white shadow-sm shadow-blue-200/50' 
               : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i>
                <span class="font-medium text-sm">Dashboard</span>
            </a>

            <!-- Produk -->
            <a href="{{ route('produk.index') }}"
               class="group flex items-center px-4 py-3 rounded-xl transition-all
               {{ request()->routeIs('produk.*') 
               ? 'bg-blue-600 text-white' 
               : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                <i data-lucide="package" class="w-5 h-5 mr-3"></i>
                <span class="font-medium text-sm">Produk</span>
            </a>

            <!-- Pembelian -->
            <a href="{{ route('pembelian.index') }}"
               class="group flex items-center px-4 py-3 rounded-xl transition-all
               {{ request()->routeIs('pembelian.*') 
               ? 'bg-blue-600 text-white' 
               : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                <i data-lucide="shopping-bag" class="w-5 h-5 mr-3"></i>
                <span class="font-medium text-sm">Pembelian</span>
            </a>

            <div class="pt-4 pb-2">
                <div class="border-t border-gray-100"></div>
            </div>
            @if(auth()->check() && in_array(auth()->user()->role, ['admin']))
            <!-- Users -->
            <a href="{{ route('users.index') }}"
               class="group flex items-center px-4 py-3 rounded-xl transition-all
               {{ request()->routeIs('users.*') 
               ? 'bg-blue-600 text-white' 
               : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                <i data-lucide="users" class="w-5 h-5 mr-3"></i>
                <span class="font-medium text-sm">Users</span>
            </a>
            @endif

        </nav>

        <!-- USER INFO -->
        <div class="p-4 border-t border-gray-100">
            <div class="flex items-center px-4 py-3 rounded-xl hover:bg-gray-50">
                <div class="w-8 h-8 rounded-full bg-orange-300 flex items-center justify-center text-white mr-3">
                    <i data-lucide="user" class="w-4 h-4"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 flex flex-col min-w-0">

        <!-- HEADER -->
        <header class="flex items-center justify-end px-8 py-5 bg-white">
            <div class="flex items-center space-x-4">

                <button class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                </button>

                <div class="relative" id="userDropdownWrapper">
                    <button id="userDropdownBtn" onclick="toggleDropdown()"
                            class="flex items-center space-x-2 text-sm">
                        <div class="w-9 h-9 rounded-full bg-orange-400 flex items-center justify-center text-white">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-700">
                            {{ auth()->user()->name }}
                        </span>
                    </button>

                    <!-- DROPDOWN -->
                    <div id="dropdownUser"
                         class="hidden absolute right-0 mt-3 w-48 bg-white rounded-lg shadow-lg border z-50">

                        <div class="px-4 py-3 border-b text-sm">
                            <p class="font-medium">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                        </div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </header>

        <!-- CONTENT -->
        @yield('content')

    </main>
</div>

<script>
    lucide.createIcons();

    function toggleDropdown() {
        document.getElementById('dropdownUser').classList.toggle('hidden');
    }

    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById('dropdownUser');
        const button = e.target.closest('#userDropdownBtn');

        if (!button && dropdown) {
            dropdown.classList.add('hidden');
        }
    });
</script>

</body>
</html>