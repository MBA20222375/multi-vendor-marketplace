<div>
    <h1 class="mb-6 text-2xl font-extrabold">سلة المشتريات</h1>

    @if ($cart->isEmpty())
        <div class="card p-10 text-center">
            <p class="text-lg font-bold">سلتك فارغة</p>
            <p class="mt-2 text-sm text-slate-500">ابدأ التسوق واختر منتجات من متاجرنا المعتمدة.</p>
            <a href="{{ route('products.index') }}" class="btn-primary mt-5">تسوّق الآن</a>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
            <div class="space-y-4">
                @foreach ($cart->groupedByStore() as $storeId => $items)
                    @php $store = $items->first()->product->store; @endphp
                    <div class="card overflow-hidden">
                        <div class="flex items-center gap-2 border-b border-ink-100 bg-ink-50 px-4 py-3 text-sm font-bold">
                            <span>يُشحن من:</span>
                            <a href="{{ route('stores.show', $store) }}" class="text-brand-700 hover:underline">{{ $store->name }}</a>
                        </div>
                        <ul class="divide-y divide-ink-100">
                            @foreach ($items as $item)
                                <li class="flex gap-4 p-4" wire:key="cart-item-{{ $item->id }}">
                                    <img src="{{ $item->product->imageUrl() }}" alt="{{ $item->product->name_ar }}" class="h-20 w-20 rounded-xl object-cover">
                                    <div class="flex-1">
                                        <a href="{{ route('products.show', $item->product) }}" class="font-bold hover:text-brand-700">{{ $item->product->name_ar }}</a>
                                        <p class="mt-1 text-sm text-slate-500">{{ \App\Support\Money::format($item->product->price) }} للوحدة</p>
                                        <div class="mt-2 flex items-center gap-3">
                                            <div class="flex items-center rounded-lg border border-ink-100">
                                                <button type="button" wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" class="px-2.5 py-1 font-bold" aria-label="تقليل">−</button>
                                                <span class="w-8 text-center text-sm font-bold">{{ $item->quantity }}</span>
                                                <button type="button" wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" class="px-2.5 py-1 font-bold" aria-label="زيادة">+</button>
                                            </div>
                                            <button type="button" wire:click="remove({{ $item->id }})" class="text-xs font-semibold text-rose-600 hover:underline">حذف</button>
                                        </div>
                                    </div>
                                    <div class="text-left font-extrabold">{{ \App\Support\Money::format($item->lineTotal()) }}</div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <aside class="card h-fit space-y-4 p-5">
                <h2 class="text-lg font-extrabold">ملخص الطلب</h2>
                <div class="flex justify-between text-sm">
                    <span>الإجمالي الفرعي</span>
                    <span class="font-bold">{{ \App\Support\Money::format($cart->subtotal()) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>الشحن ({{ $cart->groupedByStore()->count() }} بائع)</span>
                    <span class="font-bold">{{ \App\Support\Money::format((float) config('shop.shipping_per_store', 25) * $cart->groupedByStore()->count()) }}</span>
                </div>
                <div class="border-t border-ink-100 pt-3 text-base font-extrabold">
                    <div class="flex justify-between">
                        <span>الإجمالي</span>
                        <span>{{ \App\Support\Money::format($cart->subtotal() + (float) config('shop.shipping_per_store', 25) * $cart->groupedByStore()->count()) }}</span>
                    </div>
                </div>
                <a href="{{ route('checkout') }}" class="btn-primary w-full">إتمام الطلب</a>
                <a href="{{ route('products.index') }}" class="btn-ghost w-full">متابعة التسوق</a>
            </aside>
        </div>
    @endif
</div>
