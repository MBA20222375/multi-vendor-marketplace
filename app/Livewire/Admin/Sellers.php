<?php

namespace App\Livewire\Admin;

use App\Enums\StoreStatus;
use App\Models\Store;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.panel')]
class Sellers extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $status = '';

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function setStatus(int $storeId, string $status): void
    {
        $store = Store::with('user')->findOrFail($storeId);
        $target = StoreStatus::from($status);

        $store->update([
            'status' => $target,
            'approved_at' => $target === StoreStatus::Approved ? now() : $store->approved_at,
        ]);

        session()->flash('status', 'تم تحديث حالة متجر "'.$store->name.'" إلى '.$target->label().'.');
    }

    public function render(): View
    {
        return view('livewire.admin.sellers', [
            'stores' => Store::query()
                ->with('user')
                ->withCount('products')
                ->when($this->status, fn ($query, $status) => $query->where('status', $status))
                ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END")
                ->orderByDesc('id')
                ->paginate(12),
        ]);
    }
}
