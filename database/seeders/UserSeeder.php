<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@umkm.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create sales staff user
        User::create([
            'name' => 'Sales Staff',
            'email' => 'sales@umkm.com',
            'password' => Hash::make('password'),
            'role' => 'sales_staff',
            'email_verified_at' => now(),
        ]);

        // Create warehouse staff user
        User::create([
            'name' => 'Warehouse Staff',
            'email' => 'warehouse@umkm.com',
            'password' => Hash::make('password'),
            'role' => 'warehouse_staff',
            'email_verified_at' => now(),
        ]);
    }
}