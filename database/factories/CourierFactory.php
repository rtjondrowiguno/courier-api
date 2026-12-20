<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Courier>
 */
class CourierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $vehicles = ['motor', 'mobil', 'van', 'truck'];

        return [
            'code' => 'KUR-' . fake()->unique()->numerify('####'),
            'name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'vehicle_type' => fake()->randomElement($vehicles),
            'license_plate' => strtoupper(fake()->bothify('L #### ??')),
            'level' => fake()->numberBetween(1, 5),
            'is_active' => true,
            'registered_at' => fake()->dateTimeBetween('-90 days', 'now'),
        ];
    }
}
