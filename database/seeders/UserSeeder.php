<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@laundry.com'],
            [
                'name' => 'Admin',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@laundry.com'],
            [
                'name' => 'Operator',
                'role' => 'operator',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pimpinan@laundry.com'],
            [
                'name' => 'Pimpinan',
                'role' => 'pimpinan',
                'password' => Hash::make('password'),
            ]
        );
    }
}
