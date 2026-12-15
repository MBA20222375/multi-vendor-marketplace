<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\SellerOrderStatus;
use App\Enums\UserRole;
use App\Models\Product;
use App\Models\SellerOrder;
use App\Models\User;
use App\Support\Checkout;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DemoOrderSeeder extends Seeder
{
    /**
     * Fill the marketplace with orders so the seller and admin dashboards have
     * real numbers on a fresh install. Orders are created through the same
     * checkout service the storefront uses.
     */
    public function run(): void
    {
        $buyers = User::where('role', UserRole::Buyer)->get();

        if ($buyers->isEmpty()) {
            return;
        }

        $products = Product::visible()->where('stock', '>', 5)->get();

        if ($products->isEmpty()) {
            return;
        }

        $outcomes = [
            SellerOrderStatus::Pending,
            SellerOrderStatus::Accepted,
            SellerOrderStatus::Shipped,
            SellerOrderStatus::Delivered,
            SellerOrderStatus::Delivered,
            SellerOrderStatus::Delivered,
            SellerOrderStatus::Cancelled,
        ];

        for ($i = 0; $i < 18; $i++) {
            $buyer = $buyers[$i % $buyers->count()];
            $address = $buyer->defaultAddress();

            if (! $address) {
                continue;
            }

            $cart = $buyer->currentCart();
            $cart->items()->delete();

            foreach ($products->random(random_int(1, 3)) as $product) {
                $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => random_int(1, 2),
                ]);
            }

            try {
                $order = Checkout::place($buyer, $address);
            } catch (\Throwable) {
                $cart->items()->delete();

                continue;
            }

            foreach ($order->sellerOrders as $sellerOrder) {
                $target = $outcomes[array_rand($outcomes)];
                $this->advance($sellerOrder, $target);
            }

            $placedAt = Carbon::now()->subDays(random_int(0, 40))->subMinutes(random_int(0, 600));
            $order->forceFill(['placed_at' => $placedAt, 'created_at' => $placedAt, 'updated_at' => $placedAt])->saveQuietly();
            SellerOrder::where('order_id', $order->id)->update(['created_at' => $placedAt, 'updated_at' => $placedAt]);
        }
    }

    private function advance(SellerOrder $sellerOrder, SellerOrderStatus $target): void
    {
        if ($target === SellerOrderStatus::Cancelled) {
            if ($sellerOrder->status === SellerOrderStatus::Pending) {
                $sellerOrder->advanceTo(SellerOrderStatus::Cancelled);
            }

            return;
        }

        $ladder = [
            SellerOrderStatus::Pending,
            SellerOrderStatus::Accepted,
            SellerOrderStatus::Shipped,
            SellerOrderStatus::Delivered,
        ];

        $current = array_search($sellerOrder->status, $ladder, true);
        $goal = array_search($target, $ladder, true);

        if ($current === false || $goal === false) {
            return;
        }

        for ($i = $current + 1; $i <= $goal; $i++) {
            $sellerOrder->advanceTo($ladder[$i]);
        }
    }
}
