<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;

class Info extends Component
{
    use WithFileUploads;
    
    public $content;
    public $image;
    public $title;
    public $description;
    public $colspan;
    public $editingIndex = null;
    public $hasChanges = false;
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            // If no items exist, convert current content to first item
            if (isset($this->content['title']) || isset($this->content['description']) || isset($this->content['imageUrl'])) {
                $this->content['items'] = [
                    [
                        'id' => uniqid(),
                        'title' => $this->content['title'] ?? '¿Qué es English Does Work?',
                        'description' => $this->content['description'] ?? 'Es el programa de formación de inglés virtual que ofrece el SENA, una alternativa en línea cuyo, objetivo principal es llegar a todas las regiones del país y fortalecer las habilidades lingüísticas y comunicativas en inglés de los colombianos.',
                        'imageUrl' => $this->content['imageUrl'] ?? '',
                    ]
                ];
            } else {
                $this->content['items'] = [];
            }
        }
        
        $this->content['icon'] = $this->content['icon'] ?? 'info';
        $this->colspan = $this->content['colspan'] ?? 1;
    }
    
    public function addItem()
    {
        $this->validate([
            'image' => 'nullable|image|max:2048',
            'title' => 'required|string',
            'description' => 'required|string',
        ]);
        
        $imageUrl = '';
        if ($this->image) {
            $this->image->store('images', 'public');
            $imageUrl = asset('storage/images/' . $this->image->hashName());
        }
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'title' => $this->title,
            'description' => $this->description,
            'imageUrl' => $imageUrl,
        ];
        
        $this->reset(['image', 'title', 'description']);
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->title = $item['title'];
        $this->description = $item['description'];
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'image' => 'nullable|image|max:2048',
            'title' => 'required|string',
            'description' => 'required|string',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        
        if ($this->image) {
            $this->image->store('images', 'public');
            $item['imageUrl'] = asset('storage/images/' . $this->image->hashName());
        }
        
        $item['title'] = $this->title;
        $item['description'] = $this->description;
        
        $this->reset(['image', 'title', 'description', 'editingIndex']);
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
        return view('livewire.dashboard.editor.elements.info');
    }
} 