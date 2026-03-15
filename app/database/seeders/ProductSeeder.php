<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Notebook',
                'amount' => 500000
            ],
            [
                'name' => 'Mouse',
                'amount' => 5000
            ],
            [
                'name' => 'Teclado',
                'amount' => 15000
            ]
        ]);
    }
}
