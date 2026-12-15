<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Support\Checkout;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return OrderResource::collection(
            $request->user()->orders()->with('sellerOrders.store')->orderByDesc('placed_at')->paginate(15)
        );
    }

    public function show(Request $request, Order $order): OrderResource
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load(['sellerOrders.store', 'sellerOrders.items']);

        return new OrderResource($order);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'address_id' => ['required', 'integer'],
            'payment_method' => ['nullable', 'in:cod'],
        ]);

        $address = $request->user()->addresses()->find($data['address_id']);

        if (! $address) {
            return response()->json(['message' => 'العنوان غير موجود لهذا المستخدم.'], 422);
        }

        $order = Checkout::place($request->user(), $address, $data['payment_method'] ?? 'cod');

        return (new OrderResource($order->load(['sellerOrders.store', 'sellerOrders.items'])))
            ->response()
            ->setStatusCode(201);
    }
}
