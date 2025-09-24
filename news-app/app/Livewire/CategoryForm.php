<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Category;

class CategoryForm extends Component
{
    public string $name = '';
    public string $description = '';

    public function render()
    {
        return view('livewire.category-form');
    }

    public function add()
    {
        $this->validate([
            'name' => 'required|string',
            'description' => 'string',
        ]);

        Category::create([
            'name' => $this->name,
            'description' => $this->description,
        ]);

        $this->reset(
            'name',
            'description'
        );

        $this->goHome();
    }

    public function goHome()
    {
        $this->redirectRoute('home');
    }
}
