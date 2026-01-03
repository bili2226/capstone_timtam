@extends('layouts.app')

@section('content')
    <!-- Warning Banner -->
    <!-- Warning Banner -->
    @if($lowStockCount > 0)
    <div class="bg-red-50 border-l-4 border-red-500 rounded-md p-4 sm:p-6 mb-8 shadow-sm">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div class="ml-4 w-full">
                <h3 class="text-lg font-bold text-red-800">Peringatan Stok Rendah</h3>
                <p class="text-sm text-red-700 mt-1">{{ $lowStockCount }} item sparepart memiliki stok di bawah minimum</p>
                
                <div class="mt-4 space-y-2">
                    @foreach($lowStockItems as $item)
                    <div class="flex justify-between items-center bg-white p-3 rounded border border-red-100">
                        <div>
                            <span class="font-medium text-red-800">{{ $item->part_number }} - {{ $item->name }}</span>
                            <div class="text-xs text-red-600 mt-0.5">Lokasi: {{ $item->location }}</div>
                        </div>
                        <div class="text-right text-sm">
                            <div class="font-bold text-gray-700">Stok: {{ $item->stock }} {{ $item->unit }}</div>
                            <div class="text-red-500 font-medium">Min: {{ $item->min_stock }} {{ $item->unit }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-[#67C3DB] rounded-lg p-6 text-white shadow-md relative overflow-hidden group">
            <div class="relative z-10">
                <div class="mb-4">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div class="text-3xl font-bold">{{ $totalSpareparts }}</div>
                <div class="text-sm opacity-90 font-medium mt-1">Total Sparepart</div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-[#2D5B9E] rounded-lg p-6 text-white shadow-md relative overflow-hidden group">
            <div class="relative z-10">
                <div class="mb-4">
                     <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
                <div class="text-3xl font-bold">{{ $totalStock }}</div>
                <div class="text-sm opacity-90 font-medium mt-1">Total Stok</div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-[#5DC0DF] rounded-lg p-6 text-white shadow-md relative overflow-hidden group">
             <div class="relative z-10">
                <div class="mb-4">
                     <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                </div>
                <div class="text-3xl font-bold">0</div>
                <div class="text-sm opacity-90 font-medium mt-1">Transaksi Hari Ini</div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-[#FF3B3B] rounded-lg p-6 text-white shadow-md relative overflow-hidden group">
            <div class="relative z-10">
                <div class="mb-4">
                     <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="text-3xl font-bold">{{ $lowStockCount }}</div>
                <div class="text-sm opacity-90 font-medium mt-1">Stok Kritis</div>
            </div>
        </div>
    </div>

    <!-- Bottom Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Transactions -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm p-4 sm:p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-[#0A1F44] mb-1">Transaksi Terbaru</h3>
            <p class="text-sm text-gray-500 mb-6">5 transaksi terakhir</p>

            <div class="space-y-4">
                @forelse($recentTransactions as $transaction)
                <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors border-b border-gray-100 pb-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 rounded-full {{ $transaction->type == 'Masuk' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }} flex items-center justify-center flex-shrink-0">
                            @if($transaction->type == 'Masuk')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                </svg>
                            @else
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                </svg>
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $transaction->sparepart ? $transaction->sparepart->name : 'Item Terhapus' }}</p>
                            <p class="text-sm text-gray-500">{{ $transaction->notes ?? ($transaction->type . ' Stok') }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($transaction->date)->format('Y-m-d') }} • {{ $transaction->user ? $transaction->user->name : 'System' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="{{ $transaction->type == 'Masuk' ? 'text-green-600' : 'text-red-600' }} font-bold text-lg">
                            {{ $transaction->type == 'Masuk' ? '+' : '-' }}{{ $transaction->quantity }}
                        </div>
                        <div class="text-xs text-gray-400">{{ $transaction->sparepart ? $transaction->sparepart->part_number : 'N/A' }}</div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-500">
                    Belum ada transaksi terbaru.
                </div>
                @endforelse

                <!-- View More Button -->
                <!-- Ideally a link or button here if needed, but not in the screenshot -->
            </div>
        </div>

        <!-- System Info -->
        <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border border-gray-100 h-fit">
            <h3 class="text-lg font-bold text-[#0A1F44] mb-6">Informasi Sistem</h3>
            
            <div class="space-y-4">
                <div class="flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500 text-sm">User Aktif:</span>
                    <span class="font-medium text-[#2D5B9E]">{{ Auth::check() ? Auth::user()->name : 'Guest' }}</span>
                </div>
                 <div class="flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500 text-sm">Role:</span>
                    <span class="font-medium text-[#2D5B9E] uppercase">{{ (Auth::user()->role === 'admin' || Auth::user()->username === 'admin') ? 'Administrator' : (Auth::user()->job_title ?? 'Guest') }}</span>
                </div>
                 <div class="flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500 text-sm">Total Supplier:</span>
                    <span class="font-medium text-[#2D5B9E]">6</span>
                </div>
                 <div class="flex justify-between items-center py-2">
                    <span class="text-gray-500 text-sm">Lokasi Penyimpanan:</span>
                    <span class="font-medium text-[#2D5B9E]">8 Rak</span>
                </div>
            </div>
        </div>
    </div>
@endsection
