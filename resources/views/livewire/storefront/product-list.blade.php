<div class="grid gap-6 lg:grid-cols-[280px_1fr]">
    <aside class="space-y-5">
        <div class="card p-4">
            <label class="label" for="search">بحث</label>
            <input id="search" type="search" wire:model.live.debounce.400ms="search" class="field" placeholder="اسم المنتج أو المتجر">
        </div>

        <div class="card p-4">
            <h3 class="mb-3 text-sm font-extrabold">الفئات</h3>
            <div class="space-y-1">
                <button type="button" wire:click="$set('category', '')" class="flex w-full items-center justify-between rounded-lg px-2 py-1.5 text-sm {{ $category === '' ? 'bg-brand-50 font-bold text-brand-700' : 'hover:bg-ink-50' }}">
                    <span>كل الفئات</span>
                </button>
                @foreach ($categories as $item)
                    <button type="button" wire:click="selectCategory('{{ $item->slug }}')" class="flex w-full items-center justify-between rounded-lg px-2 py-1.5 text-sm {{ $category === $item->slug ? 'bg-brand-50 font-bold text-brand-700' : 'hover:bg-ink-50' }}">
                        <span class="flex items-center gap-2">
                            <x-category-icon :name="$item->icon" class="h-4 w-4" />
                            {{ $item->name_ar }}
                        </span>
                        <span class="text-xs text-slate-400">{{ $item->products_count }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="card space-y-3 p-4">
            <h3 class="text-sm font-extrabold">المتجر</h3>
            <select wire:model.live="store" class="field">
                <option value="">كل المتاجر</option>
                @foreach ($stores as $item)
                    <option value="{{ $item->slug }}">{{ $item->name }}</option>
                @endforeach
            </select>

            <h3 class="text-sm font-extrabold">السعر (ج.م)</h3>
            <div class="flex items-center gap-2">
                <input type="number" min="0" wire:model.live.debounce.500ms="minPrice" class="field" placeholder="من">
                <input type="number" min="0" wire:model.live.debounce.500ms="maxPrice" class="field" placeholder="إلى">
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" wire:model.live="inStock" class="h-4 w-4 rounded border-ink-100 text-brand-600">
                المتوفر فقط
            </label>

            <button type="button" wire:click="clearFilters" class="btn-outline w-full">مسح الفلاتر</button>
        </div>
    </aside>

    <section>
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold">المنتجات</h1>
                <p class="text-sm text-slate-500">{{ $products->total() }} منتج مطابق</p>
            </div>
            <div class="flex items-center gap-2">
                <label for="sort" class="text-sm font-semibold">ترتيب:</label>
                <select id="sort" wire:model.live="sort" class="field w-auto">
                    <option value="newest">الأحدث</option>
                    <option value="price_asc">الأرخص أولًا</option>
                    <option value="price_desc">الأغلى أولًا</option>
                    <option value="popular">الأكثر مبيعًا</option>
                    <option value="name">الاسم</option>
                </select>
            </div>
        </div>

        @if ($products->isEmpty())
            <div class="card p-10 text-center">
                <p class="text-lg font-bold">لا توجد منتجات مطابقة</p>
                <p class="mt-2 text-sm text-slate-500">جرّب كلمة بحث أخرى أو امسح الفلاتر.</p>
            </div>
        @else
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    <x-product-card :product="$product" wire:key="product-{{ $product->id }}" />
                @endforeach
            </div>

            <div class="mt-6">
                {{ $products->links() }}
            </div>
        @endif
    </section>
</div>
