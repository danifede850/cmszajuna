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
    public $hasChanges = false;
    
    public function mount()
    {
        // Inicializar las propiedades con los valores actuales
        $this->number = $this->content['number'] ?? '1';
        $this->title = $this->content['title'] ?? 'Material de apoyo';
        $this->description = $this->content['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.';
        $this->bgColor = $this->content['bgColor'] ?? '#22c55e';
        $this->textColor = $this->content['textColor'] ?? '#ffffff';
        $this->backgroundColor = $this->content['backgroundColor'] ?? '#f3f4f6';
        $this->colspan = $this->content['colspan'] ?? 1;
    }
    
    public function updated($field)
    {
        $this->hasChanges = true;
        
        // Actualizar el contenido en tiempo real
        $this->content[$field] = $this->$field;
        $this->dispatch('element-updated', [
            'id' => $this->content['id'],
            'content' => $this->content
        ]);
    }
    
    public function updateColspan()
    {
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > 12) $this->colspan = 12;
        
        $this->content['colspan'] = $this->colspan;
        $this->dispatch('element-updated', [
            'id' => $this->content['id'],
            'content' => $this->content
        ]);
        
        $this->hasChanges = false;
    }
    
    public function resetToDefaults()
    {
        $this->number = '1';
        $this->title = 'Material de apoyo';
        $this->description = 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.';
        $this->bgColor = '#22c55e';
        $this->textColor = '#ffffff';
        $this->backgroundColor = '#f3f4f6';
        
        // Actualizar el contenido
        $this->content['number'] = $this->number;
        $this->content['title'] = $this->title;
        $this->content['description'] = $this->description;
        $this->content['bgColor'] = $this->bgColor;
        $this->content['textColor'] = $this->textColor;
        $this->content['backgroundColor'] = $this->backgroundColor;
        
        $this->dispatch('element-updated', [
            'id' => $this->content['id'],
            'content' => $this->content
        ]);
        
        $this->hasChanges = false;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.info-card');
    }
} 