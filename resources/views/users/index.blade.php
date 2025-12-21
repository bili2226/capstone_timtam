@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border border-indigo-100">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Manajemen Pengguna</h2>
                <p class="text-gray-500 mt-1">Daftar pengguna sistem inventaris</p>
            </div>
            <button onclick="document.getElementById('addUserModal').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Tambah Admin Baru
            </button>
        </div>
    </div>

    <!-- User List -->
    <div class="bg-white rounded-lg shadow-sm border border-indigo-100 divide-y divide-gray-100">
        @foreach($users as $user)
        <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-gray-50 transition-colors gap-4">
            <div class="flex items-center gap-4">
                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="font-medium text-gray-900">{{ $user->name }}</h3>
                    <p class="text-gray-500 text-sm">@ {{ $user->username }}</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <span class="px-3 py-1 rounded-full text-xs font-medium 
                    {{ in_array($user->role, ['admin', 'operator']) ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' }}">
                    {{ in_array($user->role, ['admin', 'operator']) ? 'Admin' : ucfirst($user->role) }}
                </span>
                
                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-400 hover:text-red-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Info Box -->
    <div class="bg-blue-50 rounded-lg p-4 border border-blue-100">
        <p class="text-blue-800 text-sm">
            <span class="font-bold">Catatan:</span> Fitur manajemen pengguna hanya dapat diakses oleh Admin.
        </p>
    </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg w-full max-w-md p-4 sm:p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-blue-900 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Tambah Admin Baru
            </h3>
            <button onclick="document.getElementById('addUserModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm mb-2">Username <span class="text-red-500">*</span></label>
                <input type="text" name="username" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" placeholder="Masukkan username" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm mb-2">Password <span class="text-red-500">*</span></label>
                <input type="password" name="password" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" placeholder="Masukkan password" required minlength="6">
                <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter</p>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm mb-2">Role</label>
                <input type="text" value="Admin" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-500 focus:outline-none" readonly>
                <input type="hidden" name="role" value="admin">
                <p class="text-xs text-gray-500 mt-1">Akun ini akan memiliki akses penuh sebagai Admin.</p>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('addUserModal').classList.add('hidden')" class="flex-1 bg-white border border-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-50 font-medium">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800 font-medium">
                    Tambah Pengguna
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
