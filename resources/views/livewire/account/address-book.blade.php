<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold">عناوين التوصيل</h1>
            <p class="text-sm text-slate-500">أضف عنوانًا أو عدّل العنوان الافتراضي.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('account.orders') }}" class="btn-outline">طلباتي</a>
            <button type="button" wire:click="create" class="btn-primary">عنوان جديد</button>
        </div>
    </div>

    @if ($showForm)
        <div class="card mb-6 p-5">
            <h2 class="mb-4 text-lg font-extrabold">{{ $editingId ? 'تعديل العنوان' : 'عنوان جديد' }}</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <div><label class="label">الاسم المختصر</label><input wire:model="form.label" class="field">@error('form.label')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label class="label">اسم المستلم</label><input wire:model="form.recipient_name" class="field">@error('form.recipient_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label class="label">الهاتف</label><input wire:model="form.phone" class="field" dir="ltr">@error('form.phone')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label class="label">المحافظة</label><input wire:model="form.city" class="field">@error('form.city')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label class="label">المنطقة</label><input wire:model="form.area" class="field"></div>
                <div><label class="label">الشارع</label><input wire:model="form.street" class="field">@error('form.street')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label class="label">رقم المبنى</label><input wire:model="form.building" class="field"></div>
                <div><label class="label">ملاحظات</label><input wire:model="form.notes" class="field"></div>
                <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" wire:model="form.is_default" class="h-4 w-4 rounded border-ink-100 text-brand-600"> العنوان الافتراضي</label>
            </div>
            <div class="mt-4 flex gap-2">
                <button type="button" wire:click="save" class="btn-primary">حفظ</button>
                <button type="button" wire:click="$set('showForm', false)" class="btn-ghost">إلغاء</button>
            </div>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        @forelse ($addresses as $address)
            <div class="card p-5" wire:key="address-{{ $address->id }}">
                <div class="flex items-center justify-between">
                    <h3 class="font-extrabold">{{ $address->label }}</h3>
                    @if ($address->is_default)<span class="badge bg-brand-50 text-brand-700 ring-brand-200">افتراضي</span>@endif
                </div>
                <p class="mt-2 text-sm text-ink-700">{{ $address->recipient_name }} — {{ $address->phone }}</p>
                <p class="text-sm text-slate-500">{{ $address->summary() }}</p>
                <div class="mt-3 flex gap-3 text-xs font-semibold">
                    <button type="button" wire:click="edit({{ $address->id }})" class="text-brand-700 hover:underline">تعديل</button>
                    <button type="button" wire:click="delete({{ $address->id }})" wire:confirm="حذف العنوان؟" class="text-rose-600 hover:underline">حذف</button>
                </div>
            </div>
        @empty
            <div class="card p-8 text-center text-sm text-slate-500 sm:col-span-2">لا توجد عناوين محفوظة بعد.</div>
        @endforelse
    </div>
</div>
