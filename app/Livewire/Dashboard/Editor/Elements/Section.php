<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Section extends Component
{
    public $content;

    public $parentId;

    public function render()
    {
        return view('livewire.dashboard.editor.elements.section');
    }
}
