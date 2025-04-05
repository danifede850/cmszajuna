<?php

namespace App\Livewire\Landing;

use App\Models\Page;
use Livewire\Component;

class Body extends Component
{
    public $pageContent;
    
    public function mount()
    {
        $this->pageContent = Page::where('id', 1)->first()->view;
    }
    
    public function render()
    {
        return view('livewire.landing.body');
    }
}
