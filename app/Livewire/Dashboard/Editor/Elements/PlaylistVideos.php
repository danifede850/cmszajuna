<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class PlaylistVideos extends Component
{
    public $content;
    public $parentId;

    public function mount()
    {
        // Componente deshabilitado - no hace nada
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.playlist-videos');
    }
} 