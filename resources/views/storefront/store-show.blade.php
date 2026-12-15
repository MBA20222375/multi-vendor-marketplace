@extends('layouts.app')

@section('title', $store->name.' — سوقنا')

@section('content')
    <section class="card mb-8 flex flex-col gap-5 p-6 sm:flex-row sm:items-center">
        <img src="{{ $store->logoUrl() }}" alt="{{ $store->name }}" class="h-24 w-24 rounded-2xl object-cover">
        <div class="flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-extrabold">{{ $store->name }}</h1>
                <span class="badge bg-emerald-100 text-emerald-800 ring-emerald-200">متجر معتمد</span>
            </div>
            <p class="mt-2 max-w-2xl text-sm leading-7 text-ink-700">{{ $store->description }}</p>
            <div class="mt-3 flex flex-wrap gap-4 text-xs text-slate-500">
                <span>المدينة: {{ $store->city }}</span>
                <span>عدد المنتجات: {{ $store->products_count }}</span>
                <span>انضم: {{ $store->created_at->translatedFormat('F Y') }}</span>
            </div>
        </div>
    </section>

    <livewire:storefront.product-list :store="$store->slug" :key="'store-'.$store->id" />
@endsection
