<?php

namespace Database\Factories;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = 'منتج '.fake()->unique()->words(2, true);
        $price = fake()->randomFloat(2, 50, 4000);

        return [
            'store_id' => Store::factory(),
            'category_id' => Category::factory(),
            'name_ar' => $name,
            'name_en' => 'Product '.fake()->unique()->numberBetween(1000, 9999),
            'slug' => Product::makeSlug($name),
            'description' => fake()->paragraph(),
            'sku' => strtoupper(fake()->bothify('SKU-####')),
            'price' => $price,
            'compare_price' => null,
            'stock' => fake()->numberBetween(0, 60),
            'status' => ProductStatus::Approved,
            'is_featured' => false,
            'sales_count' => 0,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => ProductStatus::Pending]);
    }
}
