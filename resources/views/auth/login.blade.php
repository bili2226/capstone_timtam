@extends('layouts.auth')

@section('content')
<div class="px-6 py-8" x-data="{ role: '{{ $targetRole ?? 'guest' }}' }"> <!-- Role passed from controller -->
    <div class="text-center mb-8">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mx-auto h-24 w-auto mb-4">
        <h2 class="text-xl font-bold text-[#0A1F44]">
            @if(($targetRole ?? 'guest') === 'admin')
                <span class="text-2xl font-black tracking-wider uppercase block">LOGIN ADMIN</span>
            @else
                <span class="text-2xl font-black tracking-wider uppercase block">LOGIN GUEST</span>
            @endif
        </h2>
        <p class="text-gray-500 text-sm mt-2">Masuk ke akun Anda</p>
    </div>

    <!-- Error Messages -->
    @if (session('login_success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('login_success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 text-red-600 text-sm p-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Login Form -->
    <form action="{{ route('login.perform') }}" method="POST">
        @csrf
        <!-- Hidden input to send selected role-type -->
        <input type="hidden" name="login_type" value="{{ $targetRole ?? 'guest' }}">

        <div class="mb-4">
            <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
            <input type="text" name="username" id="username" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500" required>
        </div>
        
        <div class="mb-6">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" id="password" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500" required>
        </div>

        <button type="submit" class="w-full bg-[#0A1F44] hover:bg-[#162d57] text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-150">
            Login
        </button>
    </form>
    
    <!-- Guest Register Link (Only for Guest) -->
    @if(($targetRole ?? 'guest') === 'guest')
    <div class="mt-4 text-center">
        <p class="text-sm text-gray-600">
            Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Daftar di sini</a>
        </p>
    </div>
    @endif
    
    <!-- Optional: Link Home if needed, but not requested. Back button perhaps? -->
    <div class="mt-6 text-center">
        <a href="{{ route('welcome') }}" class="text-xs text-gray-400 hover:text-gray-600 flex items-center justify-center">
            <svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Halaman Utama
        </a>
    </div>
@endsection
