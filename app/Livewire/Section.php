<?php

namespace App\Livewire;

use Livewire\Component;

class Section extends Component
{
    public $data;

    public function render()
    {
        return view('livewire.section');
    }
}
