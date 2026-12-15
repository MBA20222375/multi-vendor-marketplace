<?php

namespace App\Livewire\Storefront;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.app')]
class CartPage extends Component
{
    public function updateQuantity(int $itemId, int $quantity): void
    {
        $item = $this->findItem($itemId);

        if (! $item) {
            return;
        }

        if ($quantity < 1) {
            $item->delete();
        } else {
            $item->update(['quantity' => min($quantity, max(1, $item->product->stock))]);
        }

        $this->dispatch('cart-updated');
    }

    public function remove(int $itemId): void
    {
        $this->findItem($itemId)?->delete();
        $this->dispatch('cart-updated');
    }

    #[On('cart-updated')]
    public function refreshCart(): void
    {
        // The render method reloads the cart, this listener keeps the page in sync
        // when another component (the add-to-cart button) changes the basket.
    }

    private function findItem(int $itemId): ?CartItem
    {
        if (! auth()->check()) {
            return null;
        }

        return auth()->user()->currentCart()->items()->with('product.store')->find($itemId);
    }

    public function render(): View
    {
        $cart = auth()->check()
            ? auth()->user()->currentCart()->load(['items.product.store', 'items.product.images'])
            : new Cart;

        return view('livewire.storefront.cart-page', ['cart' => $cart]);
    }
}
