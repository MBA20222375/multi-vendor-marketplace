<div class="space-y-6">
    @if (! $store)
        <div class="card p-6">جارٍ تحويلك لإعداد المتجر...</div>
    @else
        @if ($store->status->value !== 'approved')
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-semibold text-amber-900">
                متجرك "{{ $store->name }}" {{ $store->status->label() }}. يمكنك إضافة المنتجات الآن، وستظهر للعملاء بعد اعتماد الإدارة للمتجر والمنتجات.
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'إجمالي المبيعات (مسلّمة)', 'value' => \App\Support\Money::format($revenue)],
                ['label' => 'عمولة المنصة', 'value' => \App\Support\Money::format($commission)],
                ['label' => 'عدد الطلبات', 'value' => $ordersCount],
                ['label' => 'طلبات جديدة', 'value' => $pendingOrders],
            ] as $card)
                <div class="card p-5">
                    <div class="text-xs font-bold text-slate-500">{{ $card['label'] }}</div>
                    <div class="mt-2 text-2xl font-extrabold">{{ $card['value'] }}</div>
                </div>
            @endforeach
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="card p-5">
                <div class="text-xs font-bold text-slate-500">منتجات المتجر</div>
                <div class="mt-2 text-2xl font-extrabold">{{ $productsCount }}</div>
                <div class="mt-1 text-xs text-slate-500">{{ $pendingProducts }} بانتظار الاعتماد</div>
            </div>
            <div class="card p-5">
                <div class="text-xs font-bold text-slate-500">مخزون منخفض (أقل من 5)</div>
                <div class="mt-2 text-2xl font-extrabold">{{ $lowStock }}</div>
                <a href="{{ route('seller.products') }}" class="mt-1 inline-block text-xs font-semibold text-brand-700 hover:underline">إدارة المنتجات</a>
            </div>
            <div class="card p-5">
                <div class="text-xs font-bold text-slate-500">حالة المتجر</div>
                <div class="mt-2"><span class="badge {{ $store->status->badge() }}">{{ $store->status->label() }}</span></div>
                <a href="{{ route('stores.show', $store) }}" class="mt-2 inline-block text-xs font-semibold text-brand-700 hover:underline">عرض صفحة المتجر</a>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="card overflow-hidden">
                <h2 class="border-b border-ink-100 px-5 py-3 text-sm font-extrabold">أحدث الطلبات</h2>
                <table class="data-table">
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="font-semibold">{{ $order->number }}</td>
                                <td>{{ $order->items_count }} قطعة</td>
                                <td class="font-bold">{{ \App\Support\Money::format($order->total) }}</td>
                                <td><span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span></td>
                            </tr>
                        @empty
                            <tr><td class="text-slate-500">لا توجد طلبات بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <section class="card overflow-hidden">
                <h2 class="border-b border-ink-100 px-5 py-3 text-sm font-extrabold">الأكثر مبيعًا</h2>
                <table class="data-table">
                    <thead><tr><th>المنتج</th><th>الكمية</th><th>الإيراد</th></tr></thead>
                    <tbody>
                        @forelse ($topProducts as $row)
                            <tr>
                                <td>{{ $row->product_name }}</td>
                                <td class="font-bold">{{ $row->sold }}</td>
                                <td>{{ \App\Support\Money::format($row->revenue) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-slate-500">لا توجد مبيعات مسلّمة بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>
    @endif
</div>
