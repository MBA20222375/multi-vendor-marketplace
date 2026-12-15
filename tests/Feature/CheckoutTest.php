<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\SellerOrderStatus;
use App\Livewire\Storefront\Checkout;
use App\Models\Order;
use App\Support\Checkout as CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\Support\MarketplaceFixtures;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use MarketplaceFixtures, RefreshDatabase;

    public function test_an_order_is_split_into_one_sub_order_per_seller(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [, $storeA] = $this->makeSeller('a@example.test');
        [, $storeB] = $this->makeSeller('b@example.test');

        $productA = $this->makeProduct($storeA, $category, ['price' => 100, 'stock' => 5]);
        $productB = $this->makeProduct($storeB, $category, ['price' => 250, 'stock' => 5]);

        $cart = $buyer->currentCart();
        $cart->items()->create(['product_id' => $productA->id, 'quantity' => 2]);
        $cart->items()->create(['product_id' => $productB->id, 'quantity' => 1]);

        $order = CheckoutService::place($buyer, $buyer->defaultAddress());

        $this->assertSame(2, $order->sellerOrders()->count());
        $this->assertSame(450.0, (float) $order->subtotal);
        $this->assertSame(50.0, (float) $order->shipping_total);
        $this->assertSame(500.0, (float) $order->grand_total);
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(0, $cart->items()->count());
        $this->assertSame(3, $productA->fresh()->stock);
        $this->assertSame(4, $productB->fresh()->stock);
        $this->assertDatabaseHas('seller_orders', ['store_id' => $storeA->id, 'status' => 'pending']);
        $this->assertDatabaseHas('seller_orders', ['store_id' => $storeB->id, 'status' => 'pending']);
    }

    public function test_the_checkout_page_places_an_order_for_the_signed_in_buyer(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['price' => 200, 'stock' => 4]);

        $buyer->currentCart()->items()->create(['product_id' => $product->id, 'quantity' => 1]);

        $this->actingAs($buyer);

        Livewire::test(Checkout::class)
            ->assertSet('addressId', $buyer->defaultAddress()->id)
            ->call('placeOrder')
            ->assertHasNoErrors();

        $this->assertSame(1, Order::count());
    }

    public function test_an_order_cannot_be_placed_when_the_stock_is_too_low(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['stock' => 1]);

        $buyer->currentCart()->items()->create(['product_id' => $product->id, 'quantity' => 3]);

        $this->expectException(ValidationException::class);

        CheckoutService::place($buyer, $buyer->defaultAddress());
    }

    public function test_an_empty_cart_cannot_be_checked_out(): void
    {
        $buyer = $this->makeBuyer();

        $this->expectException(ValidationException::class);

        CheckoutService::place($buyer, $buyer->defaultAddress());
    }

    public function test_the_order_status_follows_the_seller_sub_orders(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['stock' => 5]);

        $buyer->currentCart()->items()->create(['product_id' => $product->id, 'quantity' => 1]);

        $order = CheckoutService::place($buyer, $buyer->defaultAddress());
        $sellerOrder = $order->sellerOrders()->first();

        $sellerOrder->advanceTo(SellerOrderStatus::Accepted);
        $this->assertSame(OrderStatus::Processing, $order->fresh()->status);

        $sellerOrder->advanceTo(SellerOrderStatus::Shipped);
        $sellerOrder->advanceTo(SellerOrderStatus::Delivered);

        $this->assertSame(OrderStatus::Completed, $order->fresh()->status);
        $this->assertSame(1, $product->fresh()->sales_count);
    }
}
