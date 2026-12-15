<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'label' => 'المنزل',
            'recipient_name' => fake()->name(),
            'phone' => '010'.fake()->numerify('########'),
            'city' => fake()->randomElement(['القاهرة', 'الإسكندرية', 'الجيزة']),
            'area' => fake()->randomElement(['المعادي', 'سموحة', 'الدقي', 'مدينة نصر']),
            'street' => fake()->streetName(),
            'building' => (string) fake()->numberBetween(1, 90),
            'is_default' => true,
        ];
    }
}
