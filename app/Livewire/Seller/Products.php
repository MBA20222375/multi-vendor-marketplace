<?php

namespace App\Livewire\Seller;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.panel')]
class Products extends Component
{
    use WithFileUploads, WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = [
        'name_ar' => '',
        'name_en' => '',
        'category_id' => '',
        'price' => '',
        'compare_price' => '',
        'stock' => 0,
        'description' => '',
    ];

    /** @var array<int, \Livewire\Features\SupportFileUploads\TemporaryUploadedFile> */
    public array $photos = [];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->reset('form', 'photos', 'editingId');
        $this->form['category_id'] = (string) Category::query()->active()->value('id');
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $product = $this->store()->products()->findOrFail($id);

        $this->editingId = $product->id;
        $this->form = [
            'name_ar' => $product->name_ar,
            'name_en' => $product->name_en,
            'category_id' => (string) $product->category_id,
            'price' => (string) $product->price,
            'compare_price' => $product->compare_price !== null ? (string) $product->compare_price : '',
            'stock' => $product->stock,
            'description' => (string) $product->description,
        ];
        $this->photos = [];
        $this->showForm = true;
    }

    public function save(): void
    {
        $store = $this->store();

        $data = $this->validate([
            'form.name_ar' => ['required', 'string', 'max:160'],
            'form.name_en' => ['required', 'string', 'max:160'],
            'form.category_id' => ['required', 'exists:categories,id'],
            'form.price' => ['required', 'numeric', 'min:1'],
            'form.compare_price' => ['nullable', 'numeric', 'gte:form.price'],
            'form.stock' => ['required', 'integer', 'min:0'],
            'form.description' => ['nullable', 'string', 'max:2000'],
            'photos.*' => ['image', 'max:2048'],
        ])['form'];

        $data['store_id'] = $store->id;
        $data['status'] = ProductStatus::Pending;
        $data['compare_price'] = $data['compare_price'] === '' ? null : $data['compare_price'];

        if ($this->editingId) {
            $product = $store->products()->findOrFail($this->editingId);
            $product->update($data + ['slug' => Product::makeSlug($data['name_en'], $product->id)]);
        } else {
            $product = $store->products()->create($data + ['slug' => Product::makeSlug($data['name_en'])]);
        }

        foreach ($this->photos as $index => $photo) {
            $product->images()->create([
                'path' => $photo->store('products', 'uploads'),
                'sort_order' => $index,
            ]);
        }

        $this->showForm = false;
        $this->reset('form', 'photos', 'editingId');
        session()->flash('status', 'تم حفظ المنتج، وسيظهر بعد اعتماد الإدارة.');
    }

    public function delete(int $id): void
    {
        $this->store()->products()->findOrFail($id)->delete();
        session()->flash('status', 'تم حذف المنتج.');
    }

    public function toggleStock(int $id): void
    {
        $product = $this->store()->products()->findOrFail($id);
        $product->update(['stock' => $product->stock > 0 ? 0 : 10]);
    }

    private function store(): \App\Models\Store
    {
        $store = auth()->user()->store;

        abort_if($store === null, 403, 'أنشئ متجرك أولًا.');

        return $store;
    }

    public function render(): View
    {
        $store = auth()->user()->store;

        $products = $store
            ? $store->products()
                ->with(['images', 'category'])
                ->when($this->search, fn ($query, $term) => $query->where('name_ar', 'like', '%'.$term.'%')->orWhere('name_en', 'like', '%'.$term.'%'))
                ->when($this->status, fn ($query, $status) => $query->where('status', $status))
                ->orderByDesc('id')
                ->paginate(10)
            : null;

        return view('livewire.seller.products', [
            'store' => $store,
            'products' => $products,
            'categories' => Category::query()->active()->orderBy('sort_order')->get(),
        ]);
    }
}
