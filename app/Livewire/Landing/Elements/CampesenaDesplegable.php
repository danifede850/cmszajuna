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
        
        // Inicializar colores personalizables
        $this->content['titleBackgroundColor'] = $this->content['titleBackgroundColor'] ?? '#04324d';
        $this->content['iconBackgroundColor'] = $this->content['iconBackgroundColor'] ?? '#04324d';
        $this->content['barBackgroundColor'] = $this->content['barBackgroundColor'] ?? '#39a900';
        
        // Migrar datos antiguos si es necesario
        $this->migrateLegacyData();
        
        $this->content['desplegables'] = $this->content['desplegables'] ?? [];
    }
    
    private function migrateLegacyData()
    {
        // Migración deshabilitada - el componente siempre debe iniciarse limpio
        // Si necesitas migrar datos manualmente, hazlo desde el panel de administración
    }

    public function render()
    {
        return view('livewire.landing.elements.campesena-desplegable');
    }
} 