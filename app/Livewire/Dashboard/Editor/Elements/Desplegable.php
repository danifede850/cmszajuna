<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Desplegable extends Component
{
    public $content;
    
    public $parentId;
    
    // Propiedades para edición
    public $title;
    public $pdfUrl;
    public $videoUrl;
    public $showOfferButton;
    public $offerUrl;
    public $offerText;
    public $colspan;
    
    public function mount()
    {
        $this->title = $this->content['title'] ?? 'Título del desplegable';
        $this->pdfUrl = $this->content['pdfUrl'] ?? '';
        $this->videoUrl = $this->content['videoUrl'] ?? '';
        $this->showOfferButton = $this->content['showOfferButton'] ?? false;
        $this->offerUrl = $this->content['offerUrl'] ?? '#';
        $this->offerText = $this->content['offerText'] ?? 'Ver oferta';
        $this->colspan = $this->content['colspan'] ?? 1;
    }
    
    public function saveChanges()
    {
        // Validar los datos
        $this->validate([
            'title' => 'required|string|max:255',
            'pdfUrl' => 'nullable|string',
            'videoUrl' => 'nullable|string',
            'offerUrl' => 'nullable|string',
            'offerText' => 'nullable|string|max:255',
            'colspan' => 'required|numeric|min:1|max:12',
        ]);
        
        // Preparar objeto de actualización
        $updateObject = [
            'title' => $this->title,
            'pdfUrl' => $this->pdfUrl,
            'videoUrl' => $this->videoUrl,
            'showOfferButton' => $this->showOfferButton,
            'offerUrl' => $this->offerUrl,
            'offerText' => $this->offerText,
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
            'pdfUrl' => '',
            'videoUrl' => '',
            'showOfferButton' => false,
            'offerUrl' => '#',
            'offerText' => 'Ver oferta',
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