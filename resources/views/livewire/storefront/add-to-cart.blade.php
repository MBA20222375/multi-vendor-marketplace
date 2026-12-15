<div class="space-y-3">
    @if ($product->inStock())
        <div class="flex items-center gap-3">
            <div class="flex items-center rounded-xl border border-ink-100 bg-white">
                <button type="button" wire:click="$set('quantity', {{ max(1, $quantity - 1) }})" class="px-3 py-2 text-lg font-bold text-ink-700" aria-label="تقليل">−</button>
                <input type="number" wire:model="quantity" min="1" max="{{ $product->stock }}" class="w-14 border-0 bg-transparent text-center text-sm font-bold outline-none" aria-label="الكمية">
                <button type="button" wire:click="$set('quantity', {{ min($product->stock, $quantity + 1) }})" class="px-3 py-2 text-lg font-bold text-ink-700" aria-label="زيادة">+</button>
            </div>
            <button type="button" wire:click="add" class="btn-primary flex-1" wire:loading.attr="disabled">
                <span wire:loading.remove>أضف إلى السلة</span>
                <span wire:loading>جارٍ الإضافة...</span>
            </button>
        </div>
    @else
        <div class="rounded-xl bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">هذا المنتج غير متوفر حاليًا.</div>
    @endif

    @error('quantity')
        <p class="text-sm font-semibold text-rose-600">{{ $message }}</p>
    @enderror

    @if ($message)
        <p class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
            {{ $message }}
            <a href="{{ route('cart') }}" class="underline">عرض السلة</a>
        </p>
    @endif
</div>
