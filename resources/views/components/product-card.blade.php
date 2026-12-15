@props(['product'])

@php
    $store = $product->store;
@endphp

<article class="card group flex h-full flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
    <a href="{{ route('products.show', $product) }}" class="relative block aspect-square overflow-hidden bg-ink-100">
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name_ar }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy">
        @if ($product->isDiscounted())
            <span class="absolute top-3 right-3 rounded-full bg-rose-600 px-2.5 py-1 text-xs font-bold text-white">
                خصم {{ round((1 - (float) $product->price / (float) $product->compare_price) * 100) }}%
            </span>
        @endif
        @if (! $product->inStock())
            <span class="absolute inset-0 grid place-items-center bg-white/70 text-sm font-bold text-ink-900">غير متوفر حاليًا</span>
        @endif
    </a>

    <div class="flex flex-1 flex-col gap-2 p-4">
        <a href="{{ route('stores.show', $store) }}" class="text-xs font-semibold text-brand-700 hover:underline">{{ $store->name }}</a>
        <h3 class="text-sm font-bold leading-6 text-ink-900">
            <a href="{{ route('products.show', $product) }}" class="hover:text-brand-700">{{ $product->name_ar }}</a>
        </h3>

        <div class="mt-auto flex items-end justify-between gap-2 pt-2">
            <div>
                <div class="text-lg font-extrabold text-ink-900">{{ \App\Support\Money::format($product->price) }}</div>
                @if ($product->isDiscounted())
                    <div class="text-xs text-slate-400 line-through">{{ \App\Support\Money::format($product->compare_price) }}</div>
                @endif
            </div>
            <div class="text-xs text-slate-500">
                @if ($product->inStock())
                    متوفر ({{ $product->stock }})
                @else
                    نفد المخزون
                @endif
            </div>
        </div>
    </div>
</article>
