<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $title ?? 'لوحة التحكم') — سوقنا</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-ink-50">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <aside class="w-full shrink-0 border-l border-ink-100 bg-white lg:min-h-screen lg:w-72">
            <div class="flex items-center gap-2 border-b border-ink-100 px-5 py-4">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 font-extrabold text-white">س</span>
                <div>
                    <div class="text-sm font-extrabold">سوقنا</div>
                    <div class="text-xs text-slate-500">{{ auth()->user()->isAdmin() ? 'لوحة الإدارة' : 'لوحة البائع' }}</div>
                </div>
            </div>

            <nav class="space-y-1 p-3 text-sm font-semibold">
                @if (auth()->user()->isAdmin())
                    @foreach ([
                        ['admin.dashboard', 'نظرة عامة', 'home'],
                        ['admin.sellers', 'المتاجر والبائعون', 'home'],
                        ['admin.products', 'اعتماد المنتجات', 'tag'],
                        ['admin.categories', 'الفئات', 'books'],
                        ['admin.orders', 'الطلبات', 'sports'],
                    ] as [$route, $label, $icon])
                        <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs($route) ? 'bg-brand-50 text-brand-700' : 'text-ink-700 hover:bg-ink-50' }}">
                            <x-category-icon :name="$icon" class="h-5 w-5" />
                            {{ $label }}
                        </a>
                    @endforeach
                @else
                    @foreach ([
                        ['seller.dashboard', 'نظرة عامة', 'home'],
                        ['seller.products', 'منتجاتي', 'tag'],
                        ['seller.orders', 'طلبات متجري', 'sports'],
                        ['seller.store', 'بيانات المتجر', 'fashion'],
                    ] as [$route, $label, $icon])
                        <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs($route) ? 'bg-brand-50 text-brand-700' : 'text-ink-700 hover:bg-ink-50' }}">
                            <x-category-icon :name="$icon" class="h-5 w-5" />
                            {{ $label }}
                        </a>
                    @endforeach
                @endif
            </nav>

            <div class="mt-auto border-t border-ink-100 p-3 text-sm">
                <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2 text-ink-700 hover:bg-ink-50">← العودة للمتجر</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full rounded-xl px-3 py-2 text-right text-rose-600 hover:bg-rose-50">تسجيل الخروج</button>
                </form>
            </div>
        </aside>

        <div class="flex-1">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 bg-white px-5 py-4">
                <div>
                    <h1 class="text-lg font-extrabold">{{ $title ?? 'لوحة التحكم' }}</h1>
                    <p class="text-xs text-slate-500">{{ auth()->user()->name }} · {{ auth()->user()->role->label() }}</p>
                </div>
                <a href="{{ route('home') }}" class="btn-outline">المتجر</a>
            </header>

            <main class="p-5">
                @if (session('status'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('status') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">{{ session('error') }}</div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
