<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Separator extends Component
{
    public $content;
    public function render()
    {
        return view('livewire.dashboard.editor.elements.separator');
    }
}
