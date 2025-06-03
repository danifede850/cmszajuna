<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class Separator extends Component
{
    public $content;
    
    public function mount()
    {
        // Asegurar que tenemos los valores por defecto
        $this->content = array_merge([
            'text' => 'Separador',
            'separatorIcon' => 'https://zajuna.sena.edu.co/img/icons/pulgar-icon.svg',
            'colspan' => 12
        ], $this->content);
    }
    
    public function render()
    {
        return view('livewire.landing.elements.separator');
    }
}
