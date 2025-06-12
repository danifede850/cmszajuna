<?php

namespace App\Livewire;

use Livewire\Component;

class Card extends Component
{
    public $image; // URL de la imagen
    public $description; // Descripción del card

    public function mount($image = null, $description = null)
    {
        $this->image = $image;
        $this->description = $description;
    }

    public function render()
    {
        return view('livewire.card');
    }
} 