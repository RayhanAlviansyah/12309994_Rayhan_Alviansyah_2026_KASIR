<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndoApril - Solusi POS Modern Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; scroll-behavior: smooth; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        .hero-gradient {
            background: radial-gradient(circle at 10% 20%, rgba(37, 99, 235, 0.05) 0%, rgba(255, 255, 255, 0) 50%);
        }
        .animate-fade-up {
            animation: fadeUp 1s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
        .blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: #3b82f6;
            filter: blur(120px);
            opacity: 0.1;
            z-index: -1;
            border-radius: 50%;
        }
    </style>
</head>
<body class="bg-white text-gray-900 overflow-x-hidden hero-gradient">

    <!-- NAVBAR -->
    <nav class="fixed top-0 w-full z-50 glass px-6 py-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-200">
                    <i data-lucide="shopping-basket" class="w-6 h-6 text-white"></i>
                </div>
                <span class="text-2xl font-black text-gray-900 tracking-tighter">Indo<span class="text-blue-600">April</span></span>
            </div>
            
            <div class="hidden md:flex items-center space-x-10 text-[11px] font-black uppercase tracking-[0.2em] text-gray-400">
                <a href="#fitur" class="hover:text-blue-600 transition-colors">Fitur Utama</a>
                <a href="#" class="hover:text-blue-600 transition-colors">Harga</a>
                <a href="#" class="hover:text-blue-600 transition-colors">Testimoni</a>
            </div>

            <div class="flex items-center space-x-4">
                 <a href="{{ route('login') }}" class="text-[11px] font-black uppercase tracking-widest text-gray-500 hover:text-blue-600 transition-colors px-4">Login</a>
                 <a href="#" class="bg-gray-900 hover:bg-black text-white px-6 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest shadow-xl transition-all active:scale-95">Daftar Sekarang</a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="relative pt-40 pb-24 overflow-hidden">
        <div class="blob -top-24 -left-24"></div>
        <div class="blob top-1/2 -right-24" style="background: #8b5cf6;"></div>

        <div class="container mx-auto px-6 text-center lg:text-left flex flex-col lg:flex-row items-center gap-16">
            <div class="flex-1 space-y-8 animate-fade-up">
                <div class="inline-flex items-center px-4 py-2 bg-blue-50 rounded-full border border-blue-100 text-[10px] font-black text-blue-600 uppercase tracking-[0.2em]">
                    <span class="w-2 h-2 bg-blue-600 rounded-full mr-3 animate-ping"></span> Terpercaya Oleh 1,200+ Pemilik Toko
                </div>
                <h1 class="text-5xl lg:text-7xl font-black text-gray-900 leading-[1.05] tracking-tight">
                    Transformasi Kasir Jadi <span class="text-blue-600 italic">Lebih Cerdas.</span>
                </h1>
                <p class="text-lg text-gray-500 font-medium max-w-xl leading-relaxed">
                    Aplikasi POS (Point of Sale) modern yang dirancang khusus untuk mempercepat transaksi, mengotomatisasi stok, dan memberikan laporan bisnis akurat dalam genggaman Anda.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="{{ route('login') }}" class="group bg-blue-600 hover:bg-blue-700 text-white px-8 py-5 rounded-[1.5rem] font-black text-xs uppercase tracking-widest shadow-2xl shadow-blue-200 transition-all flex items-center justify-center">
                        Coba Demo Gratis <i data-lucide="arrow-right" class="ml-3 w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="#" class="bg-white hover:bg-gray-50 text-gray-900 border-2 border-gray-100 px-8 py-5 rounded-[1.5rem] font-black text-xs uppercase tracking-widest transition-all text-center">
                        Pelajari Fitur
                    </a>
                </div>
            </div>

            <div class="flex-1 w-full lg:w-auto animate-fade-up" style="animation-delay: 0.2s">
                <div class="relative">
                    <div class="absolute inset-0 bg-blue-600 rounded-[3rem] rotate-3 -z-10 shadow-2xl opacity-5"></div>
                    <div class="bg-white p-4 rounded-[3rem] shadow-2xl border border-gray-100 relative group overflow-hidden">
                        <!-- Mockup App Image or UI -->
                        <div class="bg-gray-50 rounded-[2.5rem] border border-gray-100 aspect-video flex items-center justify-center overflow-hidden relative">
                             <div class="absolute inset-0 bg-gradient-to-tr from-blue-600/10 to-transparent"></div>
                             <i data-lucide="layout-dashboard" class="w-24 h-24 text-blue-200 opacity-50 stroke-[1px]"></i>
                             <!-- Decorative elements -->
                             <div class="absolute bottom-6 left-6 p-4 bg-white rounded-2xl shadow-xl border border-gray-50 animate-bounce" style="animation-duration: 4s">
                                 <div class="flex items-center space-x-3">
                                     <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center"><i data-lucide="check" class="w-4 h-4 text-green-600"></i></div>
                                     <div class="text-[10px] font-black text-gray-800 uppercase tracking-widest">Transaksi Berhasil</div>
                                 </div>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- LOGOS -->
    <div class="container mx-auto px-6 py-12 border-y border-gray-50 flex flex-wrap justify-center gap-12 md:gap-24 opacity-30 grayscale hover:grayscale-0 transition-all duration-700">
        <span class="text-xl font-black italic">RETAIL CO.</span>
        <span class="text-xl font-black italic">SMART MART</span>
        <span class="text-xl font-black italic">GROCERY PRO</span>
        <span class="text-xl font-black italic">TECH STORE</span>
        <span class="text-xl font-black italic">COFFEE HUB</span>
    </div>

    <!-- FEATURES Section -->
    <section id="fitur" class="py-32 container mx-auto px-6 relative">
        <div class="text-center max-w-2xl mx-auto mb-20">
            <h2 class="text-[10px] font-black text-blue-600 uppercase tracking-[0.4em] mb-4">Fitur Unggulan</h2>
            <h3 class="text-4xl lg:text-5xl font-black text-gray-900 tracking-tighter">Everything you need to <span class="text-blue-600">Scale Up.</span></h3>
        </div>

        <div class="grid md:grid-cols-3 gap-10">
            <!-- Feature 1 -->
            <div class="group bg-white p-10 rounded-[2.5rem] border border-gray-100 hover:border-blue-100 transition-all hover:shadow-[0_20px_60px_-15px_rgba(59,130,246,0.1)]">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-500">
                    <i data-lucide="zap" class="w-8 h-8"></i>
                </div>
                <h4 class="text-xl font-black text-gray-900 mb-4 uppercase tracking-tighter">Transaksi Secepat Kilat</h4>
                <p class="text-gray-500 font-medium leading-relaxed">
                    Sistem POS yang dioptimalkan untuk performa tinggi. Melayani pelanggan tanpa antrean panjang.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="group bg-white p-10 rounded-[2.5rem] border border-gray-100 hover:border-blue-100 transition-all hover:shadow-[0_20px_60px_-15px_rgba(59,130,246,0.1)]">
                <div class="w-16 h-16 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-orange-500 group-hover:text-white transition-colors duration-500">
                    <i data-lucide="package-search" class="w-8 h-8"></i>
                </div>
                <h4 class="text-xl font-black text-gray-900 mb-4 uppercase tracking-tighter">Stok Real-time Automation</h4>
                <p class="text-gray-500 font-medium leading-relaxed">
                    Kelola ribuan SKU secara otomatis. Notifikasi instan saat stok barang Anda mendekati limit.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="group bg-white p-10 rounded-[2.5rem] border border-gray-100 hover:border-blue-100 transition-all hover:shadow-[0_20px_60px_-15px_rgba(59,130,246,0.1)]">
                <div class="w-16 h-16 bg-green-50 text-green-500 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-green-500 group-hover:text-white transition-colors duration-500">
                    <i data-lucide="pie-chart" class="w-8 h-8"></i>
                </div>
                <h4 class="text-xl font-black text-gray-900 mb-4 uppercase tracking-tighter">Analitik & Laporan Pintar</h4>
                <p class="text-gray-500 font-medium leading-relaxed">
                    Dashboard analitik yang memberi info produk terlaris hingga jam tersibuk di toko Anda.
                </p>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="container mx-auto px-6 mb-32">
        <div class="bg-gray-900 rounded-[3rem] p-16 md:p-24 text-center relative overflow-hidden group">
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-600 rounded-full blur-[120px] opacity-20 group-hover:opacity-40 transition-opacity"></div>
            
            <div class="relative z-10 space-y-8">
                <h2 class="text-4xl md:text-6xl font-black text-white leading-tight">Mulai Transformasi Digital <br> Usaha Anda <span class="text-blue-500 italic">Sekarang.</span></h2>
                <p class="text-gray-400 font-medium max-w-xl mx-auto">
                    Bergabunglah dengan ribuan pengusaha yang telah sukses bermigrasi ke ekosistem POS yang modern. Gratis biaya setup!
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6 pt-6">
                    <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-5 rounded-2xl font-black text-sm uppercase tracking-widest shadow-2xl shadow-blue-900 transition-all">
                        Coba Gratis Selamanya
                    </a>
                    <a href="#" class="text-white border-2 border-white/10 hover:bg-white/5 py-5 px-10 rounded-2xl font-black text-sm uppercase tracking-widest transition-all">
                        Hubungi Sales
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-50 py-20 px-6">
        <div class="container mx-auto grid md:grid-cols-4 gap-16">
            <div class="md:col-span-2 space-y-8">
                 <div class="flex items-center space-x-2">
                    <div class="bg-blue-600 p-1.5 rounded-lg">
                        <i data-lucide="shopping-basket" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-xl font-black text-gray-900 tracking-tighter">Indo<span class="text-blue-600">April</span></span>
                </div>
                <p class="text-sm font-medium text-gray-400 max-w-sm leading-relaxed">
                    Kami hadir untuk mendigitalisasi setiap gerai retail di Indonesia dengan solusi teknologi yang terjangkau namun berkelas dunia.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="p-3 bg-gray-50 rounded-xl text-gray-400 hover:text-blue-600 transition-colors"><i data-lucide="facebook" class="w-5 h-5 font-black"></i></a>
                    <a href="#" class="p-3 bg-gray-50 rounded-xl text-gray-400 hover:text-blue-600 transition-colors"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                    <a href="#" class="p-3 bg-gray-50 rounded-xl text-gray-400 hover:text-blue-600 transition-colors"><i data-lucide="twitter" class="w-5 h-5"></i></a>
                </div>
            </div>

            <div>
                 <h5 class="text-[10px] font-black text-gray-900 uppercase tracking-[0.3em] mb-8">Navigation</h5>
                 <ul class="space-y-4 text-xs font-black text-gray-400 uppercase tracking-widest">
                     <li><a href="#" class="hover:text-blue-600">Company</a></li>
                     <li><a href="#" class="hover:text-blue-600">Product</a></li>
                     <li><a href="#" class="hover:text-blue-600">Resources</a></li>
                     <li><a href="#" class="hover:text-blue-600">Support</a></li>
                 </ul>
            </div>

            <div>
                 <h5 class="text-[10px] font-black text-gray-900 uppercase tracking-[0.3em] mb-8">Office</h5>
                 <p class="text-[11px] font-bold text-gray-400 leading-relaxed uppercase tracking-wider">
                     Digital Park Indonesia, <br>
                     Blok A2 No. 8-10 <br>
                     Jakarta Selatan, 12240
                 </p>
            </div>
        </div>
        <div class="container mx-auto mt-20 pt-8 border-t border-gray-50 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest">&copy; 2026 IndoApril Smart POS. Built with Love for Indonesia.</p>
            <div class="flex space-x-10 text-[10px] font-black text-gray-300 uppercase tracking-widest">
                 <a href="#" class="hover:text-gray-600 transition-colors">Privacy Policy</a>
                 <a href="#" class="hover:text-gray-600 transition-colors">Terms of Service</a>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>