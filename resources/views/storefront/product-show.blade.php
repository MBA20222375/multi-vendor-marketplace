@extends('layouts.app')

@section('title', $product->name_ar.' — سوقنا')

@section('content')
    <nav class="mb-4 flex flex-wrap items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-brand-700">الرئيسية</a>
        <span>/</span>
        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-brand-700">{{ $product->category->name_ar }}</a>
        <span>/</span>
        <span class="text-ink-700">{{ $product->name_ar }}</span>
    </nav>

    <div class="grid gap-8 lg:grid-cols-2">
        <div>
            <div class="card overflow-hidden">
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name_ar }}" class="aspect-square w-full object-cover">
            </div>
            @if ($product->images->count() > 1)
                <div class="mt-3 flex gap-3">
                    @foreach ($product->images as $image)
                        <img src="{{ $image->url() }}" alt="{{ $product->name_ar }}" class="h-20 w-20 rounded-xl border border-ink-100 object-cover">
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <a href="{{ route('stores.show', $product->store) }}" class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">
                <img src="{{ $product->store->logoUrl() }}" alt="" class="h-5 w-5 rounded-full object-cover">
                {{ $product->store->name }}
            </a>

            <h1 class="mt-4 text-3xl font-extrabold leading-snug">{{ $product->name_ar }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $product->name_en }}</p>

            <div class="mt-5 flex flex-wrap items-end gap-3">
                <span class="text-3xl font-extrabold text-ink-900">{{ \App\Support\Money::format($product->price) }}</span>
                @if ($product->isDiscounted())
                    <span class="text-lg text-slate-400 line-through">{{ \App\Support\Money::format($product->compare_price) }}</span>
                    <span class="badge bg-rose-100 text-rose-700 ring-rose-200">
                        وفّر {{ \App\Support\Money::format((float) $product->compare_price - (float) $product->price) }}
                    </span>
                @endif
            </div>

            <div class="mt-4 flex flex-wrap gap-2 text-sm">
                <span class="badge {{ $product->inStock() ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-rose-100 text-rose-800 ring-rose-200' }}">
                    {{ $product->inStock() ? 'متوفر: '.$product->stock.' قطعة' : 'غير متوفر' }}
                </span>
                <span class="badge bg-ink-100 text-ink-700 ring-ink-100">SKU: {{ $product->sku }}</span>
                <span class="badge bg-ink-100 text-ink-700 ring-ink-100">تم بيع {{ $product->sales_count }} قطعة</span>
            </div>

            <div class="mt-6">
                <livewire:storefront.add-to-cart :product="$product" />
            </div>

            <div class="card mt-6 p-5">
                <h2 class="mb-2 font-extrabold">الوصف</h2>
                <p class="text-sm leading-8 text-ink-700">{{ $product->description }}</p>
                <dl class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                    <div class="flex justify-between rounded-lg bg-ink-50 px-3 py-2"><dt class="text-slate-500">الشحن من</dt><dd class="font-semibold">{{ $product->store->city }}</dd></div>
                    <div class="flex justify-between rounded-lg bg-ink-50 px-3 py-2"><dt class="text-slate-500">مدة التوصيل</dt><dd class="font-semibold">2 - 5 أيام عمل</dd></div>
                    <div class="flex justify-between rounded-lg bg-ink-50 px-3 py-2"><dt class="text-slate-500">الدفع</dt><dd class="font-semibold">عند الاستلام</dd></div>
                    <div class="flex justify-between rounded-lg bg-ink-50 px-3 py-2"><dt class="text-slate-500">الاسترجاع</dt><dd class="font-semibold">خلال 14 يومًا</dd></div>
                </dl>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-12">
            <h2 class="mb-4 text-xl font-extrabold">منتجات مشابهة</h2>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($related as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
