<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Seeder;

class CourierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Courier::factory()->create([
            'code' => 'KUR-000001',
            'name' => 'Budiono Hadi Agung',
            'email' => 'budiono.agung@example.com',
            'phone' => '081234567890',
            'level' => 3,
            'vehicle_type' => 'motorcycle',
            'license_plate' => 'B 1234 ABC',
            'area' => 'Jakarta Selatan',
            'is_active' => true,
        ]);

        Courier::factory()->count(24)->create();
    }
}
