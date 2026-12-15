<?php

namespace App\Livewire\Storefront;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Support\Checkout as CheckoutService;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

#[Layout('layouts.app')]
class Checkout extends Component
{
    public ?int $addressId = null;

    public bool $showForm = false;

    public string $recipient_name = '';

    public string $phone = '';

    public string $city = '';

    public string $area = '';

    public string $street = '';

    public string $building = '';

    public string $notes = '';

    public string $paymentMethod = 'cod';

    public function mount(): void
    {
        $this->addressId = auth()->user()->defaultAddress()?->id;
        $this->showForm = $this->addressId === null;

        if ($this->showForm) {
            $this->recipient_name = auth()->user()->name;
            $this->phone = (string) auth()->user()->phone;
        }
    }

    public function saveAddress(): void
    {
        $data = $this->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:80'],
            'area' => ['nullable', 'string', 'max:80'],
            'street' => ['required', 'string', 'max:120'],
            'building' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $address = auth()->user()->addresses()->create($data + [
            'label' => 'عنوان '.auth()->user()->addresses()->count() + 1,
            'is_default' => auth()->user()->addresses()->count() === 0,
        ]);

        $this->addressId = $address->id;
        $this->showForm = false;
        $this->dispatch('address-saved');
    }

    public function placeOrder(): void
    {
        $address = $this->addressId
            ? auth()->user()->addresses()->find($this->addressId)
            : null;

        if (! $address) {
            $this->addError('address', 'اختر عنوان التوصيل أولًا.');

            return;
        }

        try {
            $order = CheckoutService::place(auth()->user(), $address, $this->paymentMethod);
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $field => $messages) {
                $this->addError($field, $messages[0]);
            }

            return;
        }

        $this->dispatch('cart-updated');
        session()->flash('status', 'تم إنشاء طلبك بنجاح. رقم الطلب: '.$order->number);
        $this->redirectRoute('account.orders.show', ['order' => $order->number], navigate: true);
    }

    public function render(): View
    {
        $cart = auth()->user()->currentCart()->load(['items.product.store', 'items.product.images']);
        $groups = $cart->groupedByStore();
        $shipping = (float) config('shop.shipping_per_store', 25) * $groups->count();

        return view('livewire.storefront.checkout', [
            'cart' => $cart,
            'groups' => $groups,
            'addresses' => auth()->user()->addresses()->orderByDesc('is_default')->get(),
            'shipping' => $shipping,
            'subtotal' => $cart->subtotal(),
            'grandTotal' => $cart->subtotal() + $shipping,
        ]);
    }
}
