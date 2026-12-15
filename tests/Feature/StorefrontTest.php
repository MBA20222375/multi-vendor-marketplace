<?php

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Enums\StoreStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MarketplaceFixtures;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use MarketplaceFixtures, RefreshDatabase;

    public function test_the_home_page_shows_only_visible_products(): void
    {
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');

        $visible = $this->makeProduct($store, $category, ['name_ar' => 'منتج ظاهر']);
        $this->makeProduct($store, $category, ['name_ar' => 'منتج مخفي', 'status' => ProductStatus::Pending]);

        $this->get('/')->assertOk()->assertSee($visible->name_ar)->assertDontSee('منتج مخفي');
    }

    public function test_products_can_be_filtered_by_category_and_search(): void
    {
        $electronics = $this->makeCategory();
        $fashion = \App\Models\Category::factory()->create(['name_ar' => 'أزياء', 'name_en' => 'Fashion', 'slug' => 'fashion']);
        [, $store] = $this->makeSeller('seller@example.test');

        $this->makeProduct($store, $electronics, ['name_ar' => 'سماعة لاسلكية']);
        $this->makeProduct($store, $fashion, ['name_ar' => 'قميص قطني']);

        $this->get('/products?category=electronics')->assertOk()->assertSee('سماعة لاسلكية')->assertDontSee('قميص قطني');
        $this->get('/products?q=قميص')->assertOk()->assertSee('قميص قطني')->assertDontSee('سماعة لاسلكية');
    }

    public function test_a_pending_product_page_is_not_found(): void
    {
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['status' => ProductStatus::Pending]);

        $this->get('/products/'.$product->slug)->assertNotFound();
    }

    public function test_a_store_from_an_unapproved_seller_is_hidden(): void
    {
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('pending@example.test', StoreStatus::Pending);
        $this->makeProduct($store, $category);

        $this->get('/stores/'.$store->slug)->assertNotFound();
        $this->get('/stores')->assertOk()->assertDontSee($store->name);
    }

    public function test_a_visible_product_page_loads_with_its_store(): void
    {
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['name_ar' => 'ساعة ذكية']);

        $this->get('/products/'.$product->slug)
            ->assertOk()
            ->assertSee('ساعة ذكية')
            ->assertSee($store->name);
    }
}
