<?php

namespace App\Livewire;

use Livewire\Component;

class Element extends Component
{
    public $data;

    public $parentId;
    public function render()
    {
        return view('livewire.element');
    }
}
