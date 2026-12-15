<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'سوقنا — سوق إلكتروني متعدد البائعين')</title>
    <meta name="description" content="@yield('description', 'سوقنا منصة تسوق تجمع متاجر مصرية موثوقة في مكان واحد.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen">
    <header class="sticky top-0 z-40 border-b border-ink-100 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-4 px-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-600 text-lg font-extrabold text-white">س</span>
                <span class="text-xl font-extrabold text-ink-900">سوقنا</span>
            </a>

            <form action="{{ route('products.index') }}" method="GET" class="order-3 w-full flex-1 md:order-none md:w-auto">
                <div class="relative">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث عن منتج أو متجر..." class="field pr-10" aria-label="بحث">
                    <svg class="pointer-events-none absolute inset-y-0 right-3 my-auto h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/></svg>
                </div>
            </form>

            <nav class="flex items-center gap-1 text-sm font-semibold text-ink-700">
                <a href="{{ route('stores.index') }}" class="btn-ghost">المتاجر</a>
                <a href="{{ route('products.index') }}" class="btn-ghost">المنتجات</a>
                <a href="{{ route('cart') }}" class="relative btn-outline">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                    السلة
                    @if (($cartCount ?? 0) > 0)
                        <span class="absolute -top-2 -left-2 grid h-6 min-w-6 place-items-center rounded-full bg-brand-600 px-1 text-xs font-bold text-white">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" class="btn-ghost" @click="open = !open" @keydown.escape.window="open = false">
                            {{ auth()->user()->name }}
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                        </button>
                        <div x-show="open" x-cloak @click.outside="open = false" class="absolute left-0 mt-2 w-56 overflow-hidden rounded-xl border border-ink-100 bg-white py-1 shadow-lg">
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm hover:bg-ink-50">لوحة الإدارة</a>
                            @elseif (auth()->user()->isSeller())
                                <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2 text-sm hover:bg-ink-50">لوحة البائع</a>
                            @endif
                            <a href="{{ route('account.orders') }}" class="block px-4 py-2 text-sm hover:bg-ink-50">طلباتي</a>
                            <a href="{{ route('account.addresses') }}" class="block px-4 py-2 text-sm hover:bg-ink-50">عناويني</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-right text-sm text-rose-600 hover:bg-rose-50">تسجيل الخروج</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">دخول</a>
                    <a href="{{ route('register') }}" class="btn-primary">حساب جديد</a>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('status'))
        <div class="mx-auto mt-4 max-w-7xl px-4">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('status') }}</div>
        </div>
    @endif

    <main class="mx-auto w-full max-w-7xl px-4 py-8">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <footer class="mt-16 border-t border-ink-100 bg-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 md:grid-cols-4">
            <div class="md:col-span-2">
                <div class="flex items-center gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-brand-600 font-extrabold text-white">س</span>
                    <span class="text-lg font-extrabold">سوقنا</span>
                </div>
                <p class="mt-3 max-w-md text-sm leading-7 text-ink-700">
                    سوق إلكتروني متعدد البائعين: كل متجر يدير منتجاته ومخزونه وطلباته، والإدارة تعتمد المتاجر والمنتجات قبل النشر.
                </p>
            </div>
            <div class="text-sm">
                <h3 class="mb-3 font-bold">تسوق</h3>
                <ul class="space-y-2 text-ink-700">
                    <li><a href="{{ route('products.index') }}" class="hover:text-brand-700">كل المنتجات</a></li>
                    <li><a href="{{ route('products.index', ['sort' => 'popular']) }}" class="hover:text-brand-700">الأكثر مبيعًا</a></li>
                    <li><a href="{{ route('stores.index') }}" class="hover:text-brand-700">المتاجر</a></li>
                </ul>
            </div>
            <div class="text-sm">
                <h3 class="mb-3 font-bold">للبائعين</h3>
                <ul class="space-y-2 text-ink-700">
                    <li><a href="{{ route('register', ['role' => 'seller']) }}" class="hover:text-brand-700">افتح متجرك</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-brand-700">دخول البائعين</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-ink-100 py-4 text-center text-xs text-slate-500">
            سوقنا — مشروع تجريبي متكامل بـ Laravel و Livewire. جميع البيانات تجريبية.
        </div>
    </footer>

    @livewireScripts
</body>
</html>
