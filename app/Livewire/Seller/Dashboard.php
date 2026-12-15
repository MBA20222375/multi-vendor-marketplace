<?php

namespace App\Livewire\Seller;

use App\Enums\SellerOrderStatus;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SellerOrder;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.panel')]
class Dashboard extends Component
{
    public function render(): View
    {
        $store = auth()->user()->store;

        if (! $store) {
            $this->redirectRoute('seller.store', navigate: true);

            return view('livewire.seller.dashboard', ['store' => null]);
        }

        $delivered = SellerOrder::query()
            ->where('store_id', $store->id)
            ->where('status', SellerOrderStatus::Delivered);

        $revenue = (clone $delivered)->sum('subtotal');
        $commission = (clone $delivered)->sum('commission_amount');

        $topProducts = OrderItem::query()
            ->selectRaw('product_name, SUM(quantity) as sold, SUM(line_total) as revenue')
            ->whereHas('sellerOrder', fn ($query) => $query->where('store_id', $store->id)->where('status', SellerOrderStatus::Delivered))
            ->groupBy('product_name')
            ->orderByDesc('sold')
            ->limit(5)
            ->get();

        return view('livewire.seller.dashboard', [
            'store' => $store,
            'revenue' => (float) $revenue,
            'commission' => (float) $commission,
            'ordersCount' => SellerOrder::where('store_id', $store->id)->count(),
            'pendingOrders' => SellerOrder::where('store_id', $store->id)->where('status', SellerOrderStatus::Pending)->count(),
            'productsCount' => Product::where('store_id', $store->id)->count(),
            'pendingProducts' => Product::where('store_id', $store->id)->where('status', 'pending')->count(),
            'lowStock' => Product::where('store_id', $store->id)->where('stock', '<', 5)->count(),
            'recentOrders' => SellerOrder::where('store_id', $store->id)->with('order')->orderByDesc('id')->limit(6)->get(),
            'topProducts' => $topProducts,
        ]);
    }
}
