<?php

namespace App\Livewire\Account;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class AddressBook extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = [
        'label' => 'المنزل',
        'recipient_name' => '',
        'phone' => '',
        'city' => '',
        'area' => '',
        'street' => '',
        'building' => '',
        'notes' => '',
        'is_default' => false,
    ];

    public function create(): void
    {
        $this->reset('form', 'editingId');
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $address = auth()->user()->addresses()->findOrFail($id);
        $this->editingId = $address->id;
        $this->form = $address->only(array_keys($this->form));
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate([
            'form.label' => ['required', 'string', 'max:60'],
            'form.recipient_name' => ['required', 'string', 'max:120'],
            'form.phone' => ['required', 'string', 'max:30'],
            'form.city' => ['required', 'string', 'max:80'],
            'form.area' => ['nullable', 'string', 'max:80'],
            'form.street' => ['required', 'string', 'max:120'],
            'form.building' => ['nullable', 'string', 'max:60'],
            'form.notes' => ['nullable', 'string', 'max:255'],
            'form.is_default' => ['boolean'],
        ])['form'];

        if ($data['is_default']) {
            auth()->user()->addresses()->update(['is_default' => false]);
        }

        if ($this->editingId) {
            auth()->user()->addresses()->findOrFail($this->editingId)->update($data);
        } else {
            auth()->user()->addresses()->create($data);
        }

        $this->showForm = false;
        $this->reset('form', 'editingId');
        session()->flash('status', 'تم حفظ العنوان.');
    }

    public function delete(int $id): void
    {
        auth()->user()->addresses()->findOrFail($id)->delete();
        session()->flash('status', 'تم حذف العنوان.');
    }

    public function render(): View
    {
        return view('livewire.account.address-book', [
            'addresses' => auth()->user()->addresses()->orderByDesc('is_default')->get(),
        ]);
    }
}
