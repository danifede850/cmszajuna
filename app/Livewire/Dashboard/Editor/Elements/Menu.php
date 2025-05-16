<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Menu extends Component
{
    use WithFileUploads;
    
    public $content;
    public $icon;
    public $title;
    public $redirect;
    public $colspan;
    public $hoverColor;
    public $editingIndex = null;
    public $hasChanges = false;
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            $this->content['items'] = [];
        }
        
        $this->colspan = $this->content['colspan'] ?? 1;
        $this->hoverColor = $this->content['hoverColor'] ?? '#39a900';
    }
    
    public function addItem()
    {
        $this->validate([
            'icon' => 'required|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'title' => 'required|string',
            'redirect' => 'nullable|string',
        ]);
        
        $this->icon->store('menu', 'public');
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'icon' => asset('storage/menu/' . $this->icon->hashName()),
            'title' => $this->title,
            'redirect' => $this->redirect,
        ];
        
        $this->reset(['icon', 'title', 'redirect']);
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->title = $item['title'];
        $this->redirect = $item['redirect'] ?? '';
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'icon' => 'nullable|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'title' => 'required|string',
            'redirect' => 'nullable|string',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        
        if ($this->icon) {
            $this->icon->store('menu', 'public');
            $item['icon'] = asset('storage/menu/' . $this->icon->hashName());
        }
        
        $item['title'] = $this->title;
        $item['redirect'] = $this->redirect;
        
        $this->reset(['icon', 'title', 'redirect', 'editingIndex']);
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
    
    public function updateHoverColor()
    {
        $this->content['hoverColor'] = $this->hoverColor;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        // Enviar todos los cambios de una sola vez
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'], 
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor
        ]);
        
        // Reiniciar estado de cambios
        $this->hasChanges = false;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.menu');
    }
}
