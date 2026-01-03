@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 mb-8">
        <!-- Header & Controls -->
        <div class="p-4 sm:p-6 border-b border-gray-100">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-xl font-bold text-[#0A1F44]">Riwayat Transaksi</h1>
                    <p class="text-sm text-gray-500 mt-1">Semua transaksi barang masuk dan keluar</p>
                </div>
                <!-- Check Auth & Role -->
                @auth
                    @if(auth()->user()->role === 'admin' || auth()->user()->username === 'admin')
                    <button onclick="document.getElementById('addTransactionModal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition-colors shadow-sm">
                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Tambah Transaksi
                    </button>
                    @endif
                @endauth
            </div>

            <div class="flex flex-col md:flex-row gap-4">
                <!-- Search -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" id="searchInput" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-150 ease-in-out" placeholder="Cari berdasarkan kode, nama, keterangan...">
                </div>

                <!-- Filter -->
                <div class="w-full md:w-48 relative">
                     <button id="filterButton" class="w-full flex items-center justify-between px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none" onclick="toggleDropdown()">
                        <span class="flex items-center" id="currentFilterLabel">
                            <svg class="mr-2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            Semua Tipe
                        </span>
                        <svg class="h-4 w-4 text-gray-400 transition-transform duration-200" id="filterArrow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <!-- Dropdown Menu -->
                    <div id="filterDropdown" class="hidden absolute right-0 z-10 mt-1 w-full bg-white shadow-lg rounded-md border border-gray-200 py-1 origin-top-right ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <a href="javascript:void(0)" onclick="selectCategory('Semua Tipe')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Semua Tipe</a>
                        <a href="javascript:void(0)" onclick="selectCategory('Masuk')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Barang Masuk</a>
                         <a href="javascript:void(0)" onclick="selectCategory('Keluar')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Barang Keluar</a>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 text-xs text-gray-500">
                Menampilkan <span id="showingCount">{{ $transactions->count() }}</span> dari <span id="totalCount">{{ $transactions->count() }}</span> transaksi
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" id="transactionTable">
                <thead class="bg-[#5DC0DF] text-white">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Kode Barang</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Nama Barang</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Tipe</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Jumlah</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Keterangan</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Operator</th>
                        @auth
                            @if(auth()->user()->role === 'admin' || auth()->user()->username === 'admin')
                            <th scope="col" class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider">Aksi</th>
                            @endif
                        @endauth
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($transactions as $transaction)
                    <tr class="item-row" data-type="{{ $transaction->type }}">
                        <td class="px-4 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($transaction->date)->format('Y-m-d') }}
                        </td>
                        <td class="px-4 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-600">{{ $transaction->sparepart->part_number ?? '-' }}</td>
                        <td class="px-4 py-4 sm:px-6 whitespace-nowrap text-sm font-medium text-gray-900">{{ $transaction->sparepart->name ?? '-' }}</td>
                        <td class="px-4 py-4 sm:px-6 whitespace-nowrap">
                            @if($transaction->type === 'Masuk')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                <svg class="w-3 h-3 mr-1 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                </svg>
                                Masuk
                            </span>
                            @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                <svg class="w-3 h-3 mr-1 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                </svg>
                                Keluar
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-4 sm:px-6 whitespace-nowrap text-sm font-bold {{ $transaction->type === 'Masuk' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $transaction->type === 'Masuk' ? '+' : '-' }}{{ $transaction->quantity }}
                        </td>
                        <td class="px-4 py-4 sm:px-6 whitespace-normal text-sm text-gray-600 max-w-xs">{{ $transaction->notes }}</td>
                        <td class="px-4 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-600">{{ $transaction->user->username ?? 'Unknown' }}</td>
                        @auth
                            @if(auth()->user()->role === 'admin' || auth()->user()->username === 'admin')
                            <td class="px-4 py-4 sm:px-6 whitespace-nowrap text-right text-sm font-medium">
                                <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini? Stok akan dikembalikan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </td>
                            @endif
                        @endauth
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Belum ada data transaksi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Transaction Modal -->
    <div id="addTransactionModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto py-10">
        <div class="bg-white rounded-xl w-full max-w-3xl m-auto shadow-2xl relative">
            <div class="bg-white px-4 py-4 sm:px-8 sm:py-6 border-b border-gray-100 rounded-t-xl flex justify-between items-center sticky top-0 z-20">
                <h3 class="text-xl font-bold text-gray-800">Tambah Transaksi</h3>
                <button onclick="document.getElementById('addTransactionModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <form action="{{ route('transactions.store') }}" method="POST" class="p-4 sm:p-8">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Top Row: Part Number & Type -->
                     <div class="col-span-1 relative">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Kode Barang <span class="text-red-500">*</span></label>
                        
                        <!-- Custom Searchable Input -->
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="text" id="part-search-input" class="w-full pl-10 border border-gray-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition-shadow" placeholder="Cari Kode atau Nama Barang..." autocomplete="off" onkeyup="filterParts()" onfocus="showPartList()">
                            <input type="hidden" id="item-part_number" name="part_number" onchange="checkPartNumber()">
                        </div>

                        <!-- Dropdown List -->
                        <div id="part-results-dropdown" class="absolute z-30 w-full bg-white shadow-xl max-h-60 overflow-y-auto rounded-lg mt-1 border border-gray-100 hidden">
                            <!-- Items will be injected here by JS -->
                            @foreach($spareparts as $part)
                                <div class="part-option px-4 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-50 last:border-0 transition-colors" onclick="selectPart('{{ $part->part_number }}', '{{ $part->name }}')">
                                    <div class="font-bold text-gray-800">{{ $part->part_number }}</div>
                                    <div class="text-xs text-gray-500">{{ $part->name }} - Stok: {{ $part->stock }}</div>
                                </div>
                            @endforeach
                            <!-- Option for New Item -->
                            <div id="option-new-part" class="px-4 py-3 hover:bg-blue-50 cursor-pointer border-t border-gray-100 hidden" onclick="selectNewPart()">
                                <div class="font-bold text-blue-600 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    Tambah Kode Barang Baru: <span id="search-term-display" class="ml-1"></span>
                                </div>
                            </div>
                        </div>

                        @error('part_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="col-span-1">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Jenis Transaksi <span class="text-red-500">*</span></label>
                        <select id="item-type" name="type" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition-shadow" required>
                            <option value="Masuk">Barang Masuk</option>
                            <option value="Keluar">Barang Keluar</option>
                        </select>
                        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Info Box for Existing Item -->
                <div id="existing-item-info" class="hidden mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm font-bold text-blue-800">Barang Terdaftar</p>
                        <p class="text-xs text-blue-600 mt-1">Stok akan otomatis diupdate sesuai jenis transaksi.</p>
                    </div>
                </div>

                <!-- New Item Form Fields (Hidden by default until needed) -->
                <div id="new-item-fields" class="mt-4 border-t pt-4 border-gray-100">
                     <h4 class="text-md font-bold text-gray-800 mb-3 border-l-4 border-blue-600 pl-2">Detail Barang Baru</h4>
                     
                     <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-gray-700 text-sm mb-2">Nama Barang <span class="text-red-500">*</span></label>
                            <input type="text" id="item-name" name="name" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none bg-gray-50" required>
                        </div>
                         <div class="col-span-2 md:col-span-1">
                            <label class="block text-gray-700 text-sm mb-2">Kategori <span class="text-red-500">*</span></label>
                             <div id="transaction-category-wrapper">
                                <select id="item-category-select" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none bg-gray-50" onchange="checkCustomOptionTransaction(this, 'item-category')">
                                    <option value="" disabled selected>Pilih Kategori</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                                    <option value="NEW_OPTION">+ Tambah Kategori Baru</option>
                                </select>
                            </div>
                            <input type="text" id="item-category" name="category" class="hidden w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none mt-2" placeholder="Masukkan kategori baru">
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-gray-700 text-sm mb-2">Satuan <span class="text-red-500">*</span></label>
                             <div id="transaction-unit-wrapper">
                                <select id="item-unit-select" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none bg-gray-50" onchange="checkCustomOptionTransaction(this, 'item-unit')">
                                    <option value="" disabled selected>Pilih Satuan</option>
                                    @foreach($units as $u)
                                        <option value="{{ $u }}">{{ $u }}</option>
                                    @endforeach
                                     <option value="pcs">pcs</option>
                                     <option value="unit">unit</option>
                                     <option value="set">set</option>
                                     <option value="meter">meter</option>
                                     <option value="box">box</option>
                                    <option value="NEW_OPTION">+ Tambah Satuan Baru</option>
                                </select>
                            </div>
                            <input type="text" id="item-unit" name="unit" class="hidden w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none mt-2" placeholder="Masukkan satuan baru">
                        </div>
                         <div class="col-span-2 md:col-span-1">
                            <label class="block text-gray-700 text-sm mb-2">Lokasi <span class="text-red-500">*</span></label>
                             <div id="transaction-location-wrapper">
                                <select id="item-location-select" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none bg-gray-50" onchange="checkCustomOptionTransaction(this, 'item-location')">
                                    <option value="" disabled selected>Pilih Lokasi</option>
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc }}">{{ $loc }}</option>
                                    @endforeach
                                    <option value="NEW_OPTION">+ Tambah Lokasi Baru</option>
                                </select>
                            </div>
                            <input type="text" id="item-location" name="location" class="hidden w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none mt-2" placeholder="Masukkan lokasi baru">
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-gray-700 text-sm mb-2">Min. Stok <span class="text-red-500">*</span></label>
                             <input type="number" id="item-min_stock" name="min_stock" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none bg-gray-50" min="0" required>
                        </div>
                         <div class="col-span-2 md:col-span-1">
                            <label class="block text-gray-700 text-sm mb-2">Harga <span class="text-red-500">*</span></label>
                             <input type="number" id="item-price" name="price" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none bg-gray-50" min="0" required>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-gray-700 text-sm mb-2">Supplier <span class="text-red-500">*</span></label>
                             <input type="text" id="item-supplier" name="supplier" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none bg-gray-50" required>
                        </div>
                     </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4 pt-4 border-t border-gray-100">
                    <div>
                        <label class="block text-gray-700 text-sm mb-2">Jumlah <span class="text-red-500">*</span></label>
                        <input type="number" name="quantity" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" min="1" required>
                        @error('quantity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm mb-2">Tanggal <span class="text-red-500">*</span></label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" required>
                        @error('date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-gray-700 text-sm mb-2">Keterangan</label>
                    <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" placeholder="Contoh: Pembelian invoice #123"></textarea>
                </div>

                <div class="flex gap-4 mt-8">
                    <button type="button" onclick="document.getElementById('addTransactionModal').classList.add('hidden')" class="flex-1 bg-white border border-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-50 font-medium">Kembali</button>
                    <button type="submit" class="flex-1 bg-[#2D5B9E] text-white py-2 rounded-lg hover:bg-blue-800 font-medium">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Error Modal for transaction feedback if any -->
    @if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Re-open modal if validation fails
             document.getElementById('addTransactionModal').classList.remove('hidden');
        });
    </script>
    @endif
    
    <script>
        // Store existing parts data from server
        const existingParts = @json($spareparts);

        // --- Custom Dropdown Logic ---
        const partSearchInput = document.getElementById('part-search-input');
        const dropdown = document.getElementById('part-results-dropdown');
        const hiddenInput = document.getElementById('item-part_number');
        const newPartOption = document.getElementById('option-new-part');
        const searchTermDisplay = document.getElementById('search-term-display');

        function showPartList() {
            dropdown.classList.remove('hidden');
            filterParts();
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!partSearchInput.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        function filterParts() {
            const filter = partSearchInput.value.toLowerCase();
            const options = document.querySelectorAll('.part-option');
            let hasVisible = false;

            options.forEach(option => {
                const text = option.innerText.toLowerCase();
                if (text.includes(filter)) {
                    option.classList.remove('hidden');
                    hasVisible = true;
                } else {
                    option.classList.add('hidden');
                }
            });

            // Show "Create New" option if text is entered
            if (filter.length > 0) {
                newPartOption.classList.remove('hidden');
                searchTermDisplay.innerText = '"' + partSearchInput.value + '"';
            } else {
                newPartOption.classList.add('hidden');
            }
        }

        function selectPart(code, name) {
            partSearchInput.value = code + ' - ' + name;
            hiddenInput.value = code;
            dropdown.classList.add('hidden');
            checkPartNumber(); // Trigger logic
        }

        function selectNewPart() {
            const code = partSearchInput.value; // Use the typed value as code
            hiddenInput.value = code;
            dropdown.classList.add('hidden');
            checkPartNumber();
        }
        
        // Ensure manual typing also updates hidden input (fallback)
        partSearchInput.addEventListener('input', function() {
             hiddenInput.value = this.value;
        });


        // --- Existing Logic (Updated) ---
        function checkPartNumber() {
            const partNumber = hiddenInput.value;
            
            // Find part
            const part = existingParts.find(p => p.part_number === partNumber);
            
            const textFields = ['name', 'min_stock', 'price', 'supplier'];
            const dropdownFields = ['category', 'unit', 'location'];
            const infoBox = document.getElementById('existing-item-info');
            const newItemFields = document.getElementById('new-item-fields');
            
            if (part) {
                // FOUND: Auto-fill and READONLY
                infoBox.classList.remove('hidden');
                newItemFields.classList.remove('hidden'); // Show fields to see details
                
                // Fill & Lock Text Fields
                textFields.forEach(field => {
                    const el = document.getElementById('item-' + field);
                    el.value = part[field];
                    el.readOnly = true;
                    el.classList.add('bg-gray-100', 'text-gray-500');
                    el.classList.remove('bg-white');
                });

                // For dropdown fields, hide the select wrapper and show the input (readonly)
                dropdownFields.forEach(field => {
                   const wrapper = document.getElementById('transaction-' + field + '-wrapper');
                   const input = document.getElementById('item-' + field);
                   const select = document.getElementById('item-' + field + '-select');
                   
                   wrapper.classList.add('hidden'); // Hide dropdown
                   input.classList.remove('hidden'); // Show input
                   input.value = part[field];
                   input.readOnly = true;
                   input.classList.add('bg-gray-100', 'text-gray-500');
                   input.classList.remove('bg-white');
                   
                   select.removeAttribute('name');
                   input.setAttribute('name', field);
                });

            } else {
                // NEW: Clear and EDITABLE
                infoBox.classList.add('hidden');
                newItemFields.classList.remove('hidden'); // Always show form for new
                
                // Clear & Unlock Text Fields
                textFields.forEach(field => {
                    const el = document.getElementById('item-' + field);
                    el.value = '';
                    el.readOnly = false;
                    el.classList.remove('bg-gray-100', 'text-gray-500');
                    el.classList.add('bg-white');
                });

                // Reset Dropdowns
                dropdownFields.forEach(field => {
                   const wrapper = document.getElementById('transaction-' + field + '-wrapper');
                   const input = document.getElementById('item-' + field);
                   const select = document.getElementById('item-' + field + '-select');
                   
                   wrapper.classList.remove('hidden'); // Show dropdown
                   input.classList.add('hidden'); // Hide input
                   input.value = '';
                   select.value = "";
                   
                   select.setAttribute('name', field);
                   input.removeAttribute('name');
                });
            }
        }

        function checkCustomOptionTransaction(select, inputIdPrefix) {
            const input = document.getElementById(inputIdPrefix);
            
            if (select.value === 'NEW_OPTION') {
                select.classList.add('hidden'); // hide select
                select.removeAttribute('name'); // remove name from select
                
                input.classList.remove('hidden'); // show input
                input.setAttribute('name', select.id.replace('item-', '').replace('-select', '')); // set name to input
                input.focus();
            } else {
                select.setAttribute('name', select.id.replace('item-', '').replace('-select', ''));
                input.removeAttribute('name');
                input.classList.add('hidden');
            }
        }
    </script>

    <div class="flex justify-end mb-8">
        <button onclick="downloadCSV()" class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-medium rounded-md shadow-sm transition-colors">
            <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Unduh CSV
        </button>
    </div>

    <script>
        // Dropdown Logic
        function toggleDropdown() {
            const dropdown = document.getElementById('filterDropdown');
            const arrow = document.getElementById('filterArrow');
            dropdown.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
        }

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('filterDropdown');
            const button = document.getElementById('filterButton');
            const arrow = document.getElementById('filterArrow');
            if (!button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
                arrow.classList.remove('rotate-180');
            }
        });

        let currentType = 'Semua Tipe';

        function selectCategory(type) {
            currentType = type;
            
            // Update Button Text
            const label = document.getElementById('currentFilterLabel');
            label.innerHTML = `
                <svg class="mr-2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                ${type === 'Semua Tipe' ? 'Semua Tipe' : (type === 'Masuk' ? 'Barang Masuk' : 'Barang Keluar')}
            `;
            
            // Close dropdown
            toggleDropdown();
            
            // Apply filter
            filterTable();
        }

        // Search and Filter Logic
        const tableSearchInput = document.getElementById('searchInput');
        
        tableSearchInput.addEventListener('input', function() {
            filterTable();
        });

        function filterTable() {
            const filterValue = tableSearchInput.value.toLowerCase();
            const rows = document.querySelectorAll('.item-row');
            let visibleCount = 0;

            rows.forEach(row => {
                // Get data
                const type = row.getAttribute('data-type');
                const text = row.innerText.toLowerCase();
                
                // Check if matches type
                const typeMatch = currentType === 'Semua Tipe' || type === currentType;
                
                // Check if matches search
                const searchMatch = text.includes(filterValue); 

                if (typeMatch && searchMatch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Update counter
            document.getElementById('showingCount').innerText = visibleCount;
        }

        function downloadCSV() {
            const table = document.getElementById('transactionTable');
            const rows = table.querySelectorAll('tr');
            const csv = [];

            // Get Headers
            const headerRow = rows[0];
            const headers = [];
            const headerCells = headerRow.querySelectorAll('th');
            
            for (let i = 0; i < headerCells.length; i++) {
                headers.push('"' + headerCells[i].innerText + '"');
            }
            csv.push(headers.join(','));

            // Get Data
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                // Check filter visibility if desired, but user wants downloaded data which usually means "all filtered" or "all".
                // Let's mimic "what you see is what you get" OR "all data". 
                // Given previous step, let's dump all data to be safe or only visible?
                // Standard behavior for "unduh" typically implies "all available dataset" or "current view".
                // I will dump ALL rows to consistent with previous implementation.
                
                const cells = row.querySelectorAll('td');
                const rowData = [];
                for (let j = 0; j < cells.length; j++) {
                    let text = cells[j].innerText.replace(/(\r\n|\n|\r)/gm, " ").trim();
                    rowData.push('"' + text + '"');
                }
                csv.push(rowData.join(','));
            }

            // Create download link
            const csvFile = new Blob([csv.join('\n')], {type: "text/csv"});
            const downloadLink = document.createElement("a");
            downloadLink.download = "laporan_transaksi.csv";
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = "none";
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }
    </script>
@endsection
