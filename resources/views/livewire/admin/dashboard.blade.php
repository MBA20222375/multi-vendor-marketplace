<div class="space-y-6">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['label' => 'إجمالي المبيعات المسلّمة', 'value' => \App\Support\Money::format($gmv)],
            ['label' => 'عمولات المنصة', 'value' => \App\Support\Money::format($commission)],
            ['label' => 'عدد الطلبات', 'value' => $ordersCount],
            ['label' => 'طلبات قيد التنفيذ', 'value' => $pendingOrders],
        ] as $card)
            <div class="card p-5">
                <div class="text-xs font-bold text-slate-500">{{ $card['label'] }}</div>
                <div class="mt-2 text-2xl font-extrabold">{{ $card['value'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['label' => 'متاجر معتمدة', 'value' => $sellersCount, 'hint' => $pendingSellers.' بانتظار الاعتماد'],
            ['label' => 'منتجات منشورة', 'value' => $productsCount, 'hint' => $pendingProducts.' بانتظار الاعتماد'],
            ['label' => 'عملاء مسجلون', 'value' => $buyersCount, 'hint' => 'حسابات مشترين'],
            ['label' => 'متوسط قيمة الطلب', 'value' => \App\Support\Money::format($ordersCount > 0 ? $gmv / max(1, $ordersCount) : 0), 'hint' => 'على الطلبات المسلّمة'],
        ] as $card)
            <div class="card p-5">
                <div class="text-xs font-bold text-slate-500">{{ $card['label'] }}</div>
                <div class="mt-2 text-2xl font-extrabold">{{ $card['value'] }}</div>
                <div class="mt-1 text-xs text-slate-500">{{ $card['hint'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="card overflow-hidden">
            <h2 class="flex items-center justify-between border-b border-ink-100 px-5 py-3 text-sm font-extrabold">
                متاجر بانتظار الاعتماد
                <a href="{{ route('admin.sellers', ['status' => 'pending']) }}" class="text-xs text-brand-700 hover:underline">عرض الكل</a>
            </h2>
            <table class="data-table">
                <tbody>
                    @forelse ($pendingStores as $store)
                        <tr>
                            <td class="font-semibold">{{ $store->name }}</td>
                            <td class="text-xs text-slate-500">{{ $store->user->name }}</td>
                            <td class="text-xs text-slate-500">{{ $store->city }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-slate-500">لا توجد متاجر بانتظار الاعتماد.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="card overflow-hidden">
            <h2 class="flex items-center justify-between border-b border-ink-100 px-5 py-3 text-sm font-extrabold">
                منتجات بانتظار الاعتماد
                <a href="{{ route('admin.products', ['status' => 'pending']) }}" class="text-xs text-brand-700 hover:underline">عرض الكل</a>
            </h2>
            <table class="data-table">
                <tbody>
                    @forelse ($pendingProductList as $product)
                        <tr>
                            <td class="font-semibold">{{ $product->name_ar }}</td>
                            <td class="text-xs text-slate-500">{{ $product->store->name }}</td>
                            <td class="text-xs font-bold">{{ \App\Support\Money::format($product->price) }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-slate-500">لا توجد منتجات بانتظار الاعتماد.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    <section class="card overflow-hidden">
        <h2 class="flex items-center justify-between border-b border-ink-100 px-5 py-3 text-sm font-extrabold">
            أحدث الطلبات
            <a href="{{ route('admin.orders') }}" class="text-xs text-brand-700 hover:underline">كل الطلبات</a>
        </h2>
        <table class="data-table">
            <thead><tr><th>الطلب</th><th>العميل</th><th>عدد البائعين</th><th>الإجمالي</th><th>الحالة</th></tr></thead>
            <tbody>
                @foreach ($recentOrders as $order)
                    <tr>
                        <td class="font-semibold">{{ $order->number }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->sellerOrders()->count() }}</td>
                        <td class="font-bold">{{ \App\Support\Money::format($order->grand_total) }}</td>
                        <td><span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</div>
