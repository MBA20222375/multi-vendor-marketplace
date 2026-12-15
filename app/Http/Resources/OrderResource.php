<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Order */
class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'number' => $this->number,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'payment_method' => $this->payment_method,
            'subtotal' => (float) $this->subtotal,
            'shipping_total' => (float) $this->shipping_total,
            'grand_total' => (float) $this->grand_total,
            'placed_at' => $this->placed_at?->toIso8601String(),
            'shipping_address' => [
                'recipient_name' => $this->recipient_name,
                'phone' => $this->phone,
                'city' => $this->city,
                'area' => $this->area,
                'street' => $this->street,
                'building' => $this->building,
            ],
            'seller_orders' => SellerOrderResource::collection($this->whenLoaded('sellerOrders')),
        ];
    }
}
