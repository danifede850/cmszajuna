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

        // Validar y sanitizar el contenido
        $this->validateContent();
    }

    /**
     * Valida y sanitiza el contenido del componente
     */
    private function validateContent(): void
    {
        // Asegurar que cada elemento tenga un tipo válido
        $this->content['data'] = array_filter($this->content['data'], function ($item) {
            return is_array($item) && isset($item['type']) && !empty($item['type']);
        });

        // Reindexar el array para evitar problemas con índices no consecutivos
        $this->content['data'] = array_values($this->content['data']);
    }

    /**
     * Lazy loading para componentes hijos
     */
    public function loadComponent($index)
    {
        if (isset($this->content['data'][$index])) {
            $this->dispatch('componentLoaded', $index);
        }
    }

    public function render()
    {
        return view('livewire.landing.elements.section');
    }
}
