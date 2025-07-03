<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class Video extends Component
{
    public $content;
    
    public function render()
    {
        return view('livewire.landing.elements.video');
    }
} 