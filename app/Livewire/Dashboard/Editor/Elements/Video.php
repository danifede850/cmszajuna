<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Reactive;
use Illuminate\Support\Facades\Storage;

class Video extends Component
{
    use WithFileUploads;
    
    public $content;
    public $videoFile;
    public $title;
    public $src;
    public $background;
    public $colspan;
    public $editingIndex = null;
    public $hasChanges = false;
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            $this->content['items'] = [];
        }
        
        $this->content['src'] = $this->content['src'] ?? '';
        $this->content['colspan'] = $this->content['colspan'] ?? 1;
        $this->content['icon'] = $this->content['icon'] ?? 'video';
        $this->content['id'] = $this->content['id'] ?? uniqid('video_');
        $this->content['background'] = $this->content['background'] ?? '#f3f4f6';
        
        $this->colspan = $this->content['colspan'] ?? 1;
        $this->background = $this->content['background'] ?? '#f3f4f6';
    }
    
    public function updatedContentSrc($value)
    {
        $this->content['src'] = $value;
    }
    
    public function updatedVideoFile()
    {
        if ($this->videoFile) {
            $path = $this->videoFile->store('videos', 'public');
            $this->src = Storage::url($path);
            $this->reset('videoFile');
        }
    }
    
    public function addItem()
    {
        if (empty($this->src)) {
            return;
        }
        
        $this->validate([
            'title' => 'nullable|string',
            'src' => 'required|string',
        ]);
        
        $this->content['items'][] = [
            'id' => uniqid('video_item_'),
            'src' => $this->src,
            'title' => $this->title,
            'background' => $this->background,
        ];
        
        $this->reset(['src', 'title']);
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        
        $this->src = $item['src'] ?? '';
        $this->title = $item['title'] ?? '';
        $this->background = $item['background'] ?? '#f3f4f6';
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'title' => 'nullable|string',
            'src' => 'required|string',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        
        $item['src'] = $this->src;
        $item['title'] = $this->title;
        $item['background'] = $this->background;
        
        $this->reset(['src', 'title', 'editingIndex']);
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
        // Enviar todos los cambios de una sola vez
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'],
            'colspan' => $this->colspan,
            'background' => $this->background,
            'src' => $this->content['src'] ?? '',
            'title' => $this->content['title'] ?? ''
        ]);
        
        // Reiniciar estado de cambios
        $this->hasChanges = false;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.video');
    }
} 