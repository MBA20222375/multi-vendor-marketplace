<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class AddToCart extends Component
{
    public Product $product;

    public int $quantity = 1;

    public ?string $message = null;

    public function mount(Product $product): void
    {
        $this->product = $product;
    }

    public function add(): void
    {
        if (! auth()->check()) {
            $this->redirectRoute('login', navigate: true);

            return;
        }

        if (! $this->product->inStock()) {
            $this->message = 'هذا المنتج غير متوفر حاليًا.';

            return;
        }

        $this->validate(['quantity' => ['required', 'integer', 'min:1', 'max:'.$this->product->stock]]);

        $cart = auth()->user()->currentCart();
        $item = $cart->items()->firstOrNew(['product_id' => $this->product->id]);
        $item->quantity = min((int) $item->quantity + $this->quantity, $this->product->stock);
        $item->save();

        $this->message = 'تمت الإضافة إلى السلة.';
        $this->dispatch('cart-updated');
    }

    public function render(): View
    {
        return view('livewire.storefront.add-to-cart');
    }
}
