<div class="space-y-5">
    @if (! $store)
        <div class="card p-6">أنشئ متجرك أولًا لعرض الطلبات.</div>
    @else
        <div class="flex flex-wrap items-center justify-between gap-3">
            <select wire:model.live="status" class="field w-52">
                <option value="">كل الحالات</option>
                @foreach ($statuses as $case)
                    <option value="{{ $case->value }}">{{ $case->label() }}</option>
                @endforeach
            </select>
            <p class="text-sm text-slate-500">الطلبات مقسومة: كل بائع يرى ويحدّث الجزء الخاص بمتجره فقط.</p>
        </div>

        <div class="space-y-3">
            @forelse ($orders as $order)
                <article class="card overflow-hidden" wire:key="seller-order-{{ $order->id }}">
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                        <div>
                            <button type="button" wire:click="open({{ $order->id }})" class="font-extrabold hover:text-brand-700">{{ $order->number }}</button>
                            <div class="text-xs text-slate-500">
                                طلب العميل {{ $order->order->number }} · {{ $order->created_at->translatedFormat('d F Y') }} · {{ $order->items_count }} قطعة
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="font-extrabold">{{ \App\Support\Money::format($order->total) }}</span>
                            <span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span>
                        </div>
                    </div>

                    @if ($openId === $order->id)
                        <div class="border-t border-ink-100 bg-ink-50 px-5 py-4">
                            <ul class="space-y-1 text-sm">
                                @foreach ($order->items as $item)
                                    <li class="flex justify-between"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><span class="font-semibold">{{ \App\Support\Money::format($item->line_total) }}</span></li>
                                @endforeach
                            </ul>
                            <div class="mt-3 grid gap-2 text-xs text-slate-600 sm:grid-cols-2">
                                <p>العميل: {{ $order->order->recipient_name }} — {{ $order->order->phone }}</p>
                                <p>العنوان: {{ $order->order->shippingAddress() }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-2 border-t border-ink-100 px-5 py-3">
                        @foreach ($order->status->nextStatuses() as $next)
                            <button type="button" wire:click="advance({{ $order->id }}, '{{ $next->value }}')"
                                class="{{ $next->value === 'cancelled' ? 'btn-outline text-rose-600' : 'btn-primary' }}">
                                {{ $next->label() }}
                            </button>
                        @endforeach
                        @if (empty($order->status->nextStatuses()))
                            <span class="text-xs text-slate-500">تم إنهاء هذا الطلب.</span>
                        @endif
                    </div>
                </article>
            @empty
                <div class="card p-8 text-center text-slate-500">لا توجد طلبات بهذه الحالة.</div>
            @endforelse
        </div>

        <div>{{ $orders->links() }}</div>
    @endif
</div>
