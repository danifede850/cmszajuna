<?php

namespace App\Livewire;

use Livewire\Component;

class PageBuilder extends Component
{
    public $page;

    public $view;

    public function mount()
    {
        $this->view = json_decode($this->page->view, true) ?? [];
    }

    public function render()
    {
        return view('livewire.page-builder');
    }
}
