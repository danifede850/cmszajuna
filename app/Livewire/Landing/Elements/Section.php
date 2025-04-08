<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class Section extends Component
{
    public $content;
    public $parentId;
    
    public function render()
    {
        return view('livewire.landing.elements.section');
    }
}
