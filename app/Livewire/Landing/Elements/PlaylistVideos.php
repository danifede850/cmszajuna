<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class PlaylistVideos extends Component
{
    public $content;

    public function mount()
    {
        // Componente deshabilitado - no hace nada
    }

    public function render()
    {
        return view('livewire.landing.elements.playlist-videos');
    }
} 