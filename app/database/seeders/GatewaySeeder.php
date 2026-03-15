<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('gateways')->insert([
            [
                'name' => 'Gateway1',
                'is_active' => true,
                'priority' => 1
            ],
            [
                'name' => 'Gateway2',
                'is_active' => true,
                'priority' => 2
            ]
        ]);
    }
}
