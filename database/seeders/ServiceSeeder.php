<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::updateOrCreate(
            ['name' => 'Cuci+Gosok'],
            [
                'price' => 5000.00,
                'description' => 'Layanan cuci sekaligus setrika gosok bersih.',
                'duration_value' => 2,
                'duration_unit' => 'days',
            ]
        );

        Service::updateOrCreate(
            ['name' => 'Cuci'],
            [
                'price' => 4500.00,
                'description' => 'Layanan cuci basah sampai kering tanpa gosok.',
                'duration_value' => 1,
                'duration_unit' => 'days',
            ]
        );

        Service::updateOrCreate(
            ['name' => 'Gosok'],
            [
                'price' => 5000.00,
                'description' => 'Layanan setrika gosok rapi.',
                'duration_value' => 1,
                'duration_unit' => 'days',
            ]
        );

        Service::updateOrCreate(
            ['name' => 'Besar'],
            [
                'price' => 7000.00,
                'description' => 'Layanan cuci barang besar (selimut, bedcover, sprei, dll).',
                'duration_value' => 3,
                'duration_unit' => 'days',
            ]
        );
    }
}
