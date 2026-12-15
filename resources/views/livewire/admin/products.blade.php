<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <select wire:model.live="status" class="field w-44">
                <option value="">كل الحالات</option>
                @foreach ($statuses as $case)
                    <option value="{{ $case->value }}">{{ $case->label() }}</option>
                @endforeach
            </select>
            <input type="search" wire:model.live.debounce.400ms="search" class="field w-56" placeholder="ابحث باسم المنتج">
        </div>
        <p class="text-sm text-slate-500">لا يظهر أي منتج في السوق قبل اعتماده.</p>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>المنتج</th><th>المتجر</th><th>الفئة</th><th>السعر</th><th>المخزون</th><th>الحالة</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr wire:key="admin-product-{{ $product->id }}">
                        <td>
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->imageUrl() }}" alt="" class="h-10 w-10 rounded-lg object-cover">
                                <span class="font-semibold">{{ $product->name_ar }}</span>
                            </div>
                        </td>
                        <td>{{ $product->store->name }}</td>
                        <td>{{ $product->category->name_ar }}</td>
                        <td class="font-bold">{{ \App\Support\Money::format($product->price) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td><span class="badge {{ $product->status->badge() }}">{{ $product->status->label() }}</span></td>
                        <td class="whitespace-nowrap text-xs font-semibold">
                            @if ($product->status->value !== 'approved')
                                <button type="button" wire:click="approve({{ $product->id }})" class="text-emerald-700 hover:underline">اعتماد</button>
                            @endif
                            @if ($product->status->value !== 'rejected')
                                <button type="button" wire:click="startReject({{ $product->id }})" class="ms-3 text-rose-600 hover:underline">رفض</button>
                            @endif
                        </td>
                    </tr>
                    @if ($rejectingId === $product->id)
                        <tr>
                            <td colspan="7" class="bg-rose-50">
                                <div class="flex flex-wrap items-center gap-2">
                                    <input wire:model="reason" class="field flex-1" placeholder="سبب الرفض (يظهر للبائع)">
                                    <button type="button" wire:click="reject" class="btn-primary">تأكيد الرفض</button>
                                    <button type="button" wire:click="$set('rejectingId', null)" class="btn-ghost">إلغاء</button>
                                </div>
                                @error('reason') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr><td colspan="7" class="text-slate-500">لا توجد منتجات بهذه الحالة.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $products->links() }}</div>
</div>
