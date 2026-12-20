<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class CourierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Courier::factory()->create([
            'code' => 'KUR-0001',
            'name' => 'Budiono Hadi Agung',
            'level' => 3,
            'vehicle_type' => 'motor',
            'registered_at' => now()->subDays(10),
        ]);

        Courier::factory()->count(20)->create();
    }
}
