<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class InfoCard extends Component
{
    public $content;
    
    // Propiedades para edición
    public $number;
    public $title;
    public $description;
    public $bgColor;
    public $textColor;
    public $backgroundColor;
    public $colspan;
    public $editingIndex = null;
    public $hasChanges = false;
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            // Si no existen items, convertir el contenido actual al primer item
            if (isset($this->content['title']) || isset($this->content['number'])) {
                $this->content['items'] = [
                    [
                        'id' => uniqid(),
                        'number' => $this->content['number'] ?? '1',
                        'title' => $this->content['title'] ?? 'Material de apoyo',
                        'description' => $this->content['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.',
                        'bgColor' => $this->content['bgColor'] ?? '#22c55e',
                        'textColor' => $this->content['textColor'] ?? '#ffffff',
                        'backgroundColor' => $this->content['backgroundColor'] ?? '#f3f4f6',
                    ]
                ];
            } else {
                $this->content['items'] = [];
            }
        }
        
        $this->content['icon'] = $this->content['icon'] ?? 'information-circle';
        $this->colspan = $this->content['colspan'] ?? 1;
    }
    
    public function addItem()
    {
        $this->validate([
            'number' => 'required|string|max:3',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'bgColor' => 'required|string',
            'textColor' => 'required|string',
            'backgroundColor' => 'required|string',
        ]);
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'number' => $this->number,
            'title' => $this->title,
            'description' => $this->description,
            'bgColor' => $this->bgColor,
            'textColor' => $this->textColor,
            'backgroundColor' => $this->backgroundColor,
        ];
        
        $this->reset(['number', 'title', 'description', 'bgColor', 'textColor', 'backgroundColor']);
        $this->resetToDefaults();
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->number = $item['number'] ?? '1';
        $this->title = $item['title'] ?? 'Material de apoyo';
        $this->description = $item['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.';
        $this->bgColor = $item['bgColor'] ?? '#22c55e';
        $this->textColor = $item['textColor'] ?? '#ffffff';
        $this->backgroundColor = $item['backgroundColor'] ?? '#f3f4f6';
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'number' => 'required|string|max:3',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'bgColor' => 'required|string',
            'textColor' => 'required|string',
            'backgroundColor' => 'required|string',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        $item['number'] = $this->number;
        $item['title'] = $this->title;
        $item['description'] = $this->description;
        $item['bgColor'] = $this->bgColor;
        $item['textColor'] = $this->textColor;
        $item['backgroundColor'] = $this->backgroundColor;
        
        $this->reset(['number', 'title', 'description', 'bgColor', 'textColor', 'backgroundColor', 'editingIndex']);
        $this->resetToDefaults();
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
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > 12) $this->colspan = 12;
        
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function resetToDefaults()
    {
        $this->number = '1';
        $this->title = 'Material de apoyo';
        $this->description = 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.';
        $this->bgColor = '#22c55e';
        $this->textColor = '#ffffff';
        $this->backgroundColor = '#f3f4f6';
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
        return view('livewire.dashboard.editor.elements.info-card');
    }
} 