<?php

namespace App\Livewire\Dashboard\Editor;

use Livewire\Component;

class Body extends Component
{

    public array $pageContent = [];
    public function render()
    {
        return view('livewire.dashboard.editor.body');
    }
}
