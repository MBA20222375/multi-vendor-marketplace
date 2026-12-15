<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <select wire:model.live="status" class="field w-52">
            <option value="">كل المتاجر</option>
            <option value="pending">بانتظار الاعتماد</option>
            <option value="approved">معتمدة</option>
            <option value="suspended">موقوفة</option>
        </select>
        <p class="text-sm text-slate-500">اعتماد المتجر شرط لظهور منتجاته في السوق.</p>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>المتجر</th><th>البائع</th><th>المدينة</th><th>المنتجات</th><th>الحالة</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($stores as $store)
                    <tr wire:key="admin-store-{{ $store->id }}">
                        <td>
                            <div class="flex items-center gap-3">
                                <img src="{{ $store->logoUrl() }}" alt="" class="h-9 w-9 rounded-lg object-cover">
                                <div>
                                    <div class="font-semibold">{{ $store->name }}</div>
                                    <div class="text-xs text-slate-500" dir="ltr">{{ $store->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $store->user->name }}</td>
                        <td>{{ $store->city }}</td>
                        <td>{{ $store->products_count }}</td>
                        <td><span class="badge {{ $store->status->badge() }}">{{ $store->status->label() }}</span></td>
                        <td class="whitespace-nowrap text-xs font-semibold">
                            @if ($store->status->value !== 'approved')
                                <button type="button" wire:click="setStatus({{ $store->id }}, 'approved')" class="text-emerald-700 hover:underline">اعتماد</button>
                            @endif
                            @if ($store->status->value !== 'suspended')
                                <button type="button" wire:click="setStatus({{ $store->id }}, 'suspended')" wire:confirm="إيقاف المتجر؟" class="ms-3 text-rose-600 hover:underline">إيقاف</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-slate-500">لا توجد متاجر.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $stores->links() }}</div>
</div>
