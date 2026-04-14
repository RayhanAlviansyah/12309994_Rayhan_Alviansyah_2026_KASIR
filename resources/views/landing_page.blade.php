<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndoApril - Aplikasi Kasir Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <nav class="container mx-auto px-6 py-4 flex justify-between items-center bg-white">
        <div class="flex items-center space-x-2">
            <div class="bg-blue-600 text-white p-1.5 rounded-md">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <span class="text-xl font-bold text-blue-600">IndoApril</span>
        </div>
        
        <div class="hidden md:flex space-x-8 text-gray-600 font-medium">
            <a href="#" class="hover:text-blue-600 transition">Fitur</a>
            <a href="#" class="hover:text-blue-600 transition">Harga</a>
            <a href="#" class="hover:text-blue-600 transition">Testimoni</a>
        </div>

        <div>
            <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-full shadow-md transition">Coba Gratis</a>
        </div>
    </nav>

    <section class="container mx-auto px-6 py-16 md:py-24 grid md:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight text-gray-900">
                Kelola Toko Jadi <br>
                <span class="text-blue-600">Lebih Mudah</span> & Cepat
            </h1>
            <p class="text-lg text-gray-500 max-w-lg">
                IndoApril adalah aplikasi kasir (POS) modern yang dirancang untuk membantu UMKM hingga bisnis besar mengelola transaksi, stok, dan laporan keuangan dalam satu platform.
            </p>
            <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 pt-4">
                <a href="{{ route('login') }}" class="flex justify-center items-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg shadow-lg transition">
                    Mulai Sekarang 
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                <a href="#" class="flex justify-center items-center bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-3 px-6 rounded-lg shadow-sm transition">
                    Lihat Demo
                </a>
            </div>
            <div class="flex space-x-6 text-sm text-gray-500 pt-2">
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Tanpa Kartu Kredit
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Gratis 14 Hari
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute inset-0 bg-blue-100 rounded-full blur-3xl opacity-50 transform -translate-y-10 scale-110 -z-10"></div>
            
            <div class="bg-white rounded-2xl shadow-2xl p-6 border border-gray-100 transform rotate-1 hover:rotate-0 transition duration-500">
                <div class="flex justify-between items-center mb-6">
                    <div class="w-32 h-4 bg-gray-200 rounded"></div>
                    <div class="w-8 h-8 bg-blue-600 rounded-full"></div>
                </div>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-xl h-24 flex items-center justify-center border border-gray-100">
                        <svg class="w-8 h-8 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 3a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V5a2 2 0 00-2-2H5zm0 2h10v7h-2l-1 2H8l-1-2H5V5z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="bg-gray-50 rounded-xl h-24 flex items-center justify-center border border-gray-100">
                        <svg class="w-8 h-8 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>
                    </div>
                    <div class="bg-gray-50 rounded-xl h-24 flex items-center justify-center border border-gray-100">
                        <svg class="w-8 h-8 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 0l-2 2a1 1 0 101.414 1.414L8 10.414l1.293 1.293a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="w-full h-3 bg-gray-200 rounded"></div>
                    <div class="w-4/5 h-3 bg-gray-200 rounded"></div>
                    <div class="w-2/3 h-3 bg-gray-200 rounded"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="container mx-auto px-6 py-16 bg-white rounded-3xl mt-8">
        <div class="text-center mb-12">
            <p class="text-blue-600 font-bold text-sm tracking-widest uppercase mb-2">Keunggulan Kami</p>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Mengapa Memilih IndoApril?</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-gray-50 hover:-translate-y-1 transition duration-300">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Transaksi Kilat</h3>
                <p class="text-gray-500 leading-relaxed text-sm">
                    Proses pembayaran kurang dari 5 detik dengan integrasi berbagai metode pembayaran digital.
                </p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-gray-50 hover:-translate-y-1 transition duration-300">
                <div class="w-12 h-12 bg-blue-600 text-white rounded-xl flex items-center justify-center mb-6">
                    <div class="w-5 h-5 bg-white rounded-sm opacity-50"></div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Manajemen Stok</h3>
                <p class="text-gray-500 leading-relaxed text-sm">
                    Update stok otomatis secara real-time dan notifikasi saat barang mulai menipis.
                </p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-gray-50 hover:-translate-y-1 transition duration-300">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Laporan Akurat</h3>
                <p class="text-gray-500 leading-relaxed text-sm">
                    Pantau omzet harian hingga bulanan dengan grafik yang mudah dimengerti dari mana saja.
                </p>
            </div>
        </div>
    </section>

    <footer class="bg-[#111827] text-gray-400 py-16 mt-16">
        <div class="container mx-auto px-6 grid md:grid-cols-4 gap-12">
            <div class="md:col-span-2 space-y-6">
                <div class="flex items-center space-x-2">
                    <div class="bg-blue-600 text-white p-1 rounded">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <span class="text-xl font-bold text-white">IndoApril</span>
                </div>
                <p class="text-sm leading-relaxed max-w-sm">
                    Memberdayakan jutaan pengusaha Indonesia dengan teknologi kasir yang handal dan mudah digunakan.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-gray-700 transition">
                        <span class="text-white text-xs font-bold">f</span>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-gray-700 transition">
                        <span class="text-white text-xs font-bold">ig</span>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-gray-700 transition">
                        <span class="text-white text-xs font-bold">in</span>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="text-white font-bold mb-6">Perusahaan</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-white transition">Karir</a></li>
                    <li><a href="#" class="hover:text-white transition">Blog</a></li>
                    <li><a href="#" class="hover:text-white transition">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-6">Bantuan</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="#" class="hover:text-white transition">Pusat Bantuan</a></li>
                    <li><a href="#" class="hover:text-white transition">Panduan Pengguna</a></li>
                    <li><a href="#" class="hover:text-white transition">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>
    </footer>

</body>
</html>