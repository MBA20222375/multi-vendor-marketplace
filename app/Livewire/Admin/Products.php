<?php

namespace App\Livewire\Admin;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.panel')]
class Products extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $status = 'pending';

    #[Url(except: '')]
    public string $search = '';

    public ?int $rejectingId = null;

    public string $reason = '';

    public function updated(string $field): void
    {
        $this->resetPage();
    }

    public function approve(int $id): void
    {
        Product::findOrFail($id)->update([
            'status' => ProductStatus::Approved,
            'rejection_reason' => null,
        ]);

        session()->flash('status', 'تم اعتماد المنتج ونشره في المتجر.');
    }

    public function startReject(int $id): void
    {
        $this->rejectingId = $id;
        $this->reason = '';
    }

    public function reject(): void
    {
        $this->validate(['reason' => ['required', 'string', 'max:200']]);

        Product::findOrFail($this->rejectingId)->update([
            'status' => ProductStatus::Rejected,
            'rejection_reason' => $this->reason,
        ]);

        $this->rejectingId = null;
        $this->reason = '';
        session()->flash('status', 'تم رفض المنتج وإبلاغ البائع بالسبب.');
    }

    public function render(): View
    {
        return view('livewire.admin.products', [
            'products' => Product::query()
                ->with(['store', 'category', 'images'])
                ->when($this->status, fn ($query, $status) => $query->where('status', $status))
                ->when($this->search, fn ($query, $term) => $query->where('name_ar', 'like', '%'.$term.'%')->orWhere('name_en', 'like', '%'.$term.'%'))
                ->orderByDesc('id')
                ->paginate(12),
            'statuses' => ProductStatus::cases(),
        ]);
    }
}
