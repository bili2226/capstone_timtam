@extends('layouts.auth')

@section('content')
<div class="flex flex-col items-center justify-center h-full">
    <!-- Header/Logo Section -->
    <div class="text-center mb-10">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mx-auto h-32 w-auto mb-6 drop-shadow-lg">
        <h1 class="text-3xl font-bold text-[#0A1F44] mb-2 font-['Inter']">Selamat Datang</h1>
        <p class="text-base text-gray-500 max-w-sm mx-auto">Sistem Informasi Manajemen Inventaris <br> PT Sinergi Teknoglobal Perkasa</p>
    </div>

    <!-- Calls to Action -->
    <div class="w-full max-w-xs space-y-4">
        <!-- Admin Login Button -->
        <a href="{{ route('login.admin') }}" 
           class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-[#0A1F44] hover:bg-[#162d57] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-md transition-all duration-200 transform hover:-translate-y-0.5">
            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                <!-- User Shield/Admin Icon -->
                <svg class="h-5 w-5 text-cyan-400 group-hover:text-cyan-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" d="M10 2a1 1 0 00-.757.349L3.42 8.228A2 2 0 003 9.414v4.172a2 2 0 002 2h2a2 2 0 002-2v-4a1 1 0 011-1h.01a1 1 0 011 1v4a2 2 0 002 2h2a2 2 0 002-2v-4.172a2 2 0 00-.42-1.186l-5.823-5.88A1 1 0 0010 2z" clip-rule="evenodd" /> <!-- Changed to Home/Building icon as generic admin or Shield -->
                  <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            </span>
            Login sebagai Admin
        </a>

        <!-- Guest Login Button -->
        <a href="{{ route('login.guest') }}" 
           class="group relative w-full flex justify-center py-3 px-4 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm transition-all duration-200 transform hover:-translate-y-0.5">
            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                <!-- User Icon -->
                <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
            </span>
            Login sebagai Guest
        </a>
    </div>

    <!-- Footer -->
    <div class="mt-12 text-center text-xs text-gray-400">
        &copy; {{ date('Y') }} PT Sinergi Teknoglobal Perkasa. All rights reserved.
    </div>
</div>
@endsection
