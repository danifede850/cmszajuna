<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Slider extends Component
{
    use WithFileUploads;
    
    public $content;
    public $image;
    public $alt;
    public $redirect;
    public $colspan;
    public $editingIndex = null;
    public $hasChanges = false;
    
    public function mount()
    {
        if (!isset($this->content['slides'])) {
            $this->content['slides'] = [];
        }
        
        $this->colspan = $this->content['colspan'] ?? 1;
    }
    
    public function addSlide()
    {
        $this->validate([
            'image' => 'required|image|max:2048',
            'alt' => 'nullable|string',
            'redirect' => 'nullable|string',
        ]);
        
        $this->image->store('slider', 'public');
        
        $this->content['slides'][] = [
            'id' => uniqid(),
            'image' => asset('storage/slider/' . $this->image->hashName()),
            'alt' => $this->alt,
            'redirect' => $this->redirect,
        ];
        
        $this->reset(['image', 'alt', 'redirect']);
        $this->hasChanges = true;
    }
    
    public function editSlide($index)
    {
        $this->editingIndex = $index;
        $slide = $this->content['slides'][$index];
        $this->alt = $slide['alt'];
        $this->redirect = $slide['redirect'];
    }
    
    public function updateSlide()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'image' => 'nullable|image|max:2048',
            'alt' => 'nullable|string',
            'redirect' => 'nullable|string',
        ]);
        
        $slide = &$this->content['slides'][$this->editingIndex];
        
        if ($this->image) {
            $this->image->store('slider', 'public');
            $slide['image'] = asset('storage/slider/' . $this->image->hashName());
        }
        
        $slide['alt'] = $this->alt;
        $slide['redirect'] = $this->redirect;
        
        $this->reset(['image', 'alt', 'redirect', 'editingIndex']);
        $this->hasChanges = true;
    }
    
    public function removeSlide($index)
    {
        array_splice($this->content['slides'], $index, 1);
        $this->hasChanges = true;
    }
    
    public function moveSlideUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['slides'][$index];
        $this->content['slides'][$index] = $this->content['slides'][$index - 1];
        $this->content['slides'][$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveSlideDown($index)
    {
        if ($index >= count($this->content['slides']) - 1) return;
        
        $temp = $this->content['slides'][$index];
        $this->content['slides'][$index] = $this->content['slides'][$index + 1];
        $this->content['slides'][$index + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function updateColspan()
    {
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        // Enviar todos los cambios de una sola vez
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'slides' => $this->content['slides'], 
            'colspan' => $this->colspan
        ]);
        
        // Reiniciar estado de cambios
        $this->hasChanges = false;
        
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.slider');
    }
}
