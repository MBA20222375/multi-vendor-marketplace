<?php

namespace App\Livewire\Admin;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Enums\StoreStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerOrder;
use App\Models\Store;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.panel')]
class Dashboard extends Component
{
    public function render(): View
    {
        $delivered = SellerOrder::query()->where('status', SellerOrderStatus::Delivered);

        return view('livewire.admin.dashboard', [
            'gmv' => (float) (clone $delivered)->sum('subtotal'),
            'commission' => (float) (clone $delivered)->sum('commission_amount'),
            'ordersCount' => Order::count(),
            'pendingOrders' => Order::where('status', OrderStatus::Pending)->count(),
            'sellersCount' => Store::where('status', StoreStatus::Approved)->count(),
            'pendingSellers' => Store::where('status', StoreStatus::Pending)->count(),
            'productsCount' => Product::where('status', ProductStatus::Approved)->count(),
            'pendingProducts' => Product::where('status', ProductStatus::Pending)->count(),
            'buyersCount' => User::where('role', 'buyer')->count(),
            'pendingStores' => Store::where('status', StoreStatus::Pending)->with('user')->orderBy('id')->limit(5)->get(),
            'pendingProductList' => Product::where('status', ProductStatus::Pending)->with('store')->orderBy('id')->limit(5)->get(),
            'recentOrders' => Order::with('user')->orderByDesc('id')->limit(8)->get(),
        ]);
    }
}
