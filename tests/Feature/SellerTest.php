<?php

namespace Tests\Feature;

use App\Enums\SellerOrderStatus;
use App\Enums\StoreStatus;
use App\Livewire\Seller\Products as SellerProducts;
use App\Livewire\Seller\StoreSettings;
use App\Models\Order;
use App\Models\Product;
use App\Support\Checkout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Support\MarketplaceFixtures;
use Tests\TestCase;

class SellerTest extends TestCase
{
    use MarketplaceFixtures, RefreshDatabase;

    public function test_a_seller_without_a_store_is_redirected_to_onboarding(): void
    {
        $seller = \App\Models\User::factory()->create(['role' => \App\Enums\UserRole::Seller]);

        $this->actingAs($seller)->get('/seller')->assertRedirect(route('seller.store'));
    }

    public function test_creating_a_store_puts_it_in_the_pending_queue(): void
    {
        $seller = \App\Models\User::factory()->create(['role' => \App\Enums\UserRole::Seller]);

        $this->actingAs($seller);

        Livewire::test(StoreSettings::class)
            ->set('name', 'متجر النور')
            ->set('description', 'كل الإلكترونيات')
            ->set('city', 'القاهرة')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('stores', ['user_id' => $seller->id, 'status' => 'pending']);
    }

    public function test_a_new_product_starts_pending_and_is_not_visible_in_the_storefront(): void
    {
        [$seller, $store] = $this->makeSeller('seller@example.test');
        $category = $this->makeCategory();

        $this->actingAs($seller);

        Livewire::test(SellerProducts::class)
            ->call('create')
            ->set('form.name_ar', 'ماكينة قهوة')
            ->set('form.name_en', 'Coffee Machine')
            ->set('form.category_id', (string) $category->id)
            ->set('form.price', '1500')
            ->set('form.stock', 3)
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::where('store_id', $store->id)->firstOrFail();

        $this->assertSame('pending', $product->status->value);
        $this->get('/products/'.$product->slug)->assertNotFound();
    }

    public function test_a_seller_moves_their_order_through_the_statuses(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [$seller, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['stock' => 5]);

        $buyer->currentCart()->items()->create(['product_id' => $product->id, 'quantity' => 1]);
        $order = Checkout::place($buyer, $buyer->defaultAddress());
        $sellerOrder = $order->sellerOrders()->firstOrFail();

        $this->actingAs($seller);

        Livewire::test(\App\Livewire\Seller\Orders::class)
            ->call('advance', $sellerOrder->id, 'accepted')
            ->assertHasNoErrors();

        $this->assertSame(SellerOrderStatus::Accepted, $sellerOrder->fresh()->status);
        $this->assertSame('processing', Order::first()->status->value);
    }

    public function test_a_seller_cannot_update_another_stores_order(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [, $storeA] = $this->makeSeller('a@example.test');
        [$sellerB] = $this->makeSeller('b@example.test');
        $product = $this->makeProduct($storeA, $category, ['stock' => 5]);

        $buyer->currentCart()->items()->create(['product_id' => $product->id, 'quantity' => 1]);
        $order = Checkout::place($buyer, $buyer->defaultAddress());
        $sellerOrder = $order->sellerOrders()->firstOrFail();

        $this->actingAs($sellerB);

        Livewire::test(\App\Livewire\Seller\Orders::class)
            ->call('advance', $sellerOrder->id, 'accepted')
            ->assertStatus(404);
    }

    public function test_a_seller_cannot_open_the_admin_area(): void
    {
        [$seller] = $this->makeSeller('seller@example.test', StoreStatus::Approved);

        $this->actingAs($seller)->get('/admin')->assertForbidden();
    }
}
