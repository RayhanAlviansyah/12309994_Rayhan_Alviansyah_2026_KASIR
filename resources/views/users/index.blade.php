@extends('layout.app')
@section('content')


<div class="p-8 flex-1 overflow-y-auto bg-white text-gray-800">
    
    <div class="flex items-center text-sm text-gray-400 mb-4 space-x-2">
        <i data-lucide="home" class="w-4 h-4"></i>
        <span>&rsaquo;</span>
        <span class="text-gray-600 font-medium">User</span>
    </div>

    <h2 class="text-2xl font-bold text-gray-900 mb-6">User</h2>

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
        
        <div class="flex justify-end mb-6">
            <a href="{{ route('users.create') }}" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md transition-colors shadow-sm">
                Tambah User
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-sm border-b border-gray-100">
                        <th class="py-3 px-4 font-medium w-16">#</th>
                        <th class="py-3 px-4 font-medium">Email</th>
                        <th class="py-3 px-4 font-medium">Nama</th>
                        <th class="py-3 px-4 font-medium">Role</th>
                        <th class="py-3 px-4 font-medium text-center w-48">Aksi</th>
                    </tr>
                </thead>
                    <tbody class="text-sm">
                    @foreach($users as $i => $user)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50">
                        <td class="py-4 px-4">{{ $i+1 }}</td>
                        <td class="py-4 px-4">{{ $user->email }}</td>
                        <td class="py-4 px-4">{{ $user->name }}</td>
                        <td class="py-4 px-4">
                            {{ $user->role }}
                        </td>
                        <td class="py-4 px-4 flex justify-center space-x-2">

                            <a href="{{ route('users.edit',$user->id) }}"
                            class="px-4 py-1.5 bg-yellow-400 text-white rounded text-xs">
                                Edit
                            </a>

                            <form action="{{ route('users.destroy',$user->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="px-4 py-1.5 bg-rose-500 text-white rounded text-xs">
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                    </tbody>
            </table>
        </div>

    </div>
</div>
                </div>

            </div>

@endsection