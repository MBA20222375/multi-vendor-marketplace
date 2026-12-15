<?php

namespace App\Models;

use App\Enums\SellerOrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class SellerOrder extends Model
{
    /** @use HasFactory<\Database\Factories\SellerOrderFactory> */
    use HasFactory;

    protected $fillable = [
        'order_id',
        'store_id',
        'number',
        'status',
        'subtotal',
        'shipping',
        'total',
        'commission_amount',
        'items_count',
    ];

    protected function casts(): array
    {
        return [
            'status' => SellerOrderStatus::class,
            'subtotal' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'items_count' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payout(): float
    {
        return (float) $this->total - (float) $this->commission_amount;
    }

    /**
     * Move the seller order to its next status, keeping stock and the parent
     * order status in sync.
     */
    public function advanceTo(SellerOrderStatus $status): void
    {
        if (! $this->status->canMoveTo($status)) {
            throw ValidationException::withMessages([
                'status' => 'لا يمكن نقل الطلب من حالة "'.$this->status->label().'" إلى "'.$status->label().'".',
            ]);
        }

        $this->items()->with('product')->get()->each(function (OrderItem $item) use ($status) {
            if (! $item->product) {
                return;
            }

            if ($status === SellerOrderStatus::Delivered) {
                $item->product->increment('sales_count', $item->quantity);
            }

            if ($status === SellerOrderStatus::Cancelled) {
                $item->product->increment('stock', $item->quantity);
            }
        });

        $this->forceFill(['status' => $status])->save();
        $this->order->syncStatus();
    }
}
