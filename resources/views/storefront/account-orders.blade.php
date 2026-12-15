@extends('layouts.app')

@section('title', 'طلباتي — سوقنا')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold">طلباتي</h1>
            <p class="text-sm text-slate-500">تابع حالة كل طلب وكل بائع على حدة.</p>
        </div>
        <a href="{{ route('account.addresses') }}" class="btn-outline">عناويني</a>
    </div>

    @if ($orders->isEmpty())
        <div class="card p-10 text-center">
            <p class="text-lg font-bold">لا توجد طلبات بعد</p>
            <a href="{{ route('products.index') }}" class="btn-primary mt-4">ابدأ التسوق</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($orders as $order)
                <article class="card p-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 pb-3">
                        <div>
                            <a href="{{ route('account.orders.show', $order) }}" class="text-lg font-extrabold hover:text-brand-700">{{ $order->number }}</a>
                            <p class="text-xs text-slate-500">{{ $order->placed_at?->translatedFormat('d F Y - h:i A') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span>
                            <span class="text-lg font-extrabold">{{ \App\Support\Money::format($order->grand_total) }}</span>
                        </div>
                    </div>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($order->sellerOrders as $sellerOrder)
                            <li class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-semibold text-brand-700">{{ $sellerOrder->store->name }}</span>
                                <span class="text-slate-500">{{ $sellerOrder->items_count }} قطعة · {{ \App\Support\Money::format($sellerOrder->total) }}</span>
                                <span class="badge {{ $sellerOrder->status->badge() }}">{{ $sellerOrder->status->label() }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
@endsection
