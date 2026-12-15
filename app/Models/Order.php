<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\SellerOrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'number',
        'status',
        'payment_method',
        'subtotal',
        'shipping_total',
        'grand_total',
        'recipient_name',
        'phone',
        'city',
        'area',
        'street',
        'building',
        'notes',
        'placed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'subtotal' => 'decimal:2',
            'shipping_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'placed_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public static function makeNumber(): string
    {
        do {
            $number = 'SQ-'.now()->format('ymd').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while (static::where('number', $number)->exists());

        return $number;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sellerOrders(): HasMany
    {
        return $this->hasMany(SellerOrder::class);
    }

    public function items(): HasManyThrough
    {
        return $this->hasManyThrough(OrderItem::class, SellerOrder::class);
    }

    public function paymentLabel(): string
    {
        return $this->payment_method === 'cod' ? 'الدفع عند الاستلام' : $this->payment_method;
    }

    public function shippingAddress(): string
    {
        return collect([$this->city, $this->area, $this->street, $this->building])
            ->filter()
            ->implode('، ');
    }

    /**
     * Recompute the parent order status from the status of each seller order.
     */
    public function syncStatus(): void
    {
        $statuses = $this->sellerOrders()->pluck('status')->map(
            fn ($status) => $status instanceof SellerOrderStatus ? $status : SellerOrderStatus::from($status)
        );

        $status = match (true) {
            $statuses->isEmpty() => OrderStatus::Pending,
            $statuses->every(fn (SellerOrderStatus $s) => $s === SellerOrderStatus::Cancelled) => OrderStatus::Cancelled,
            $statuses->every(fn (SellerOrderStatus $s) => $s === SellerOrderStatus::Delivered) => OrderStatus::Completed,
            $statuses->contains(fn (SellerOrderStatus $s) => in_array($s, [
                SellerOrderStatus::Accepted,
                SellerOrderStatus::Shipped,
                SellerOrderStatus::Delivered,
            ], true)) => OrderStatus::Processing,
            default => OrderStatus::Pending,
        };

        $this->forceFill(['status' => $status])->save();
    }
}
