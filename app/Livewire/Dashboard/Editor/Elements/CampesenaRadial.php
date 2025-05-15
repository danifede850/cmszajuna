<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class CampesenaRadial extends Component
{
    public $content;

    public function mount()
    {
        $this->content['icon'] = $this->content['icon'] ?? 'document-text';
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.campesena-radial');
    }
} 