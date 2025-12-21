@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 mb-8">
        <!-- Header & Controls -->
        <div class="p-6 border-b border-gray-100">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-xl font-bold text-[#0A1F44]">Data Sparepart</h1>
                    <p class="text-sm text-gray-500 mt-1">Daftar lengkap sparepart di gudang</p>
                </div>
                <!-- Add Button: Enabled for Admin -->
                @auth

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
                    <input type="text" id="searchInput" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-150 ease-in-out" placeholder="Cari berdasarkan kode, nama, supplier, atau lokasi...">
                </div>

                <!-- Filter -->
                <div class="w-full md:w-48 relative">
                     <button id="filterButton" class="w-full flex items-center justify-between px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none" onclick="toggleDropdown()">
                        <span class="flex items-center" id="currentFilterLabel">
                            <svg class="mr-2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            Semua Kategori
                        </span>
                        <svg class="h-4 w-4 text-gray-400 transition-transform duration-200" id="filterArrow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <!-- Dropdown Menu -->
                    <div id="filterDropdown" class="hidden absolute right-0 z-10 mt-1 w-full bg-white shadow-lg rounded-md border border-gray-200 py-1 origin-top-right ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <a href="javascript:void(0)" onclick="selectCategory('Semua Kategori')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Semua Kategori</a>
                        @foreach($categories as $cat)
                            <a href="javascript:void(0)" onclick="selectCategory('{{ $cat }}')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">{{ $cat }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div class="mt-4 text-xs text-gray-500">
                Menampilkan <span id="showingCount">{{ $spareparts->count() }}</span> dari <span id="totalCount">{{ $spareparts->count() }}</span> data
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" id="sparepartTable">
                <thead class="bg-[#5DC0DF] text-white">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Kode</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Nama Barang</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Kategori</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Stok</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Lokasi</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Harga</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($spareparts as $item)
                    <tr class="item-row" data-category="{{ $item->category }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->part_number }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->category }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm {{ $item->stock < $item->min_stock ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                            {{ $item->stock }} {{ $item->unit }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->location }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->stock < $item->min_stock)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 border border-red-200">
                                <svg class="w-3 h-3 mr-1 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Stok Rendah
                            </span>
                            @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Normal
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            @auth
                                @if(auth()->user()->role === 'admin')
                                <button onclick='openEditModal(@json($item))' class="text-indigo-600 hover:text-indigo-900 flex items-center justify-end w-full">
                                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit
                                </button>
                                @else
                                <button disabled class="text-gray-400 cursor-not-allowed flex items-center justify-end w-full">Edit</button>
                                @endif
                            @endauth
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">Belum ada data sparepart.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>



    <!-- Modal Edit Sparepart -->
    <div id="editSparepartModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg w-full max-w-2xl p-0 overflow-hidden">
            <div class="bg-[#0A1F44] px-6 py-4 flex justify-between items-center">
                <h3 class="text-lg font-bold text-white">Edit Sparepart</h3>
                <button onclick="document.getElementById('editSparepartModal').classList.add('hidden')" class="text-white hover:text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <form id="editSparepartForm" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 text-sm mb-2">Kode Barang <span class="text-red-500">*</span></label>
                            <input type="text" id="edit-part_number" name="part_number" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm mb-2">Kategori <span class="text-red-500">*</span></label>
                            <select id="edit-category-select" name="category" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" onchange="checkCustomOptionEdit(this, 'edit-category')">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                                <option value="NEW_OPTION">+ Tambah Kategori Baru</option>
                            </select>
                            <input type="text" id="edit-category-input" name="category" class="hidden w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none mt-2" placeholder="Masukkan kategori baru">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm mb-2">Satuan <span class="text-red-500">*</span></label>
                            <select id="edit-unit-select" name="unit" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" onchange="checkCustomOptionEdit(this, 'edit-unit')">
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
                            <input type="text" id="edit-unit-input" name="unit" class="hidden w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none mt-2" placeholder="Masukkan satuan baru">
                        </div>
                         <div>
                            <label class="block text-gray-700 text-sm mb-2">Lokasi Penyimpanan <span class="text-red-500">*</span></label>
                            <select id="edit-location-select" name="location" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" onchange="checkCustomOptionEdit(this, 'edit-location')">
                                @foreach($locations as $loc)
                                    <option value="{{ $loc }}">{{ $loc }}</option>
                                @endforeach
                                <option value="NEW_OPTION">+ Tambah Lokasi Baru</option>
                            </select>
                            <input type="text" id="edit-location-input" name="location" class="hidden w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none mt-2" placeholder="Masukkan lokasi baru">
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 text-sm mb-2">Nama Barang <span class="text-red-500">*</span></label>
                            <input type="text" id="edit-name" name="name" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm mb-2">Stok <span class="text-red-500">*</span></label>
                            <input type="number" id="edit-stock" name="stock" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" min="0" required>
                        </div>
                         <div>
                            <label class="block text-gray-700 text-sm mb-2">Minimum Stok <span class="text-red-500">*</span></label>
                            <input type="number" id="edit-min_stock" name="min_stock" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" min="0" required>
                        </div>
                         <div>
                            <label class="block text-gray-700 text-sm mb-2">Harga (Rp) <span class="text-red-500">*</span></label>
                            <input type="number" id="edit-price" name="price" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" min="0" required>
                        </div>
                    </div>
                </div>
                
                 <!-- Full Width Supplier -->
                <div class="mt-4">
                    <label class="block text-gray-700 text-sm mb-2">Supplier <span class="text-red-500">*</span></label>
                    <input type="text" id="edit-supplier" name="supplier" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500 focus:outline-none" required>
                </div>

                <div class="flex gap-4 mt-8">
                    <button type="button" onclick="document.getElementById('editSparepartModal').classList.add('hidden')" class="flex-1 bg-white border border-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-50 font-medium">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-[#2D5B9E] text-white py-2 rounded-lg hover:bg-blue-800 font-medium">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Logic for handling "Add New" option in dropdowns
        function checkCustomOption(selectElement, fieldName) {
            const inputElement = document.getElementById(fieldName + '-input');
            
            if (selectElement.value === 'NEW_OPTION') {
                // Show input, make required
                inputElement.classList.remove('hidden');
                inputElement.required = true;
                inputElement.focus();
                
                // Remove name attr from select so it doesn't submit
                selectElement.removeAttribute('name');
            } else {
                // Hide input, remove required
                inputElement.classList.add('hidden');
                inputElement.required = false;
                
                // Ensure select has the name attr
                selectElement.setAttribute('name', fieldName);
                
                // Clear input value just in case
                inputElement.value = '';
            }
        }
        
        // Ensure inputs that are hidden also update the name attribute correctly on submit
        // or cleaner: The server side just looks for 'category' in request.
        // If select has name='category', it sends. If input has name='category', it sends.
        // HTML forms send the last one if duplicates? No, we toggled name attribute above.
        // So only ONE element (select or input) will have name="category" at a time.
        // Initial state: Select has name, Input has name="category" (conflict?).
        // Let's fix initial state in HTML: Input should NOT have name initially if hidden, or we manage it carefully.
        // Better strategy: Input always has name. Select always has name NOT matching controller expectation, 
        // OR we use JS to sync value to a hidden input.
        
        // Let's go with the Toggle Name strategy.
        // Initial state: 
        // Select logic: <select onchange...> has NO name initially? No, standard post needs name.
        // Fix:
        // Case 1: Select is used. Select name="category", Input name="" (or hidden).
        // Case 2: New is used. Select name="", Input name="category".
        
        // Let's init the inputs without name attribute to avoid conflict?
        // Actually, PHP Request handles same-named inputs as array if ends in [], or last value if single.
        // If Select comes first and Input comes second:
        // If New selected: Select sends "NEW_OPTION", Input sends "MyNewCat". Request['category'] = "MyNewCat" (overwrites). Perfect.
        // If Existing selected: Select sends "Bearing", Input sends "" (empty). Request['category'] = "". Bad.
        
        // So Toggle Name is best.
        // Init: Select name="category", Input name="" (empty/no name).
        document.addEventListener('DOMContentLoaded', function() {
            // Init inputs to have no name so they don't submit empty strings overriding the select
            ['category', 'unit', 'location'].forEach(field => {
                document.getElementById(field + '-input').removeAttribute('name');
            });

            // Check for errors to re-open modal
            @if($errors->any() && !$errors->has('username') && !$errors->has('password'))
                document.getElementById('addSparepartModal').classList.remove('hidden');
            @endif
        });

        // Update logic in checkCustomOption:
        // If NEW: Select remove name, Input set name="fieldName"
        // If Existing: Select set name="fieldName", Input remove name
        
        // Overwriting function to match this plan:
        window.checkCustomOption = function(selectElement, fieldName) {
            const inputElement = document.getElementById(fieldName + '-input');
            
            if (selectElement.value === 'NEW_OPTION') {
                inputElement.classList.remove('hidden');
                inputElement.setAttribute('name', fieldName);
                inputElement.required = true;
                selectElement.removeAttribute('name');
                inputElement.focus();
            } else {
                inputElement.classList.add('hidden');
                inputElement.removeAttribute('name');
                inputElement.required = false;
                selectElement.setAttribute('name', fieldName);
            }
        };

        // Check custom option specifically for edit modal with ID prefixes
        window.checkCustomOptionEdit = function(selectElement, fieldIdPrefix) {
            const inputElement = document.getElementById(fieldIdPrefix + '-input');
            
            if (selectElement.value === 'NEW_OPTION') {
                inputElement.classList.remove('hidden');
                inputElement.setAttribute('name', selectElement.getAttribute('name')); // Ensure input has correct name
                inputElement.required = true;
                selectElement.removeAttribute('name');
                inputElement.focus();
            } else {
                inputElement.classList.add('hidden');
                inputElement.removeAttribute('name');
                inputElement.required = false;
                selectElement.setAttribute('name', selectElement.name || inputElement.getAttribute('name') || selectElement.getAttribute('data-original-name'));
            }
        };

        window.openEditModal = function(item) {
            // Set form action dynamically
            const form = document.getElementById('editSparepartForm');
            form.action = `/spareparts/${item.id}`;
            
            // Fill inputs
            document.getElementById('edit-part_number').value = item.part_number;
            document.getElementById('edit-name').value = item.name;
            document.getElementById('edit-stock').value = item.stock;
            document.getElementById('edit-min_stock').value = item.min_stock;
            document.getElementById('edit-price').value = item.price;
            document.getElementById('edit-supplier').value = item.supplier;
            
            // Handle Dropdowns (Unit, Category, Location)
            setDropdownValue('edit-category-select', 'edit-category-input', item.category);
            setDropdownValue('edit-unit-select', 'edit-unit-input', item.unit);
            setDropdownValue('edit-location-select', 'edit-location-input', item.location);

            document.getElementById('editSparepartModal').classList.remove('hidden');
        }

        // Helper to set dropdown or show input if value not in list
        function setDropdownValue(selectId, inputId, value) {
            const select = document.getElementById(selectId);
            const input = document.getElementById(inputId);
            
            // Store original name for restoration
            if (!select.getAttribute('data-original-name')) {
                select.setAttribute('data-original-name', select.getAttribute('name'));
            }

            // Check if value exists in options
            let exists = false;
            for (let i = 0; i < select.options.length; i++) {
                if (select.options[i].value === value) {
                    exists = true;
                    break;
                }
            }
            
            if (exists) {
                select.value = value;
                input.classList.add('hidden');
                input.removeAttribute('name');
                select.setAttribute('name', select.getAttribute('data-original-name'));
            } else {
                // If custom value (or not found), show input? 
                // Since this is EDIT, we should probably stick to what we know unless we want to force "Add New" for existing unique data.
                // Simpler approach: Allow selecting "New" to type it in if needed, but for now try to match.
                // If data is inconsistent with seed, we might default to first option or empty.
                // Let's assume seeded data matches options. If not, maybe select 'NEW_OPTION' and fill input?
                
                 // Logic: If not in list, IT IS a custom value (logically)
                select.value = 'NEW_OPTION';
                input.value = value;
                input.classList.remove('hidden');
                input.setAttribute('name', select.getAttribute('data-original-name'));
                select.removeAttribute('name');
            }
        }

        // --- Existing Search/Filter Logic ---
        function toggleDropdown() {
            const dropdown = document.getElementById('filterDropdown');
            const arrow = document.getElementById('filterArrow');
            dropdown.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
        }

        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('filterDropdown');
            const button = document.getElementById('filterButton');
            const arrow = document.getElementById('filterArrow');
            if (dropdown && button && !button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
                arrow.classList.remove('rotate-180');
            }
        });

        let currentCategory = 'Semua Kategori';

        window.selectCategory = function(category) {
            currentCategory = category;
            const label = document.getElementById('currentFilterLabel');
            label.innerHTML = `
                <svg class="mr-2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                ${category}
            `;
            toggleDropdown();
            filterTable();
        }

        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', filterTable);
        }

        function filterTable() {
            const filterValue = searchInput.value.toLowerCase();
            const rows = document.querySelectorAll('.item-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const category = row.getAttribute('data-category');
                const text = row.innerText.toLowerCase();
                const categoryMatch = currentCategory === 'Semua Kategori' || category === currentCategory;
                const searchMatch = text.includes(filterValue); 

                if (categoryMatch && searchMatch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            document.getElementById('showingCount').innerText = visibleCount;
        }
    </script>
@endsection
