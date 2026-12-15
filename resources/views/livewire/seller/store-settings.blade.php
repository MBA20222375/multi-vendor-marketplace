<div class="max-w-2xl space-y-5">
    @if ($store && $store->status->value !== 'approved')
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-semibold text-amber-900">
            حالة المتجر: {{ $store->status->label() }}. تعديل البيانات لا يعيد المتجر لقائمة المراجعة.
        </div>
    @endif

    <div class="card p-6">
        <h2 class="text-lg font-extrabold">{{ $store ? 'بيانات المتجر' : 'أنشئ متجرك' }}</h2>
        <p class="mt-1 text-sm text-slate-500">هذه البيانات تظهر للعملاء في صفحة المتجر وصفحات المنتجات.</p>

        <div class="mt-5 space-y-4">
            <div>
                <label class="label" for="store-name">اسم المتجر</label>
                <input id="store-name" wire:model="name" class="field">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="store-desc">وصف المتجر</label>
                <textarea id="store-desc" wire:model="description" rows="3" class="field"></textarea>
                @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="store-city">المدينة</label>
                    <input id="store-city" wire:model="city" class="field">
                </div>
                <div>
                    <label class="label" for="store-phone">هاتف المتجر</label>
                    <input id="store-phone" wire:model="phone" class="field" dir="ltr">
                </div>
            </div>
            <div>
                <label class="label" for="store-logo">شعار المتجر</label>
                <input id="store-logo" type="file" wire:model="logo" accept="image/*" class="field">
                @error('logo') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                @if ($store && $store->logo_path)
                    <img src="{{ $store->logoUrl() }}" alt="" class="mt-3 h-16 w-16 rounded-xl object-cover">
                @endif
            </div>

            <button type="button" wire:click="save" class="btn-primary">{{ $store ? 'حفظ التغييرات' : 'إنشاء المتجر' }}</button>
        </div>
    </div>
</div>
