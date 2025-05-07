<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Info extends Component
{
    public $content;
    public $parentId;
    
    public function mount()
    {
        $this->content['title'] = $this->content['title'] ?? 'Título del bloque de información';
        $this->content['description'] = $this->content['description'] ?? 'Descripción del bloque de información';
        $this->content['icon'] = $this->content['icon'] ?? 'info';
        $this->content['colspan'] = $this->content['colspan'] ?? 1;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.info');
    }
} 