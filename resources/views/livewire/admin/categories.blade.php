<div class="grid gap-6 lg:grid-cols-[340px_1fr]">
    <div class="card h-fit p-5">
        <h2 class="text-lg font-extrabold">{{ $editingId ? 'تعديل فئة' : 'فئة جديدة' }}</h2>
        <div class="mt-4 space-y-3">
            <div><label class="label">الاسم بالعربية</label><input wire:model="form.name_ar" class="field">@error('form.name_ar')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
            <div><label class="label">الاسم بالإنجليزية</label><input wire:model="form.name_en" class="field" dir="ltr">@error('form.name_en')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
            <div>
                <label class="label">الأيقونة</label>
                <select wire:model="form.icon" class="field">
                    @foreach (['electronics' => 'إلكترونيات', 'fashion' => 'أزياء', 'home' => 'منزل', 'beauty' => 'جمال', 'sports' => 'رياضة', 'toys' => 'ألعاب', 'books' => 'كتب', 'grocery' => 'بقالة', 'tag' => 'عام'] as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="label">الترتيب</label><input type="number" wire:model="form.sort_order" class="field"></div>
            <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" wire:model="form.is_active" class="h-4 w-4 rounded border-ink-100 text-brand-600"> مفعّلة</label>
            <div class="flex gap-2">
                <button type="button" wire:click="save" class="btn-primary">حفظ</button>
                <button type="button" wire:click="create" class="btn-ghost">جديد</button>
            </div>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>الفئة</th><th>المنتجات</th><th>الترتيب</th><th>الحالة</th><th></th></tr></thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr wire:key="admin-category-{{ $category->id }}">
                        <td>
                            <div class="flex items-center gap-2 font-semibold">
                                <x-category-icon :name="$category->icon" class="h-5 w-5 text-brand-700" />
                                {{ $category->name_ar }}
                            </div>
                        </td>
                        <td>{{ $category->products_count }}</td>
                        <td>{{ $category->sort_order }}</td>
                        <td>
                            <span class="badge {{ $category->is_active ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-slate-200 text-slate-700 ring-slate-300' }}">
                                {{ $category->is_active ? 'مفعّلة' : 'مخفية' }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap text-xs font-semibold">
                            <button type="button" wire:click="edit({{ $category->id }})" class="text-brand-700 hover:underline">تعديل</button>
                            <button type="button" wire:click="toggle({{ $category->id }})" class="ms-3 text-slate-600 hover:underline">{{ $category->is_active ? 'إخفاء' : 'إظهار' }}</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
