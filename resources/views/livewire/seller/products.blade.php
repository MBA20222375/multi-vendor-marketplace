<div class="space-y-5">
    @if (! $store)
        <div class="card p-6">أنشئ متجرك أولًا من صفحة <a href="{{ route('seller.store') }}" class="font-bold text-brand-700">بيانات المتجر</a>.</div>
    @else
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2">
                <input type="search" wire:model.live.debounce.400ms="search" class="field w-56" placeholder="ابحث في منتجاتك">
                <select wire:model.live="status" class="field w-44">
                    <option value="">كل الحالات</option>
                    <option value="pending">بانتظار الاعتماد</option>
                    <option value="approved">منشور</option>
                    <option value="rejected">مرفوض</option>
                </select>
            </div>
            <button type="button" wire:click="create" class="btn-primary">منتج جديد</button>
        </div>

        @if ($showForm)
            <div class="card p-5">
                <h2 class="mb-4 text-lg font-extrabold">{{ $editingId ? 'تعديل المنتج' : 'منتج جديد' }}</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div><label class="label">الاسم بالعربية</label><input wire:model="form.name_ar" class="field">@error('form.name_ar')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                    <div><label class="label">الاسم بالإنجليزية</label><input wire:model="form.name_en" class="field" dir="ltr">@error('form.name_en')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                    <div>
                        <label class="label">الفئة</label>
                        <select wire:model="form.category_id" class="field">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name_ar }}</option>
                            @endforeach
                        </select>
                        @error('form.category_id')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div><label class="label">المخزون</label><input type="number" min="0" wire:model="form.stock" class="field">@error('form.stock')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                    <div><label class="label">السعر (ج.م)</label><input type="number" step="0.01" min="1" wire:model="form.price" class="field">@error('form.price')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                    <div><label class="label">السعر قبل الخصم (اختياري)</label><input type="number" step="0.01" wire:model="form.compare_price" class="field">@error('form.compare_price')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                    <div class="sm:col-span-2"><label class="label">الوصف</label><textarea wire:model="form.description" rows="4" class="field"></textarea></div>
                    <div class="sm:col-span-2">
                        <label class="label">صور المنتج</label>
                        <input type="file" wire:model="photos" multiple accept="image/*" class="field">
                        @error('photos.*')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                        <div wire:loading wire:target="photos" class="mt-2 text-xs text-slate-500">جارٍ رفع الصور...</div>
                    </div>
                </div>
                <div class="mt-4 flex gap-2">
                    <button type="button" wire:click="save" class="btn-primary">حفظ المنتج</button>
                    <button type="button" wire:click="$set('showForm', false)" class="btn-ghost">إلغاء</button>
                </div>
                <p class="mt-2 text-xs text-slate-500">كل منتج جديد أو معدّل يحتاج اعتماد الإدارة قبل ظهوره في المتجر.</p>
            </div>
        @endif

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>الفئة</th>
                        <th>السعر</th>
                        <th>المخزون</th>
                        <th>الحالة</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr wire:key="seller-product-{{ $product->id }}">
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->imageUrl() }}" alt="" class="h-10 w-10 rounded-lg object-cover">
                                    <span class="font-semibold">{{ $product->name_ar }}</span>
                                </div>
                            </td>
                            <td>{{ $product->category->name_ar }}</td>
                            <td class="font-bold">{{ \App\Support\Money::format($product->price) }}</td>
                            <td>{{ $product->stock }}</td>
                            <td><span class="badge {{ $product->status->badge() }}">{{ $product->status->label() }}</span></td>
                            <td class="whitespace-nowrap text-xs font-semibold">
                                <button type="button" wire:click="edit({{ $product->id }})" class="text-brand-700 hover:underline">تعديل</button>
                                <button type="button" wire:click="delete({{ $product->id }})" wire:confirm="حذف المنتج؟" class="ms-3 text-rose-600 hover:underline">حذف</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-slate-500">لا توجد منتجات بعد.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $products->links() }}</div>
    @endif
</div>
