@extends('layouts.app')

@section('content')
    <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#0A1F44]">Detail Sparepart</h1>
            <p class="text-sm text-gray-500 mt-1">Informasi lengkap dan riwayat transaksi</p>
        </div>
        <a href="{{ route('spareparts.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
            <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Detail Info -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-6">
                <h2 class="text-lg font-bold text-[#0A1F44] mb-4 border-b pb-2">Informasi Barang</h2>
                
                <div class="space-y-4">
                    <div>
                        <div class="text-xs text-gray-400 uppercase font-semibold">Kode Barang</div>
                        <div class="text-lg font-bold text-gray-800">{{ $sparepart->part_number }}</div>
                    </div>
                    
                    <div>
                        <div class="text-xs text-gray-400 uppercase font-semibold">Nama Barang</div>
                        <div class="text-md text-gray-800 font-medium">{{ $sparepart->name }}</div>
                    </div>
                    
                    <div>
                        <div class="text-xs text-gray-400 uppercase font-semibold">Kategori</div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-1">
                            {{ $sparepart->category }}
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-400 uppercase font-semibold">Stok Saat Ini</div>
                            <div class="text-xl font-bold {{ $sparepart->stock < $sparepart->min_stock ? 'text-red-600' : 'text-green-600' }}">
                                {{ $sparepart->stock }} <span class="text-sm text-gray-500 font-normal">{{ $sparepart->unit }}</span>
                            </div>
                        </div>
                        <div>
                             <div class="text-xs text-gray-400 uppercase font-semibold">Min. Stok</div>
                             <div class="text-xl font-bold text-gray-800">{{ $sparepart->min_stock }}</div>
                        </div>
                    </div>

                    <div>
                        <div class="text-xs text-gray-400 uppercase font-semibold">Harga Satuan</div>
                        <div class="text-md text-gray-800 font-bold">Rp {{ number_format($sparepart->price, 0, ',', '.') }}</div>
                    </div>

                     <div>
                        <div class="text-xs text-gray-400 uppercase font-semibold">Lokasi</div>
                        <div class="text-md text-gray-800 flex items-center">
                            <svg class="h-4 w-4 mr-1 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $sparepart->location }}
                        </div>
                    </div>

                     <div>
                        <div class="text-xs text-gray-400 uppercase font-semibold">Supplier</div>
                        <div class="text-md text-gray-800">{{ $sparepart->supplier }}</div>
                    </div>

                     <div>
                        <div class="text-xs text-gray-400 uppercase font-semibold">Terakhir Update</div>
                        <div class="text-sm text-gray-600">{{ $sparepart->updated_at->format('d M Y H:i') }}</div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Stats Transaction -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-6">
                <h2 class="text-lg font-bold text-[#0A1F44] mb-4 border-b pb-2">Statistik Transaksi</h2>
                <div class="grid grid-cols-2 gap-4 text-center">
                    <div class="p-3 bg-green-50 rounded-lg border border-green-100">
                        <div class="text-green-600 text-xs font-bold uppercase mb-1">Total Masuk</div>
                        <div class="text-2xl font-bold text-green-700">
                            {{ $transactions->where('type', 'Masuk')->sum('quantity') }}
                        </div>
                    </div>
                    <div class="p-3 bg-red-50 rounded-lg border border-red-100">
                        <div class="text-red-600 text-xs font-bold uppercase mb-1">Total Keluar</div>
                        <div class="text-2xl font-bold text-red-700">
                             {{ $transactions->where('type', 'Keluar')->sum('quantity') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Transaction History -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                <div class="p-4 sm:p-6 border-b border-gray-100 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-[#0A1F44]">Riwayat Transaksi</h2>
                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-0.5 rounded-full">{{ $transactions->count() }} transaksi</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tipe</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jumlah</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Keterangan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Oleh</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($transactions as $transaction)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($transaction->type === 'Masuk')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Masuk
                                    </span>
                                    @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Keluar
                                    </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $transaction->type === 'Masuk' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $transaction->type === 'Masuk' ? '+' : '-' }}{{ $transaction->quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-normal text-sm text-gray-600 max-w-xs">
                                    {{ $transaction->notes ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $transaction->user->username ?? 'Unknown' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <p class="mt-2 text-sm font-medium">Belum ada riwayat transaksi</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
