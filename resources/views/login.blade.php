<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] h-screen flex items-center justify-center p-4">

    <div class="bg-white p-8 sm:p-10 rounded-[1.5rem] shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-gray-100 w-full max-w-lg">
        
        <h2 class="text-[1.35rem] font-semibold text-[#1e3a8a] mb-8">Log In Form</h2>

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            @if(session('error'))
            <div class="text-red-500 text-sm mb-3">
                {{ session('error') }}
            </div>
            @endif
            <div>
                <label for="email" class="block text-[0.8rem] font-medium text-gray-400 mb-1.5">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="w-full px-4 py-2 border border-gray-100 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                    required
                >
            </div>

            <div>
                <label for="password" class="block text-[0.8rem] font-medium text-gray-400 mb-1.5">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="w-full px-4 py-2 border border-gray-100 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                    required
                >
            </div>

            <div class="pt-4">
                <button 
                    type="submit" 
                    class="w-full bg-[#2557d6] hover:bg-blue-700 text-white text-sm font-medium py-3 px-4 rounded-md transition duration-200"
                >
                    Log In
                </button>
            </div>
            
        </form>
    </div>

</body>
</html>