<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\GatewaySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ADMIN
        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('123456'),
                'role' => 'ADMIN'
            ]
        );

        // MANAGER
        User::firstOrCreate(
            ['email' => 'manager@test.com'],
            [
                'name' => 'Manager User',
                'password' => Hash::make('123456'),
                'role' => 'MANAGER'
            ]
        );

        // FINANCE
        User::firstOrCreate(
            ['email' => 'finance@test.com'],
            [
                'name' => 'Finance User',
                'password' => Hash::make('123456'),
                'role' => 'FINANCE'
            ]
        );

        // USER comum
        User::firstOrCreate(
            ['email' => 'user@test.com'],
            [
                'name' => 'Common User',
                'password' => Hash::make('123456'),
                'role' => 'USER'
            ]
        );

        // Seeders do sistema de pagamento
        $this->call([
            GatewaySeeder::class,
            ProductSeeder::class
        ]);
    }
}
