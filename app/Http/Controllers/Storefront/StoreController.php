<?php

namespace App\Http\Controllers\Storefront;

use App\Models\Store;
use Illuminate\Contracts\View\View;

class StoreController
{
    public function index(): View
    {
        return view('storefront.stores-index', [
            'stores' => Store::query()
                ->approved()
                ->withCount(['products' => fn ($query) => $query->visible()])
                ->orderBy('name')
                ->paginate(12),
        ]);
    }

    public function show(Store $store): View
    {
        abort_unless($store->isApproved(), 404);

        $store->loadCount(['products' => fn ($query) => $query->visible()]);

        return view('storefront.store-show', ['store' => $store]);
    }
}
