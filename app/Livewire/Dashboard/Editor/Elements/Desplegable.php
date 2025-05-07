<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Desplegable extends Component
{
    public $content;
    
    public $parentId;
    
    // Propiedades para edición
    public $title;
    public $links = [];
    public $colspan;
    
    public function mount()
    {
        $this->title = $this->content['title'] ?? 'Título del desplegable';
        $this->links = $this->content['links'] ?? [
            ['text' => 'Ver PDF', 'url' => '#', 'icon' => 'scroll-text'],
            ['text' => 'Ver Video', 'url' => '#', 'icon' => 'youtube']
        ];
        $this->colspan = $this->content['colspan'] ?? 1;
    }
    
    public function saveChanges()
    {
        // Validar los datos
        $this->validate([
            'title' => 'required|string|max:255',
            'colspan' => 'required|numeric|min:1|max:12',
        ]);
        
        // Preparar objeto de actualización
        $updateObject = [
            'title' => $this->title,
            'links' => $this->links,
            'colspan' => $this->colspan,
        ];
        
        // Enviar evento para actualizar el elemento
        $this->dispatch('edit-element', id: $this->content['id'], object: $updateObject);
        
        // Cerrar modal
        $this->dispatch('close-modal', name: 'edit-element-' . $this->content['id']);
    }

    public function addNewDesplegable()
    {
        // Crear un nuevo desplegable con valores predeterminados
        $newDesplegable = [
            'type' => 'desplegable',
            'title' => 'Nuevo Desplegable',
            'links' => [
                ['text' => 'Ver PDF', 'url' => '#', 'icon' => 'scroll-text'],
                ['text' => 'Ver Video', 'url' => '#', 'icon' => 'youtube']
            ],
            'colspan' => 1,
            'icon' => 'chevron-down',
        ];
        
        // Enviar evento para añadir el nuevo elemento
        $this->dispatch('add-new-element', type: 'desplegable', parentId: $this->parentId, object: $newDesplegable);
        
        // Cerrar el modal actual
        $this->dispatch('close-modal', name: 'edit-element-' . $this->content['id']);
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.desplegable');
    }
} 