<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class Image extends Component
{
    public $content;
    public function render()
    {
        return view('livewire.landing.elements.image');
    }
}
