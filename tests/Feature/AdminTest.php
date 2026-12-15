<?php

namespace Tests\Feature;

use App\Enums\StoreStatus;
use App\Livewire\Admin\Products as AdminProducts;
use App\Livewire\Admin\Sellers as AdminSellers;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Support\MarketplaceFixtures;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use MarketplaceFixtures, RefreshDatabase;

    public function test_an_admin_approves_a_pending_store(): void
    {
        $admin = $this->makeAdmin();
        [, $store] = $this->makeSeller('pending@example.test', StoreStatus::Pending);

        $this->actingAs($admin);

        Livewire::test(AdminSellers::class)->call('setStatus', $store->id, 'approved');

        $this->assertSame(StoreStatus::Approved, $store->fresh()->status);
        $this->assertNotNull($store->fresh()->approved_at);
    }

    public function test_approving_a_product_publishes_it_in_the_storefront(): void
    {
        $admin = $this->makeAdmin();
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['status' => 'pending', 'name_ar' => 'لابتوب أعمال']);

        $this->actingAs($admin);

        Livewire::test(AdminProducts::class)->call('approve', $product->id);

        $this->assertSame('approved', $product->fresh()->status->value);
        $this->get('/products/'.$product->slug)->assertOk();
    }

    public function test_rejecting_a_product_stores_the_reason(): void
    {
        $admin = $this->makeAdmin();
        $category = $this->makeCategory();
        [, $store] = $this->makeSeller('seller@example.test');
        $product = $this->makeProduct($store, $category, ['status' => 'pending']);

        $this->actingAs($admin);

        Livewire::test(AdminProducts::class)
            ->call('startReject', $product->id)
            ->set('reason', 'صور المنتج غير واضحة')
            ->call('reject')
            ->assertHasNoErrors();

        $this->assertSame('rejected', $product->fresh()->status->value);
        $this->assertSame('صور المنتج غير واضحة', $product->fresh()->rejection_reason);
    }

    public function test_a_non_admin_cannot_open_the_admin_area(): void
    {
        $buyer = $this->makeBuyer();

        $this->actingAs($buyer)->get('/admin')->assertForbidden();
    }

    public function test_the_admin_dashboard_loads_marketplace_numbers(): void
    {
        $admin = $this->makeAdmin();
        $this->makeSeller('seller@example.test');

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('إجمالي المبيعات المسلّمة');
    }
}
