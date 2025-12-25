@extends('layouts.app')

@section('content')
    <!-- Report Container -->
    <div id="reportContent" class="bg-white rounded-lg shadow-sm border border-gray-100 mb-8 p-4 sm:p-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-[#0A1F44]">Laporan Inventaris</h1>
                <p class="text-sm text-gray-500 mt-1">Ringkasan lengkap data inventaris sparepart</p>
            </div>
            <!-- Export Button -->
            <button onclick="submitExport()" class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-bold rounded-md shadow-sm transition-colors">
                 <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Export Laporan
            </button>
        </div>

        <!-- Inventory Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Item Sparepart -->
            <div class="bg-blue-600 rounded-lg p-6 shadow-md relative overflow-hidden h-32 flex flex-col justify-center text-white">
                 <div class="relative z-10">
                    <div class="text-sm text-blue-100 font-medium mb-1">Total Item Sparepart</div>
                    <div class="text-3xl font-bold">{{ $totalSpareparts }}</div>
                </div>
            </div>

            <!-- Total Stok -->
            <div class="bg-emerald-500 rounded-lg p-6 shadow-md relative overflow-hidden h-32 flex flex-col justify-center text-white">
                 <div class="relative z-10">
                    <div class="text-sm text-emerald-100 font-medium mb-1">Total Stok</div>
                    <div class="text-3xl font-bold">{{ $totalStock }}</div>
                </div>
            </div>

            <!-- Nilai Inventaris -->
            <div class="bg-violet-600 rounded-lg p-6 shadow-md relative overflow-hidden h-32 flex flex-col justify-center text-white">
                 <div class="relative z-10">
                    <div class="text-sm text-violet-100 font-medium mb-1">Nilai Inventaris</div>
                    <div class="text-3xl font-bold">Rp {{ number_format($totalValue, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <!-- Transaction Summary -->
        <h2 class="text-[#0A1F44] font-medium text-lg mb-4">Ringkasan Transaksi</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Masuk -->
            <div class="bg-green-50 rounded-lg p-6 border border-green-100">
                <div class="text-green-600 text-sm font-medium mb-2">Total Barang Masuk</div>
                <div class="text-2xl font-bold text-green-700">2</div>
            </div>

            <!-- Keluar -->
            <div class="bg-red-50 rounded-lg p-6 border border-red-100">
                <div class="text-red-600 text-sm font-medium mb-2">Total Barang Keluar</div>
                <div class="text-2xl font-bold text-red-700">3</div>
            </div>
        </div>

        <!-- Category Breakdown -->
        <h2 class="text-[#0A1F44] font-medium text-lg mb-4">Kategori Sparepart</h2>
        <div class="bg-white rounded-lg border border-gray-100 divide-y divide-gray-100">
            @forelse($categories as $category)
            <div class="flex justify-between items-center p-4">
                <div class="flex items-center text-gray-700">
                     <svg class="w-4 h-4 mr-3 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>{{ $category->category }}</span>
                </div>
                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded">{{ $category->count }} item</span>
            </div>
            @empty
            <div class="p-4 text-center text-gray-500">
                Belum ada data kategori.
            </div>
            @endforelse
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Category Chart -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-[#0A1F44] mb-4">Distribusi Kategori</h3>
            <div class="relative h-64">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Hidden Export Form -->
    <form id="exportForm" action="{{ route('reports.export.word') }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="chart_image" id="chartInput">
    </form>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Register the plugin
            Chart.register(ChartDataLabels);

            // Data from Controller
            const categories = @json($categories);
            const labels = categories.map(c => c.category);
            const data = categories.map(c => c.count);
            
            // Calculate total for percentage
            const total = data.reduce((a, b) => a + b, 0);

            // Render Chart
            const ctx = document.getElementById('categoryChart').getContext('2d');
            window.myCategoryChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: [
                            '#4F46E5', '#10B981', '#F59E0B', '#EF4444', 
                            '#8B5CF6', '#EC4899', '#6366F1', '#14B8A6'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right'
                        },
                        datalabels: {
                            color: '#fff',
                            font: {
                                weight: 'bold',
                                size: 12
                            },
                            formatter: (value, ctx) => {
                                let percentage = (value * 100 / total).toFixed(1) + "%";
                                return percentage;
                            }
                        }
                    },
                    animation: {
                        onComplete: function() {
                           // Animation complete
                        }
                    }
                }
            });
        });

        function submitExport() {
            const chart = window.myCategoryChart;
            const form = document.getElementById('exportForm');
            const input = document.getElementById('chartInput');
            
            // Get Base64 Image
            const image = chart.toBase64Image();
            input.value = image;
            
            form.submit();
        }
    </script>
@endsection
