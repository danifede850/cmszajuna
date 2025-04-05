<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Youtube extends Component
{
    public $content;
    public function render()
    {
        return view('livewire.dashboard.editor.elements.youtube');
    }
}
