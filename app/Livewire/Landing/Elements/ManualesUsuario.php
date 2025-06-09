<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class ManualesUsuario extends Component
{
    public $content;
    public $activeTab = 0;

    public function mount()
    {
        // Asegurar que activeTab esté dentro del rango válido
        if (!isset($this->content['tabs']) || !is_array($this->content['tabs']) || count($this->content['tabs']) === 0) {
            $this->activeTab = 0;
        } elseif ($this->activeTab >= count($this->content['tabs'])) {
            $this->activeTab = 0;
        }
    }

    public function setActiveTab($index)
    {
        // Validar que el índice esté dentro del rango válido
        if (isset($this->content['tabs']) && $index >= 0 && $index < count($this->content['tabs'])) {
            $this->activeTab = $index;
        }
    }

    public function render()
    {
        return view('livewire.landing.elements.manuales-usuario');
    }
} 