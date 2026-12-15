<?php

namespace App\Livewire\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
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

    #[Url(except: '')]
    public string $search = '';

    public ?int $openId = null;

    public function updated(): void
    {
        $this->resetPage();
    }

    public function open(int $id): void
    {
        $this->openId = $this->openId === $id ? null : $id;
    }

    public function render(): View
    {
        return view('livewire.admin.orders', [
            'orders' => Order::query()
                ->with(['user', 'sellerOrders.store', 'sellerOrders.items'])
                ->when($this->status, fn ($query, $status) => $query->where('status', $status))
                ->when($this->search, fn ($query, $term) => $query->where('number', 'like', '%'.$term.'%'))
                ->orderByDesc('id')
                ->paginate(12),
            'statuses' => OrderStatus::cases(),
        ]);
    }
}
