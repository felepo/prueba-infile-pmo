<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Announcement;

class AnnouncementForm extends Component
{
    public string $title = '';
    public string $image = '';
    public string $description = '';
    public string $content = '';
    public string $author = '';
    public int $category_id;

    public function render()
    {
        return view('livewire.announcement-form')->with([
            'categories' => \App\Models\Category::all(),
        ]);
    }

    public function add()
    {
        $this->validate([
            'title' => 'required|string',
            'image' => 'string',
            'description' => 'string',
            'content' => 'string|max:255',
            'author' => 'string',
        ]);

        Announcement::create([
            'title' => $this->title,
            'image' => $this->image,
            'description' => $this->description,
            'content' => $this->content,
            'author' => $this->author,
            'category_id' => $this->category_id,
        ]);

        $this->reset(
            'title',
            'image',
            'description',
            'content',
            'author',
            'category_id'
        );

        $this->goHome();
    }

    public function goHome()
    {
        $this->redirectRoute('home');
    }
}
