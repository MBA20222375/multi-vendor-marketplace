<?php

namespace App\Http\Controllers\Storefront;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController
{
    public function show(Product $product): View
    {
        abort_unless($product->status->value === 'approved' && $product->store->isApproved(), 404);

        $product->load(['store', 'category', 'images']);

        $related = Product::query()
            ->visible()
            ->with(['store', 'images'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->orderByDesc('sales_count')
            ->limit(4)
            ->get();

        return view('storefront.product-show', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}
