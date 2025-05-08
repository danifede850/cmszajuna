<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Desplegable extends Component
{
    public $content;
    
    // Propiedades para edición
    public $title;
    public $pdfUrl;
    public $videoUrl;
    public $showOfferButton;
    public $offerUrl;
    public $offerText;
    public $colspan;
    public $tipoFormacion;
    public $sniesCode;
    public $editingIndex = null;
    public $hasChanges = false;
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            // Si no existen items, convertir el contenido actual al primer item
            if (isset($this->content['title'])) {
                $this->content['items'] = [
                    [
                        'id' => uniqid(),
                        'title' => $this->content['title'] ?? 'Título del desplegable',
                        'pdfUrl' => $this->content['pdfUrl'] ?? '',
                        'videoUrl' => $this->content['videoUrl'] ?? '',
                        'showOfferButton' => $this->content['showOfferButton'] ?? false,
                        'offerUrl' => $this->content['offerUrl'] ?? '#',
                        'offerText' => $this->content['offerText'] ?? 'Ver oferta',
                        'tipoFormacion' => $this->content['tipoFormacion'] ?? '',
                        'sniesCode' => $this->content['sniesCode'] ?? '110731',
                    ]
                ];
            } else {
                $this->content['items'] = [];
            }
        }
        
        $this->content['icon'] = $this->content['icon'] ?? 'chevron-down';
        $this->colspan = $this->content['colspan'] ?? 1;
    }
    
    public function addItem()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'pdfUrl' => 'nullable|string',
            'videoUrl' => 'nullable|string',
            'offerUrl' => 'nullable|string',
            'offerText' => 'nullable|string|max:255',
            'tipoFormacion' => 'nullable|string|in:tecnólogo,técnico',
            'sniesCode' => 'nullable|string|max:20',
        ]);
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'title' => $this->title,
            'pdfUrl' => $this->pdfUrl,
            'videoUrl' => $this->videoUrl,
            'showOfferButton' => $this->showOfferButton,
            'offerUrl' => $this->offerUrl,
            'offerText' => $this->offerText,
            'tipoFormacion' => $this->tipoFormacion,
            'sniesCode' => $this->sniesCode,
        ];
        
        $this->reset(['title', 'pdfUrl', 'videoUrl', 'showOfferButton', 'offerUrl', 'offerText', 'tipoFormacion', 'sniesCode']);
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->title = $item['title'];
        $this->pdfUrl = $item['pdfUrl'] ?? '';
        $this->videoUrl = $item['videoUrl'] ?? '';
        $this->showOfferButton = $item['showOfferButton'] ?? false;
        $this->offerUrl = $item['offerUrl'] ?? '#';
        $this->offerText = $item['offerText'] ?? 'Ver oferta';
        $this->tipoFormacion = $item['tipoFormacion'] ?? '';
        $this->sniesCode = $item['sniesCode'] ?? '110731';
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'title' => 'required|string|max:255',
            'pdfUrl' => 'nullable|string',
            'videoUrl' => 'nullable|string',
            'offerUrl' => 'nullable|string',
            'offerText' => 'nullable|string|max:255',
            'tipoFormacion' => 'nullable|string|in:tecnólogo,técnico',
            'sniesCode' => 'nullable|string|max:20',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        
        $item['title'] = $this->title;
        $item['pdfUrl'] = $this->pdfUrl;
        $item['videoUrl'] = $this->videoUrl;
        $item['showOfferButton'] = $this->showOfferButton;
        $item['offerUrl'] = $this->offerUrl;
        $item['offerText'] = $this->offerText;
        $item['tipoFormacion'] = $this->tipoFormacion;
        $item['sniesCode'] = $this->sniesCode;
        
        $this->reset(['title', 'pdfUrl', 'videoUrl', 'showOfferButton', 'offerUrl', 'offerText', 'tipoFormacion', 'sniesCode', 'editingIndex']);
        $this->hasChanges = true;
    }
    
    public function removeItem($index)
    {
        array_splice($this->content['items'], $index, 1);
        $this->hasChanges = true;
    }
    
    public function moveItemUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index - 1];
        $this->content['items'][$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveItemDown($index)
    {
        if ($index >= count($this->content['items']) - 1) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index + 1];
        $this->content['items'][$index + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function updateColspan()
    {
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'], 
            'colspan' => $this->colspan
        ]);
        
        $this->hasChanges = false;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.desplegable');
    }
} 