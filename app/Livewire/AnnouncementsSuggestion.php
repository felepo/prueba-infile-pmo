<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Collection;

use App\Models\Announcement;
use App\Models\Category;

class AnnouncementsSuggestion extends Component
{
    public Announcement $announcement;
    public $randomAnnouncements;

    public function mount()
    {
        $category = $this->announcement->category;

        $random = $category->announcements->random(fn (Collection $items) => min(3, count($items)));
        $this->randomAnnouncements = $random->all();
    }

    public function render()
    {
        return view('livewire.announcements-suggestion');
    }
}
