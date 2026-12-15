<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.panel')]
class Categories extends Component
{
    public ?int $editingId = null;

    public array $form = [
        'name_ar' => '',
        'name_en' => '',
        'icon' => 'tag',
        'sort_order' => 0,
        'is_active' => true,
    ];

    public function create(): void
    {
        $this->reset('form', 'editingId');
        $this->form['sort_order'] = (int) Category::max('sort_order') + 1;
    }

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->editingId = $category->id;
        $this->form = [
            'name_ar' => $category->name_ar,
            'name_en' => $category->name_en,
            'icon' => $category->icon,
            'sort_order' => $category->sort_order,
            'is_active' => $category->is_active,
        ];
    }

    public function save(): void
    {
        $data = $this->validate([
            'form.name_ar' => ['required', 'string', 'max:80'],
            'form.name_en' => ['required', 'string', 'max:80'],
            'form.icon' => ['required', 'string', 'max:30'],
            'form.sort_order' => ['required', 'integer', 'min:0'],
            'form.is_active' => ['boolean'],
        ])['form'];

        if ($this->editingId) {
            Category::findOrFail($this->editingId)->update($data + [
                'slug' => Category::makeSlug($data['name_en'], $this->editingId),
            ]);
            session()->flash('status', 'تم تحديث الفئة.');
        } else {
            Category::create($data + ['slug' => Category::makeSlug($data['name_en'])]);
            session()->flash('status', 'تمت إضافة الفئة.');
        }

        $this->reset('form', 'editingId');
    }

    public function toggle(int $id): void
    {
        $category = Category::findOrFail($id);
        $category->update(['is_active' => ! $category->is_active]);
    }

    public function render(): View
    {
        return view('livewire.admin.categories', [
            'categories' => Category::query()->withCount('products')->orderBy('sort_order')->get(),
        ]);
    }
}
