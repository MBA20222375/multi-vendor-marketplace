<?php

namespace App\Livewire\Storefront;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ProductList extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $store = '';

    #[Url(except: '')]
    public string $sort = 'newest';

    #[Url(as: 'min', except: '')]
    public string $minPrice = '';

    #[Url(as: 'max', except: '')]
    public string $maxPrice = '';

    #[Url(as: 'stock', except: false)]
    public bool $inStock = false;

    public function mount(?string $category = null, ?string $store = null): void
    {
        $this->category = $category ?: $this->category;
        $this->store = $store ?: $this->store;
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'category', 'store', 'minPrice', 'maxPrice', 'inStock', 'sort']);
        $this->resetPage();
    }

    public function selectCategory(string $slug): void
    {
        $this->category = $this->category === $slug ? '' : $slug;
        $this->resetPage();
    }

    public function render(): View
    {
        $filters = [
            'category' => $this->category,
            'store' => $this->store,
            'min_price' => $this->minPrice !== '' ? (float) $this->minPrice : null,
            'max_price' => $this->maxPrice !== '' ? (float) $this->maxPrice : null,
            'in_stock' => $this->inStock,
        ];

        $products = Product::query()
            ->visible()
            ->with(['store', 'images', 'category'])
            ->search($this->search)
            ->filter($filters)
            ->sort($this->sort)
            ->paginate(12);

        return view('livewire.storefront.product-list', [
            'products' => $products,
            'categories' => Category::query()->active()->withCount(['products' => fn ($q) => $q->visible()])->orderBy('sort_order')->get(),
            'stores' => Store::query()->approved()->orderBy('name')->get(['id', 'name', 'slug']),
        ]);
    }
}
