<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class Card extends Component
{
    public $content = [];

    public function mount($content = [])
    {
        $this->content = $content;
    }

    public function render()
    {
        return view('livewire.landing.elements.card');
    }
} 