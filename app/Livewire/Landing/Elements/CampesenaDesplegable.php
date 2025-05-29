<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class CampesenaDesplegable extends Component
{
    public $content;

    public function mount()
    {
        // Inicializar valores por defecto si no existen
        $this->content = $this->content ?? [];
    }

    public function render()
    {
        return view('livewire.landing.elements.campesena-desplegable');
    }
} 