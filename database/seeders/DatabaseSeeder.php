<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Package;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        // Create Regular User
        User::create([
            'name' => 'Test User',
            'email' => 'user@test.com',
            'password' => Hash::make('password'),
        ]);

        // Create Sample Packages
        $packages = [
            [
                'name' => 'Karachi Beach Tour',
                'destination' => 'Karachi',
                'description' => 'Enjoy the beautiful beaches of Karachi with 3 days of fun activities.',
                'price' => 15000,
                'duration_days' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Islamabad Mountains',
                'destination' => 'Islamabad',
                'description' => 'Explore the stunning mountains and natural beauty of Islamabad.',
                'price' => 25000,
                'duration_days' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Lahore Historical Tour',
                'destination' => 'Lahore',
                'description' => 'Discover the rich history and culture of Lahore city.',
                'price' => 12000,
                'duration_days' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }
    }
}