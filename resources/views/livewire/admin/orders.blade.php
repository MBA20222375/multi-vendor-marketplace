<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <select wire:model.live="status" class="field w-44">
                <option value="">كل الحالات</option>
                @foreach ($statuses as $case)
                    <option value="{{ $case->value }}">{{ $case->label() }}</option>
                @endforeach
            </select>
            <input type="search" wire:model.live.debounce.400ms="search" class="field w-56" placeholder="رقم الطلب">
        </div>
        <p class="text-sm text-slate-500">كل طلب يحتوي على أجزاء منفصلة لكل بائع.</p>
    </div>

    <div class="space-y-3">
        @forelse ($orders as $order)
            <article class="card overflow-hidden" wire:key="admin-order-{{ $order->id }}">
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                    <div>
                        <button type="button" wire:click="open({{ $order->id }})" class="font-extrabold hover:text-brand-700">{{ $order->number }}</button>
                        <div class="text-xs text-slate-500">{{ $order->user->name }} · {{ $order->placed_at?->translatedFormat('d F Y') }} · {{ $order->sellerOrders->count() }} بائع</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-extrabold">{{ \App\Support\Money::format($order->grand_total) }}</span>
                        <span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span>
                    </div>
                </div>
                @if ($openId === $order->id)
                    <div class="border-t border-ink-100 bg-ink-50 px-5 py-4 text-sm">
                        <div class="mb-3 text-xs text-slate-600">
                            {{ $order->recipient_name }} — {{ $order->phone }} · {{ $order->shippingAddress() }}
                        </div>
                        @foreach ($order->sellerOrders as $sellerOrder)
                            <div class="mb-3 rounded-xl bg-white p-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-bold text-brand-700">{{ $sellerOrder->store->name }}</span>
                                    <span class="text-xs text-slate-500">عمولة {{ \App\Support\Money::format($sellerOrder->commission_amount) }}</span>
                                    <span class="badge {{ $sellerOrder->status->badge() }}">{{ $sellerOrder->status->label() }}</span>
                                    <span class="font-bold">{{ \App\Support\Money::format($sellerOrder->total) }}</span>
                                </div>
                                <ul class="mt-2 space-y-1 text-xs text-slate-600">
                                    @foreach ($sellerOrder->items as $item)
                                        <li class="flex justify-between"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><span>{{ \App\Support\Money::format($item->line_total) }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>
        @empty
            <div class="card p-8 text-center text-slate-500">لا توجد طلبات.</div>
        @endforelse
    </div>

    <div>{{ $orders->links() }}</div>
</div>
