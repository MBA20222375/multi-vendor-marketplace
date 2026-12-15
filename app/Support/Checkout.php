<?php

namespace App\Support;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Enums\StoreStatus;
use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerOrder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Checkout
{
    /**
     * Turn the cart into one order with one sub-order per seller.
     *
     * @throws ValidationException
     */
    public static function place(User $user, Address $address, string $paymentMethod = 'cod'): Order
    {
        $cart = $user->currentCart()->load('items.product.store');

        if ($cart->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'سلة المشتريات فارغة.']);
        }

        return DB::transaction(function () use ($cart, $user, $address, $paymentMethod) {
            $items = $cart->items->filter(fn (CartItem $item) => $item->product !== null);

            $products = Product::query()
                ->whereIn('id', $items->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                $product = $products->get($item->product_id);

                if (! $product
                    || $product->status !== ProductStatus::Approved
                    || $product->store->status !== StoreStatus::Approved) {
                    throw ValidationException::withMessages([
                        'cart' => 'المنتج "'.$item->product->name_ar.'" لم يعد متاحًا، برجاء حذفه من السلة.',
                    ]);
                }

                if ($product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'الكمية المتاحة من "'.$product->name_ar.'" هي '.$product->stock.' فقط.',
                    ]);
                }
            }

            $shippingPerStore = (float) config('shop.shipping_per_store', 25);
            $groups = $items->groupBy(fn (CartItem $item) => $products->get($item->product_id)->store_id);

            $subtotal = 0.0;
            foreach ($items as $item) {
                $subtotal += (float) $products->get($item->product_id)->price * $item->quantity;
            }
            $shippingTotal = $shippingPerStore * $groups->count();

            $order = Order::create([
                'user_id' => $user->id,
                'number' => Order::makeNumber(),
                'status' => OrderStatus::Pending,
                'payment_method' => $paymentMethod,
                'subtotal' => $subtotal,
                'shipping_total' => $shippingTotal,
                'grand_total' => $subtotal + $shippingTotal,
                'recipient_name' => $address->recipient_name,
                'phone' => $address->phone,
                'city' => $address->city,
                'area' => $address->area,
                'street' => $address->street,
                'building' => $address->building,
                'notes' => $address->notes,
                'placed_at' => now(),
            ]);

            foreach ($groups as $storeId => $storeItems) {
                $store = $storeItems->first()->product->store;
                $storeSubtotal = 0.0;

                foreach ($storeItems as $item) {
                    $storeSubtotal += (float) $products->get($item->product_id)->price * $item->quantity;
                }

                $commission = round($storeSubtotal * ((float) $store->commission_rate / 100), 2);

                $sellerOrder = SellerOrder::create([
                    'order_id' => $order->id,
                    'store_id' => $store->id,
                    'number' => 'SO-'.str_pad((string) ($order->id * 100 + $store->id % 100), 6, '0', STR_PAD_LEFT),
                    'status' => SellerOrderStatus::Pending,
                    'subtotal' => $storeSubtotal,
                    'shipping' => $shippingPerStore,
                    'total' => $storeSubtotal + $shippingPerStore,
                    'commission_amount' => $commission,
                    'items_count' => (int) $storeItems->sum('quantity'),
                ]);

                foreach ($storeItems as $item) {
                    $product = $products->get($item->product_id);

                    $sellerOrder->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name_ar,
                        'unit_price' => $product->price,
                        'quantity' => $item->quantity,
                        'line_total' => (float) $product->price * $item->quantity,
                    ]);

                    $product->decrement('stock', $item->quantity);
                }
            }

            $cart->items()->delete();

            return $order->load('sellerOrders.items');
        });
    }
}
