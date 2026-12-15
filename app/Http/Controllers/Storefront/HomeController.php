<?php

namespace App\Http\Controllers\Storefront;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Contracts\View\View;

class HomeController
{
    public function __invoke(): View
    {
        return view('storefront.home', [
            'categories' => Category::query()
                ->active()
                ->withCount(['products' => fn ($query) => $query->visible()])
                ->orderBy('sort_order')
                ->get(),
            'featured' => Product::query()
                ->visible()
                ->with(['store', 'images'])
                ->where('is_featured', true)
                ->orderByDesc('sales_count')
                ->limit(8)
                ->get(),
            'latest' => Product::query()
                ->visible()
                ->with(['store', 'images'])
                ->orderByDesc('id')
                ->limit(8)
                ->get(),
            'stores' => Store::query()
                ->approved()
                ->withCount(['products' => fn ($query) => $query->visible()])
                ->orderByDesc('id')
                ->limit(4)
                ->get(),
            'productsCount' => Product::query()->visible()->count(),
            'storesCount' => Store::query()->approved()->count(),
        ]);
    }
}
