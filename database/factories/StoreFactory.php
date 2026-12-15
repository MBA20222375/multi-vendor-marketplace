<?php

namespace Database\Factories;

use App\Enums\StoreStatus;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Store>
 */
class StoreFactory extends Factory
{
    public function definition(): array
    {
        $name = 'متجر '.fake()->unique()->company();

        return [
            'user_id' => User::factory()->seller(),
            'name' => $name,
            'slug' => Store::makeSlug($name),
            'description' => fake()->sentence(12),
            'city' => fake()->randomElement(['القاهرة', 'الإسكندرية', 'الجيزة', 'المنصورة']),
            'status' => StoreStatus::Approved,
            'commission_rate' => 10,
            'approved_at' => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => StoreStatus::Pending, 'approved_at' => null]);
    }
}
