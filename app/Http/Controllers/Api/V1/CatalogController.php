<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\StoreResource;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController
{
    public function categories(): AnonymousResourceCollection
    {
        return CategoryResource::collection(
            Category::query()->active()->withCount(['products' => fn ($query) => $query->visible()])->orderBy('sort_order')->get()
        );
    }

    public function stores(): AnonymousResourceCollection
    {
        return StoreResource::collection(
            Store::query()->approved()->withCount(['products' => fn ($query) => $query->visible()])->orderBy('name')->paginate(20)
        );
    }

    public function store(Store $store): StoreResource
    {
        abort_unless($store->isApproved(), 404);

        $store->loadCount(['products' => fn ($query) => $query->visible()]);

        return new StoreResource($store);
    }

    public function products(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:120'],
            'store' => ['nullable', 'string', 'max:120'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,popular,name'],
            'in_stock' => ['nullable', 'boolean'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $products = Product::query()
            ->visible()
            ->with(['store', 'category'])
            ->search($filters['q'] ?? null)
            ->filter([
                'category' => $filters['category'] ?? null,
                'store' => $filters['store'] ?? null,
                'min_price' => $filters['min_price'] ?? null,
                'max_price' => $filters['max_price'] ?? null,
                'in_stock' => (bool) ($filters['in_stock'] ?? false),
            ])
            ->sort($filters['sort'] ?? null)
            ->paginate($filters['per_page'] ?? 15);

        return ProductResource::collection($products);
    }

    public function product(Product $product): ProductResource
    {
        abort_unless($product->status->value === 'approved' && $product->store->isApproved(), 404);

        $product->load(['store', 'category']);

        return new ProductResource($product);
    }
}
