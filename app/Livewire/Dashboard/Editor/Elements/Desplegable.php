<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Desplegable extends Component
{
    public $content;
    
    public $parentId;

    public function render()
    {
        return view('livewire.dashboard.editor.elements.desplegable');
    }
} 