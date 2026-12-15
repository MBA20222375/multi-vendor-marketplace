<?php

namespace Tests\Feature;

use App\Livewire\Storefront\AddToCart;
use App\Livewire\Storefront\CartPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Support\MarketplaceFixtures;
use Tests\TestCase;

class CartTest extends TestCase
{
    use MarketplaceFixtures, RefreshDatabase;

    public function test_a_buyer_can_add_a_product_to_the_cart(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['stock' => 5]);

        $this->actingAs($buyer);

        Livewire::test(AddToCart::class, ['product' => $product])
            ->set('quantity', 2)
            ->call('add')
            ->assertSet('message', 'تمت الإضافة إلى السلة.');

        $this->assertDatabaseHas('cart_items', ['product_id' => $product->id, 'quantity' => 2]);
    }

    public function test_adding_the_same_product_twice_increases_the_quantity(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['stock' => 10]);

        $this->actingAs($buyer);

        Livewire::test(AddToCart::class, ['product' => $product])->set('quantity', 1)->call('add');
        Livewire::test(AddToCart::class, ['product' => $product])->set('quantity', 2)->call('add');

        $this->assertSame(3, (int) $buyer->currentCart()->items()->first()->quantity);
    }

    public function test_the_cart_page_lists_items_and_removes_them(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['name_ar' => 'باور بانك']);

        $this->actingAs($buyer);

        $item = $buyer->currentCart()->items()->create(['product_id' => $product->id, 'quantity' => 2]);

        Livewire::test(CartPage::class)
            ->assertSee('باور بانك')
            ->call('updateQuantity', $item->id, 3)
            ->assertSee('باور بانك');

        $this->assertSame(3, (int) $item->fresh()->quantity);

        Livewire::test(CartPage::class)->call('remove', $item->id);

        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }

    public function test_an_out_of_stock_product_cannot_be_added(): void
    {
        $buyer = $this->makeBuyer();
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['stock' => 0]);

        $this->actingAs($buyer);

        Livewire::test(AddToCart::class, ['product' => $product])
            ->call('add')
            ->assertSet('message', 'هذا المنتج غير متوفر حاليًا.');

        $this->assertDatabaseCount('cart_items', 0);
    }
}
