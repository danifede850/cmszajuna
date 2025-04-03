<?php

namespace App\Livewire\Dashboard\Editor;

use Livewire\Component;

class AddContent extends Component
{
    public $contentId;

    public $size;

    public $variant;

    public function render()
    {
        return view('livewire.dashboard.editor.add-content');
    }
}
