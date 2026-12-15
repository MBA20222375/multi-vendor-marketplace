<?php

namespace App\Livewire\Seller;

use App\Enums\StoreStatus;
use App\Models\Store;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.panel')]
class StoreSettings extends Component
{
    use WithFileUploads;

    public ?Store $store = null;

    public string $name = '';

    public string $description = '';

    public string $city = '';

    public string $phone = '';

    public $logo = null;

    public function mount(): void
    {
        $this->store = auth()->user()->store;

        if ($this->store) {
            $this->name = $this->store->name;
            $this->description = (string) $this->store->description;
            $this->city = (string) $this->store->city;
            $this->phone = (string) $this->store->phone;
        } else {
            $this->name = auth()->user()->name;
            $this->phone = (string) auth()->user()->phone;
        }
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:600'],
            'city' => ['nullable', 'string', 'max:80'],
            'phone' => ['nullable', 'string', 'max:30'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($this->logo) {
            $data['logo_path'] = $this->logo->store('stores', 'uploads');
        }

        unset($data['logo']);

        if ($this->store) {
            $this->store->update($data + ['slug' => Store::makeSlug($this->name, $this->store->id)]);
            session()->flash('status', 'تم تحديث بيانات المتجر.');
        } else {
            $store = auth()->user()->store()->create($data + [
                'slug' => Store::makeSlug($this->name),
                'status' => StoreStatus::Pending,
                'commission_rate' => config('shop.default_commission_rate', 10),
            ]);

            $this->store = $store;
            session()->flash('status', 'تم إنشاء المتجر، وهو الآن بانتظار اعتماد الإدارة.');
        }

        $this->logo = null;
    }

    public function render(): View
    {
        return view('livewire.seller.store-settings');
    }
}
