<?php

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Support\Checkout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MarketplaceFixtures;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use MarketplaceFixtures, RefreshDatabase;

    public function test_a_user_can_get_a_token(): void
    {
        $buyer = $this->makeBuyer('api@example.test');

        $this->postJson('/api/v1/auth/login', [
            'email' => $buyer->email,
            'password' => 'password',
        ])->assertOk()->assertJsonStructure(['token', 'token_type', 'user' => ['id', 'name', 'role']]);
    }

    public function test_the_products_endpoint_returns_only_visible_products(): void
    {
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $this->makeProduct($store, $category, ['name_ar' => 'منتج ظاهر']);
        $this->makeProduct($store, $category, ['name_ar' => 'منتج مخفي', 'status' => ProductStatus::Pending]);

        $response = $this->getJson('/api/v1/products');

        $response->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.name_ar', 'منتج ظاهر');
    }

    public function test_products_can_be_filtered_and_sorted_through_the_api(): void
    {
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $this->makeProduct($store, $category, ['name_ar' => 'رخيص', 'price' => 50]);
        $this->makeProduct($store, $category, ['name_ar' => 'غالي', 'price' => 500]);

        $this->getJson('/api/v1/products?sort=price_asc')
            ->assertOk()
            ->assertJsonPath('data.0.name_ar', 'رخيص');

        $this->getJson('/api/v1/products?min_price=100')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name_ar', 'غالي');
    }

    public function test_orders_require_a_token(): void
    {
        $this->getJson('/api/v1/orders')->assertUnauthorized();
    }

    public function test_a_buyer_can_list_their_orders_through_the_api(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['stock' => 3]);

        $buyer->currentCart()->items()->create(['product_id' => $product->id, 'quantity' => 1]);
        Checkout::place($buyer, $buyer->defaultAddress());

        $token = $buyer->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/orders')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure(['data' => [['number', 'status', 'grand_total', 'seller_orders']]]);
    }

    public function test_a_seller_can_list_and_advance_their_orders_through_the_api(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [$seller, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['stock' => 3]);

        $buyer->currentCart()->items()->create(['product_id' => $product->id, 'quantity' => 1]);
        $order = Checkout::place($buyer, $buyer->defaultAddress());
        $sellerOrder = $order->sellerOrders()->firstOrFail();

        $token = $seller->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/seller/orders')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->patchJson('/api/v1/seller/orders/'.$sellerOrder->id, ['status' => 'accepted'])
            ->assertOk()
            ->assertJsonPath('data.status', 'accepted');
    }
}
