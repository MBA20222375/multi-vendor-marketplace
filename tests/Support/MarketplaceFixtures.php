<?php

namespace Tests\Support;

use App\Enums\ProductStatus;
use App\Enums\StoreStatus;
use App\Enums\UserRole;
use App\Models\Address;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;

trait MarketplaceFixtures
{
    protected function makeSeller(string $email, StoreStatus $status = StoreStatus::Approved): array
    {
        $seller = User::factory()->create([
            'email' => $email,
            'role' => UserRole::Seller,
        ]);

        $store = Store::factory()->create([
            'user_id' => $seller->id,
            'name' => 'متجر '.$email,
            'status' => $status,
        ]);

        return [$seller, $store];
    }

    protected function makeBuyer(string $email = 'buyer@example.test'): User
    {
        $buyer = User::factory()->create([
            'email' => $email,
            'role' => UserRole::Buyer,
        ]);

        Address::factory()->create(['user_id' => $buyer->id]);

        return $buyer;
    }

    protected function makeAdmin(): User
    {
        return User::factory()->create([
            'email' => 'admin@example.test',
            'role' => UserRole::Admin,
        ]);
    }

    protected function makeCategory(): Category
    {
        return Category::factory()->create([
            'name_ar' => 'إلكترونيات',
            'name_en' => 'Electronics',
            'slug' => 'electronics',
        ]);
    }

    protected function makeProduct(Store $store, Category $category, array $attributes = []): Product
    {
        return Product::factory()->create(array_merge([
            'store_id' => $store->id,
            'category_id' => $category->id,
            'status' => ProductStatus::Approved,
            'price' => 100,
            'stock' => 10,
        ], $attributes));
    }
}
