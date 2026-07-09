<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Bahan Baku & Detergen',
            'Listrik, Air & Internet',
            'Gaji & Upah Karyawan',
            'Perawatan & Servis Mesin',
            'Sewa Tempat / Ruko',
            'Pemasaran & Promosi',
            'Bensin & Transportasi',
            'ATK & Kemasan',
            'Operasional Lainnya'
        ];

        foreach ($categories as $cat) {
            \App\Models\ExpenseCategory::firstOrCreate(['name' => $cat]);
        }
    }
}
