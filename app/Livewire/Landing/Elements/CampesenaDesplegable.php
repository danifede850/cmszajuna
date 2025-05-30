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
        
        // Inicializar título general
        $this->content['generalTitle'] = $this->content['generalTitle'] ?? 'Catálogo 2024';
        
        // Migrar datos antiguos si es necesario
        $this->migrateLegacyData();
        
        $this->content['desplegables'] = $this->content['desplegables'] ?? [];
    }
    
    private function migrateLegacyData()
    {
        // Si existe la estructura antigua (title, selectedIcon, elements), migrar a nueva estructura
        if (isset($this->content['title']) && !isset($this->content['desplegables'])) {
            $this->content['desplegables'] = [[
                'id' => uniqid(),
                'title' => $this->content['title'] ?? 'Ambiental',
                'icon' => $this->content['selectedIcon'] ?? 'academic-cap',
                'elements' => $this->content['elements'] ?? []
            ]];
            
            // Limpiar propiedades antiguas
            unset($this->content['title'], $this->content['selectedIcon'], $this->content['elements'], $this->content['description']);
        }
    }

    public function render()
    {
        return view('livewire.landing.elements.campesena-desplegable');
    }
} 