<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Enums\StoreStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'store_id',
        'category_id',
        'name_ar',
        'name_en',
        'slug',
        'description',
        'sku',
        'price',
        'compare_price',
        'stock',
        'status',
        'rejection_reason',
        'is_featured',
        'sales_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'stock' => 'integer',
            'status' => ProductStatus::class,
            'is_featured' => 'boolean',
            'sales_count' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function makeSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Only products a shopper is allowed to see: approved product in an approved store.
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query
            ->where('status', ProductStatus::Approved)
            ->whereHas('store', fn (Builder $store) => $store->where('status', StoreStatus::Approved));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $like = '%'.$term.'%';
            $q->where('name_ar', 'like', $like)
                ->orWhere('name_en', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orWhereHas('store', fn (Builder $store) => $store->where('name', 'like', $like));
        });
    }

    /**
     * Apply the storefront filters used by both the listing page and the API.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['category'] ?? null, fn (Builder $q, $slug) => $q->whereHas(
                'category', fn (Builder $c) => $c->where('slug', $slug)
            ))
            ->when($filters['store'] ?? null, fn (Builder $q, $slug) => $q->whereHas(
                'store', fn (Builder $s) => $s->where('slug', $slug)
            ))
            ->when($filters['min_price'] ?? null, fn (Builder $q, $min) => $q->where('price', '>=', $min))
            ->when($filters['max_price'] ?? null, fn (Builder $q, $max) => $q->where('price', '<=', $max))
            ->when($filters['in_stock'] ?? false, fn (Builder $q) => $q->where('stock', '>', 0));
    }

    public function scopeSort(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'popular' => $query->orderByDesc('sales_count'),
            'name' => $query->orderBy('name_ar'),
            default => $query->orderByDesc('id'),
        };
    }

    public function imageUrl(): string
    {
        $first = $this->relationLoaded('images')
            ? $this->images->first()
            : $this->images()->first();

        return $first ? $first->url() : asset('images/products/placeholder.svg');
    }

    public function isDiscounted(): bool
    {
        return $this->compare_price !== null && (float) $this->compare_price > (float) $this->price;
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }
}
