<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class CampesenaRadial extends Component
{
    public $content;

    public function mount()
    {
        // Inicializar valores por defecto si no existen
        $this->content['title'] = $this->content['title'] ?? '¿Qué es Campesena Radial?';
        $this->content['text'] = $this->content['text'] ?? 'Es una iniciativa transformadora para nuestros campesinos y campesinas.';
        $this->content['videoUrl'] = $this->content['videoUrl'] ?? '';
    }

    public function render()
    {
        return view('livewire.landing.elements.campesena-radial');
    }
} 