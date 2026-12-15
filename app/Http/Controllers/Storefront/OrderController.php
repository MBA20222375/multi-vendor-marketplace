<?php

namespace App\Http\Controllers\Storefront;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class OrderController
{
    public function index(Request $request): View
    {
        return view('storefront.account-orders', [
            'orders' => $request->user()
                ->orders()
                ->with(['sellerOrders.store'])
                ->orderByDesc('placed_at')
                ->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $order->load(['sellerOrders.store', 'sellerOrders.items']);

        return view('storefront.account-order-show', ['order' => $order]);
    }
}
