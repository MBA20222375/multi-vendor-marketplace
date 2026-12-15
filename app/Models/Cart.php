<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function subtotal(): float
    {
        return (float) $this->items->sum(fn (CartItem $item) => $item->lineTotal());
    }

    public function totalQuantity(): int
    {
        return (int) $this->items->sum('quantity');
    }

    public function isEmpty(): bool
    {
        return $this->items->isEmpty();
    }

    /**
     * Items grouped by the store that will ship them.
     *
     * @return \Illuminate\Support\Collection<int, \Illuminate\Support\Collection<int, CartItem>>
     */
    public function groupedByStore(): \Illuminate\Support\Collection
    {
        return $this->items->groupBy(fn (CartItem $item) => $item->product->store_id);
    }
}
