<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class Section extends Component
{
    public $content;
    public $parentId;
    
    public function mount()
    {
        // Inicializar data como array vacío si no existe
        if (!isset($this->content['data']) || !is_array($this->content['data'])) {
            $this->content['data'] = [];
        }
    }
    
    public function render()
    {
        return view('livewire.landing.elements.section');
    }
}
