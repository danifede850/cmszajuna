<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class IconText extends Component
{
    public $content;

    public function mount()
    {
        // Asegurar que $content es un array
        if (!is_array($this->content)) {
            $this->content = [];
        }
        
        // Valores por defecto
        $this->content['description'] = $this->content['description'] ?? '';
        $this->content['image'] = $this->content['image'] ?? '';
        $this->content['textColor'] = $this->content['textColor'] ?? '#374151';
        $this->content['iconBackgroundColor'] = $this->content['iconBackgroundColor'] ?? '#3B82F6';
        $this->content['colspan'] = $this->content['colspan'] ?? 1;
        $this->content['zajunaIcon'] = $this->content['zajunaIcon'] ?? '';
        $this->content['useZajunaIcon'] = $this->content['useZajunaIcon'] ?? false;
    }

    public function render()
    {
        return view('livewire.landing.elements.icon-text');
    }
}