<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Http\Resources\ProductResource;
use App\Http\Resources\SellerOrderResource;
use App\Models\Product;
use App\Models\SellerOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class SellerController
{
    public function orders(Request $request): AnonymousResourceCollection
    {
        $store = $this->store($request);

        return SellerOrderResource::collection(
            SellerOrder::query()
                ->where('store_id', $store->id)
                ->with(['items', 'store'])
                ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
                ->orderByDesc('id')
                ->paginate(15)
        );
    }

    public function updateOrderStatus(Request $request, SellerOrder $sellerOrder): JsonResponse
    {
        $store = $this->store($request);

        abort_unless($sellerOrder->store_id === $store->id, 403);

        $data = $request->validate([
            'status' => ['required', Rule::enum(SellerOrderStatus::class)],
        ]);

        $sellerOrder->advanceTo(SellerOrderStatus::from($data['status']));

        return response()->json(['data' => new SellerOrderResource($sellerOrder->fresh(['items', 'store']))]);
    }

    public function products(Request $request): AnonymousResourceCollection
    {
        $store = $this->store($request);

        return ProductResource::collection(
            $store->products()->with(['category', 'store'])->orderByDesc('id')->paginate(15)
        );
    }

    public function storeProduct(Request $request): JsonResponse
    {
        $store = $this->store($request);

        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:160'],
            'name_en' => ['required', 'string', 'max:160'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:1'],
            'compare_price' => ['nullable', 'numeric', 'gte:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $product = $store->products()->create($data + [
            'slug' => Product::makeSlug($data['name_en']),
            'status' => ProductStatus::Pending,
        ]);

        return (new ProductResource($product->load(['category', 'store'])))->response()->setStatusCode(201);
    }

    private function store(Request $request): \App\Models\Store
    {
        $store = $request->user()->store;

        abort_if($store === null, 403, 'أنشئ متجرك أولًا من الموقع.');
        abort_unless($store->isApproved(), 403, 'متجرك لم يُعتمد بعد.');

        return $store;
    }
}
