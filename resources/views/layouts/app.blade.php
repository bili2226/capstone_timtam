<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sinergi Teknoglobal Perkasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="flex h-screen overflow-hidden bg-gray-100">
        <!-- Sidebar Overlay -->
        <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 z-20 bg-black bg-opacity-50 transition-opacity opacity-0 pointer-events-none md:hidden" aria-hidden="true"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-[#0A1F44] text-white flex flex-col flex-shrink-0 transition-transform duration-300 transform -translate-x-full md:relative md:translate-x-0 shadow-xl md:shadow-none">
            <!-- Logo Area -->
            <div class="p-6 flex flex-col items-center border-b border-blue-900/50 relative">
                <button onclick="toggleSidebar()" class="absolute top-4 right-4 md:hidden text-gray-400 hover:text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <div class="mb-4">
                    <img src="{{ asset('images/logo3.png') }}" alt="Sinergi Logo" class="w-63 h-auto">
                </div>
                <div class="text-center">
                    <p class="text-xs text-cyan-400 font-medium tracking-wide">SISTEM INVENTARIS</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg group transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#1e40af] text-white' : 'text-gray-300 hover:bg-[#1e3a8a] hover:text-white' }}">
                    <svg class="mr-3 h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-cyan-300' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Overview
                </a>

                <a href="{{ route('spareparts.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg group transition-colors {{ request()->routeIs('spareparts.index') ? 'bg-[#1e40af] text-white' : 'text-gray-300 hover:bg-[#1e3a8a] hover:text-white' }}">
                    <svg class="mr-3 h-5 w-5 {{ request()->routeIs('spareparts.index') ? 'text-cyan-300' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Data Sparepart
                </a>

                <a href="{{ route('transactions.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg group transition-colors {{ request()->routeIs('transactions.index') ? 'bg-[#1e40af] text-white' : 'text-gray-300 hover:bg-[#1e3a8a] hover:text-white' }}">
                    <svg class="mr-3 h-5 w-5 {{ request()->routeIs('transactions.index') ? 'text-cyan-300' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    Transaksi
                </a>

                <a href="{{ route('reports.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg group transition-colors {{ request()->routeIs('reports.index') ? 'bg-[#1e40af] text-white' : 'text-gray-300 hover:bg-[#1e3a8a] hover:text-white' }}">
                    <svg class="mr-3 h-5 w-5 {{ request()->routeIs('reports.index') ? 'text-cyan-300' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Laporan
                </a>
                
                @if(Auth::user()->username === 'admin' || Auth::user()->role === 'admin')
                <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg group transition-colors {{ request()->routeIs('users.index') ? 'bg-[#1e40af] text-white' : 'text-gray-300 hover:bg-[#1e3a8a] hover:text-white' }}">
                    <svg class="mr-3 h-5 w-5 {{ request()->routeIs('users.index') ? 'text-cyan-300' : 'text-gray-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Pengguna
                </a>
                @endif
            </nav>

            <!-- Footer -->
            <div class="p-4 border-t border-blue-900/50">
                <p class="text-xs text-center text-gray-400">&copy; 2024 PT STP</p>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-hidden bg-gray-100">
            <!-- Header -->
            <header class="flex items-center justify-between px-4 sm:px-8 py-5 bg-[#0A1F44] text-white shadow-sm sticky top-0 z-10 md:static">
                <div class="flex items-center">
                    <button onclick="toggleSidebar()" class="mr-4 md:hidden text-gray-300 hover:text-white focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-xl sm:text-2xl font-bold truncate">Dashboard Inventaris</h1>
                </div>

                @guest
                <button onclick="toggleLoginModal()" class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-[#2D4A8C] hover:bg-[#385ba6] text-white text-xs sm:text-sm font-medium rounded-md transition-colors shadow-sm ring-1 ring-white/10 whitespace-nowrap">
                    <svg class="mr-2 h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span class="hidden sm:inline">Login untuk Admin</span>
                    <span class="sm:hidden">Login</span>
                </button>
                @else
                <div class="flex items-center space-x-4">
                    <div class="flex flex-col items-center text-center mr-3 hidden sm:flex">
                        <span class="text-sm font-semibold">{{ Auth::user()->name }}</span>
                        <span class="text-xs text-blue-200 uppercase tracking-wider">
                            {{ (Auth::user()->role === 'admin' || Auth::user()->username === 'admin') ? 'Administrator' : (Auth::user()->job_title ?? 'Guest') }}
                        </span>
                    </div>
                     <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-3 py-2 bg-[#2D4A8C] hover:bg-[#385ba6] text-white text-sm font-medium rounded-md transition-colors shadow-sm ring-1 ring-white/10">
                            <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.636 5.636a9 9 0 1012.728 0M12 3v9" />
                            </svg>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
                @endguest
            </header>

            <!-- Scrollable Content -->
            <div class="flex-1 overflow-y-auto p-4 sm:p-8">
                <!-- Global Success Message -->
                @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert" x-data="{ show: true }" x-show="show">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                    <span class="absolute top-0 bottom-0 right-0 px-4 py-3" @click="show = false">
                        <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
                    </span>
                </div>
                @endif
                
                <!-- Global Error Message -->
                @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert" x-data="{ show: true }" x-show="show">
                    <strong class="font-bold">Error!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                     <span class="absolute top-0 bottom-0 right-0 px-4 py-3" @click="show = false">
                        <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
                    </span>
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
    

    <!-- Login Modal -->
    <div id="loginModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="toggleLoginModal()"></div>
        
        <!-- Modal Container -->
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                
                <div class="relative transform overflow-hidden rounded-lg border border-blue-900 bg-blue-900 text-left shadow-xl transition-all sm:w-full sm:max-w-md" style="background-color: #0A1F44;">
                    
                    <!-- Header -->
                    <div class="flex items-center justify-between border-b border-blue-800 px-6 py-4">
                        <h3 class="flex items-center text-lg font-medium leading-6 text-white" id="modal-title">
                            <svg class="mr-2 h-5 w-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Login Required
                        </h3>
                        <button type="button" class="text-gray-400 hover:text-white" onclick="toggleLoginModal()">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Body -->
                    <div class="px-8 py-6">
                        <div class="mb-8 text-center">
                            <p class="mb-4 text-sm font-medium text-cyan-400">Sistem Inventaris Sparepart</p>
                            <!-- Logo -->
                            <div class="mb-6 flex items-center justify-center">
                                <img src="{{ asset('images/logo.png') }}" alt="Sinergi Logo" class="w-64 h-auto">
                            </div>
                        </div>

                        <p class="mb-4 text-sm text-gray-300">Silakan login untuk mengakses fitur ini</p>
                        
                        <form action="{{ route('login.perform') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="username" class="mb-1 block text-sm font-medium text-gray-400">Username</label>
                                <input type="text" name="username" id="username" value="{{ old('username') }}" class="block w-full rounded-md border {{ $errors->has('username') ? 'border-red-500' : 'border-gray-600' }} bg-gray-800 px-3 py-2 text-sm text-white shadow-sm placeholder-gray-500 focus:border-blue-500 focus:outline-none focus:ring-blue-500" placeholder="Masukkan username" required>
                                @error('username')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-6">
                                <label for="password" class="mb-1 block text-sm font-medium text-gray-400">Password</label>
                                <input type="password" name="password" id="password" class="block w-full rounded-md border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-600' }} bg-gray-800 px-3 py-2 text-sm text-white shadow-sm placeholder-gray-500 focus:border-blue-500 focus:outline-none focus:ring-blue-500" placeholder="Masukkan password" required>
                                @error('password')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="flex gap-3">
                                <button type="button" class="inline-flex w-full justify-center rounded-md border border-gray-600 bg-transparent px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-gray-700 focus:outline-none sm:text-sm" onclick="toggleLoginModal()">Batal</button>
                                <button type="submit" class="inline-flex w-full justify-center rounded-md border border-transparent bg-cyan-500 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-cyan-600 focus:outline-none sm:text-sm">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Modal -->
    @if(session('login_success'))
    <div id="welcomeModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

        <!-- Modal Container -->
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:w-full sm:max-w-sm">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                <!-- Heroicon name: outline/check -->
                                <svg class="h-6 w-6 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Login Berhasil</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">{{ session('login_success') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm" onclick="document.getElementById('welcomeModal').style.display='none'">
                            OK
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                // Open sidebar
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('opacity-0', 'pointer-events-none');
            } else {
                // Close sidebar
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0', 'pointer-events-none');
            }
        }

        function toggleLoginModal() {
            const modal = document.getElementById('loginModal');
            modal.classList.toggle('hidden');
        }

        // Auto-open modal if there are login errors
        @if($errors->has('username') || $errors->has('password'))
            document.getElementById('loginModal').classList.remove('hidden');
        @endif
    </script>
</body>
</html>
