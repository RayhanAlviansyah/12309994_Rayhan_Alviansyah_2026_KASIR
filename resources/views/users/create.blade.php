<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndoApril - Dashboard</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden bg-white">
        
 <div class="p-8 flex-1 overflow-y-auto bg-white text-gray-800">
    
    <div class="flex justify-between items-start mb-6">
        <div>
            <div class="flex items-center text-sm text-gray-400 mb-4 space-x-2">
                <i data-lucide="home" class="w-4 h-4"></i>
                <span>&rsaquo;</span>
                <span class="text-gray-600 font-medium">User</span>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">User</h2>
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-8 mt-2">
        
        <form action="{{ route('users.store') }}" method="POST">
            @csrf

                <div class="flex justify-between items-center mb-6">
        <a href="{{ route('users.index') }}" class="px-4 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md transition-colors flex items-center">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i> Kembali
        </a>
    </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" name="email" placeholder="petugas@gmail.com" class="w-full border border-gray-200 rounded-md px-4 py-2 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm text-gray-700">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        Nama <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" placeholder="Petugas" class="w-full border border-gray-200 rounded-md px-4 py-2 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm text-gray-700">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        Role <span class="text-rose-500">*</span>
                    </label>
                    <select name="role" class="w-full border border-gray-200 rounded-md px-4 py-2 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm text-gray-700 bg-white">
                        <option value="admin">Admin</option>
                        <option value="employee" selected>Employee</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">
                        Password
                    </label>
                    <input type="password" name="password" class="w-full border border-gray-200 rounded-md px-4 py-2 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm text-gray-700">
                </div>

            </div>

            <div class="flex justify-end mt-8">
                <button type="submit" class="px-8 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md transition-colors shadow-sm">
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>
                </div>

            </div>
        </main>
    </div>
<script>
  // Inisialisasi ikon Lucide
  lucide.createIcons();
</script>
</body>
</html>