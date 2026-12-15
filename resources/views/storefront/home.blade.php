@extends('layouts.app')

@section('title', 'سوقنا — تسوّق من متاجر مصرية موثوقة')

@section('content')
    <section class="overflow-hidden rounded-3xl bg-gradient-to-l from-brand-700 via-brand-600 to-brand-500 px-6 py-12 text-white md:px-12 md:py-16">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-bold">سوق متعدد البائعين</span>
            <h1 class="mt-4 text-3xl font-extrabold leading-tight md:text-5xl">كل متاجرك الموثوقة في مكان واحد</h1>
            <p class="mt-4 text-base leading-8 text-white/85 md:text-lg">
                {{ $storesCount }} متجرًا معتمدًا و{{ $productsCount }} منتجًا في {{ $categories->count() }} فئة. كل بائع يدير متجره ومخزونه وطلباته بنفسه، والإدارة تراجع كل منتج قبل النشر.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="btn bg-white text-brand-700 hover:bg-brand-50">تسوّق الآن</a>
                <a href="{{ route('register', ['role' => 'seller']) }}" class="btn border border-white/40 text-white hover:bg-white/10">افتح متجرك</a>
            </div>
        </div>
    </section>

    <section class="mt-10">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-extrabold">تسوّق حسب الفئة</h2>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">كل الفئات</a>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-8">
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                   class="card flex flex-col items-center gap-3 p-4 text-center transition hover:border-brand-300 hover:shadow-md">
                    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand-50 text-brand-700">
                        <x-category-icon :name="$category->icon" />
                    </span>
                    <span class="text-sm font-bold">{{ $category->name_ar }}</span>
                    <span class="text-xs text-slate-500">{{ $category->products_count }} منتج</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-12">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-extrabold">الأكثر رواجًا</h2>
            <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="text-sm font-semibold text-brand-700 hover:underline">عرض المزيد</a>
        </div>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach ($featured as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <section class="mt-12">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-extrabold">وصل حديثًا</h2>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">كل المنتجات</a>
        </div>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach ($latest as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <section class="mt-12">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-extrabold">متاجر معتمدة</h2>
            <a href="{{ route('stores.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">كل المتاجر</a>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stores as $store)
                <a href="{{ route('stores.show', $store) }}" class="card flex items-center gap-4 p-4 transition hover:border-brand-300 hover:shadow-md">
                    <img src="{{ $store->logoUrl() }}" alt="{{ $store->name }}" class="h-14 w-14 rounded-xl object-cover">
                    <div class="min-w-0">
                        <div class="truncate font-bold">{{ $store->name }}</div>
                        <div class="text-xs text-slate-500">{{ $store->city }} · {{ $store->products_count }} منتج</div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-14 grid gap-4 md:grid-cols-3">
        @foreach ([
            ['title' => 'بائع يفتح متجره', 'body' => 'يسجّل حساب بائع، يرسل بيانات متجره، وينتظر اعتماد الإدارة قبل نشر أي منتج.'],
            ['title' => 'إدارة تراجع وتوافق', 'body' => 'الإدارة تعتمد المتاجر والمنتجات، وتتابع الطلبات والعمولات من لوحة تحكم واحدة.'],
            ['title' => 'مشتري يطلب بأمان', 'body' => 'سلة واحدة، طلب واحد، وكل بائع يشحن ويحدّث حالة الجزء الخاص به من الطلب.'],
        ] as $item)
            <div class="card p-5">
                <h3 class="font-extrabold text-brand-700">{{ $item['title'] }}</h3>
                <p class="mt-2 text-sm leading-7 text-ink-700">{{ $item['body'] }}</p>
            </div>
        @endforeach
    </section>
@endsection
