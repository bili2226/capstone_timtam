<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sparepart;

class SparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $spareparts = [
            [
                'part_number' => 'SPR-001',
                'name' => 'Bearing SKF 6205',
                'category' => 'Bearing',
                'stock' => 50,
                'unit' => 'pcs',
                'min_stock' => 10,
                'location' => 'Rak A-01',
                'price' => 50000,
                'supplier' => 'PT. Sarana Teknik',
            ],
            [
                'part_number' => 'SPR-002',
                'name' => 'V-Belt Type A',
                'category' => 'Transmisi',
                'stock' => 8, // Low Stock (< 15)
                'unit' => 'pcs',
                'min_stock' => 15,
                'location' => 'Rak B-05',
                'price' => 75000,
                'supplier' => 'CV. Maju Jaya',
            ],
            [
                'part_number' => 'SPR-003',
                'name' => 'Oil Seal 35x60x10',
                'category' => 'Seal',
                'stock' => 20,
                'unit' => 'pcs',
                'min_stock' => 5,
                'location' => 'Rak C-02',
                'price' => 25000,
                'supplier' => 'PT. Seal Indo',
            ],
            [
                'part_number' => 'SPR-004',
                'name' => 'Motor 3 Phase 1HP',
                'category' => 'Motor',
                'stock' => 2,
                'unit' => 'unit',
                'min_stock' => 1,
                'location' => 'Rak D-01',
                'price' => 2500000,
                'supplier' => 'PT. Electro Motor',
            ],
            [
                'part_number' => 'SPR-005',
                'name' => 'Coupling Flexible',
                'category' => 'Transmisi',
                'stock' => 2, // Low Stock (< 5)
                'unit' => 'set',
                'min_stock' => 5,
                'location' => 'Rak B-03',
                'price' => 350000,
                'supplier' => 'CV. Teknik Mandiri',
            ],
            [
                'part_number' => 'SPR-006',
                'name' => 'Gearbox Ratio 1:10',
                'category' => 'Transmisi',
                'stock' => 3,
                'unit' => 'unit',
                'min_stock' => 1,
                'location' => 'Rak B-02',
                'price' => 1200000,
                'supplier' => 'PT. Gear Utama',
            ],
             [
                'part_number' => 'SPR-007',
                'name' => 'Chain RS 50',
                'category' => 'Transmisi',
                'stock' => 10,
                'unit' => 'meter',
                'min_stock' => 5,
                'location' => 'Rak B-04',
                'price' => 150000,
                'supplier' => 'CV. Rantai Kuat',
            ],
            [
                'part_number' => 'SPR-008',
                'name' => 'Filter Oli Hydraulic',
                'category' => 'Filter',
                'stock' => 15,
                'unit' => 'pcs',
                'min_stock' => 5,
                'location' => 'Rak E-01',
                'price' => 85000,
                'supplier' => 'PT. Filter Solusi',
            ],
        ];

        foreach ($spareparts as $part) {
            Sparepart::create($part);
        }
    }
}
