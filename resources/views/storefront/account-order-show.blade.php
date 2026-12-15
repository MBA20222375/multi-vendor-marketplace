@extends('layouts.app')

@section('title', 'الطلب '.$order->number.' — سوقنا')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('account.orders') }}" class="text-sm text-slate-500 hover:text-brand-700">← كل الطلبات</a>
            <h1 class="mt-1 text-2xl font-extrabold">الطلب {{ $order->number }}</h1>
            <p class="text-sm text-slate-500">{{ $order->placed_at?->translatedFormat('d F Y - h:i A') }} · {{ $order->paymentLabel() }}</p>
        </div>
        <span class="badge {{ $order->status->badge() }} text-sm">{{ $order->status->label() }}</span>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('status') }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="space-y-4">
            @foreach ($order->sellerOrders as $sellerOrder)
                <section class="card overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-ink-100 bg-ink-50 px-4 py-3">
                        <a href="{{ route('stores.show', $sellerOrder->store) }}" class="font-bold text-brand-700 hover:underline">{{ $sellerOrder->store->name }}</a>
                        <span class="badge {{ $sellerOrder->status->badge() }}">{{ $sellerOrder->status->label() }}</span>
                    </div>
                    <ul class="divide-y divide-ink-100">
                        @foreach ($sellerOrder->items as $item)
                            <li class="flex items-center justify-between gap-3 px-4 py-3 text-sm">
                                <span class="font-semibold">{{ $item->product_name }}</span>
                                <span class="text-slate-500">{{ $item->quantity }} × {{ \App\Support\Money::format($item->unit_price) }}</span>
                                <span class="font-bold">{{ \App\Support\Money::format($item->line_total) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="flex justify-between border-t border-ink-100 px-4 py-3 text-sm font-bold">
                        <span>شحن {{ \App\Support\Money::format($sellerOrder->shipping) }}</span>
                        <span>{{ \App\Support\Money::format($sellerOrder->total) }}</span>
                    </div>
                </section>
            @endforeach
        </div>

        <aside class="card h-fit space-y-3 p-5 text-sm">
            <h2 class="text-lg font-extrabold">ملخص الطلب</h2>
            <div class="flex justify-between"><span>الإجمالي الفرعي</span><span class="font-bold">{{ \App\Support\Money::format($order->subtotal) }}</span></div>
            <div class="flex justify-between"><span>الشحن</span><span class="font-bold">{{ \App\Support\Money::format($order->shipping_total) }}</span></div>
            <div class="flex justify-between border-t border-ink-100 pt-3 text-base font-extrabold"><span>الإجمالي</span><span>{{ \App\Support\Money::format($order->grand_total) }}</span></div>
            <div class="border-t border-ink-100 pt-3 text-xs leading-6 text-slate-600">
                <p class="font-bold text-ink-700">عنوان التوصيل</p>
                <p>{{ $order->recipient_name }} — {{ $order->phone }}</p>
                <p>{{ $order->shippingAddress() }}</p>
                @if ($order->notes)<p class="mt-1">ملاحظات: {{ $order->notes }}</p>@endif
            </div>
        </aside>
    </div>
@endsection
