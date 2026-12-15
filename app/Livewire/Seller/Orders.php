<?php

namespace App\Livewire\Seller;

use App\Enums\SellerOrderStatus;
use App\Models\SellerOrder;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.panel')]
class Orders extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $status = '';

    public ?int $openId = null;

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function open(int $id): void
    {
        $this->openId = $this->openId === $id ? null : $id;
    }

    public function advance(int $id, string $status): void
    {
        $order = $this->findOrder($id);
        $target = SellerOrderStatus::from($status);

        try {
            $order->advanceTo($target);
            session()->flash('status', 'تم تحديث حالة الطلب إلى "'.$target->label().'".');
        } catch (\Illuminate\Validation\ValidationException $exception) {
            session()->flash('error', $exception->validator->errors()->first());
        }
    }

    private function findOrder(int $id): SellerOrder
    {
        $store = auth()->user()->store;
        abort_if($store === null, 403);

        return SellerOrder::where('store_id', $store->id)->with('items')->findOrFail($id);
    }

    public function render(): View
    {
        $store = auth()->user()->store;

        $orders = $store
            ? SellerOrder::query()
                ->where('store_id', $store->id)
                ->with(['order', 'items'])
                ->when($this->status, fn ($query, $status) => $query->where('status', $status))
                ->orderByDesc('id')
                ->paginate(10)
            : null;

        return view('livewire.seller.orders', [
            'store' => $store,
            'orders' => $orders,
            'statuses' => SellerOrderStatus::cases(),
        ]);
    }
}
