<div>
    <h1 class="mb-6 text-2xl font-extrabold">إتمام الطلب</h1>

    @if ($cart->isEmpty())
        <div class="card p-10 text-center">
            <p class="text-lg font-bold">لا يوجد شيء لإتمامه</p>
            <a href="{{ route('products.index') }}" class="btn-primary mt-4">تسوّق الآن</a>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
            <div class="space-y-5">
                <section class="card p-5">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-lg font-extrabold">عنوان التوصيل</h2>
                        <button type="button" wire:click="$toggle('showForm')" class="text-sm font-semibold text-brand-700 hover:underline">
                            {{ $showForm ? 'اختر عنوانًا محفوظًا' : 'إضافة عنوان جديد' }}
                        </button>
                    </div>

                    @if ($showForm)
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="label" for="recipient">اسم المستلم</label>
                                <input id="recipient" wire:model="recipient_name" class="field" type="text">
                                @error('recipient_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="label" for="phone">الهاتف</label>
                                <input id="phone" wire:model="phone" class="field" type="text" inputmode="tel">
                                @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="label" for="city">المحافظة</label>
                                <input id="city" wire:model="city" class="field" type="text">
                                @error('city') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="label" for="area">المنطقة</label>
                                <input id="area" wire:model="area" class="field" type="text">
                            </div>
                            <div>
                                <label class="label" for="street">الشارع</label>
                                <input id="street" wire:model="street" class="field" type="text">
                                @error('street') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="label" for="building">رقم المبنى</label>
                                <input id="building" wire:model="building" class="field" type="text">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="label" for="notes">ملاحظات للمندوب</label>
                                <input id="notes" wire:model="notes" class="field" type="text">
                            </div>
                        </div>
                        <button type="button" wire:click="saveAddress" class="btn-primary mt-4">حفظ العنوان</button>
                    @else
                        <div class="space-y-2">
                            @foreach ($addresses as $address)
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-ink-100 p-3 text-sm {{ $addressId === $address->id ? 'border-brand-400 bg-brand-50' : '' }}">
                                    <input type="radio" wire:model.live="addressId" value="{{ $address->id }}" class="mt-1 h-4 w-4 text-brand-600">
                                    <span>
                                        <span class="block font-bold">{{ $address->recipient_name }} — {{ $address->phone }}</span>
                                        <span class="block text-slate-600">{{ $address->summary() }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                    @error('address') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                    @error('cart') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </section>

                <section class="card p-5">
                    <h2 class="mb-3 text-lg font-extrabold">طريقة الدفع</h2>
                    <label class="flex items-center gap-3 rounded-xl border border-brand-400 bg-brand-50 p-3 text-sm font-semibold">
                        <input type="radio" wire:model="paymentMethod" value="cod" class="h-4 w-4 text-brand-600">
                        الدفع عند الاستلام
                    </label>
                    <p class="mt-2 text-xs text-slate-500">هذا المشروع تجريبي، لذلك لا توجد بوابة دفع حقيقية.</p>
                </section>
            </div>

            <aside class="card h-fit space-y-4 p-5">
                <h2 class="text-lg font-extrabold">ملخص الطلب</h2>
                @foreach ($groups as $items)
                    @php $store = $items->first()->product->store; @endphp
                    <div class="rounded-xl bg-ink-50 p-3">
                        <div class="mb-2 text-xs font-bold text-brand-700">{{ $store->name }}</div>
                        <ul class="space-y-1 text-sm">
                            @foreach ($items as $item)
                                <li class="flex justify-between gap-2">
                                    <span class="text-ink-700">{{ $item->product->name_ar }} × {{ $item->quantity }}</span>
                                    <span class="font-semibold">{{ \App\Support\Money::format($item->lineTotal()) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <div class="flex justify-between text-sm"><span>الإجمالي الفرعي</span><span class="font-bold">{{ \App\Support\Money::format($subtotal) }}</span></div>
                <div class="flex justify-between text-sm"><span>الشحن</span><span class="font-bold">{{ \App\Support\Money::format($shipping) }}</span></div>
                <div class="flex justify-between border-t border-ink-100 pt-3 text-base font-extrabold"><span>الإجمالي</span><span>{{ \App\Support\Money::format($grandTotal) }}</span></div>

                <button type="button" wire:click="placeOrder" class="btn-primary w-full" wire:loading.attr="disabled">
                    <span wire:loading.remove>تأكيد الطلب</span>
                    <span wire:loading>جارٍ إنشاء الطلب...</span>
                </button>
            </aside>
        </div>
    @endif
</div>
