<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class CampesenaDesplegable extends Component
{
    public $content;
    public $hasChanges = false;
    
    public function mount()
    {
        $this->content['icon'] = $this->content['icon'] ?? 'chevron-down';
        $this->content['type'] = $this->content['type'] ?? 'campesena-desplegable';
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.campesena-desplegable');
    }
} 