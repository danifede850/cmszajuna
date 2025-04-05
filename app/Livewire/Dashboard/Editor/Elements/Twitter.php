<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Twitter extends Component
{
    public $content;
    public function render()
    {
        return view('livewire.dashboard.editor.elements.twitter');
    }
}
