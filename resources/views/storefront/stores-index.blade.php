@extends('layouts.app')

@section('title', 'المتاجر المعتمدة — سوقنا')

@section('content')
    <h1 class="text-2xl font-extrabold">المتاجر المعتمدة</h1>
    <p class="mt-1 text-sm text-slate-500">{{ $stores->total() }} متجرًا يعرض منتجاته على سوقنا.</p>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($stores as $store)
            <a href="{{ route('stores.show', $store) }}" class="card flex gap-4 p-5 transition hover:border-brand-300 hover:shadow-md">
                <img src="{{ $store->logoUrl() }}" alt="{{ $store->name }}" class="h-16 w-16 rounded-xl object-cover">
                <div class="min-w-0">
                    <div class="truncate text-lg font-extrabold">{{ $store->name }}</div>
                    <p class="mt-1 line-clamp-2 text-sm text-ink-700">{{ $store->description }}</p>
                    <div class="mt-2 text-xs text-slate-500">{{ $store->city }} · {{ $store->products_count }} منتج</div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-6">{{ $stores->links() }}</div>
@endsection
