<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Sistem Inventaris') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-screen flex items-center justify-center relative bg-cover bg-center bg-no-repeat font-sans" style="background-image: url('{{ asset('images/bg-city.png') }}');">
    <!-- Overlay for better text readability -->
    <div class="absolute inset-0 bg-[#0A1F44]/0 z-0"></div>
    
    <div class="w-full max-w-md bg-white rounded-lg shadow-md overflow-hidden z-10 relative">
        @yield('content')
    </div>
</body>
</html>
