<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;

class Info extends Component
{
    use WithFileUploads;
    
    public $content;
    public $parentId;
    public $image;
    
    public function mount()
    {
        $this->content['title'] = $this->content['title'] ?? 'Título del bloque de información';
        $this->content['description'] = $this->content['description'] ?? 'Descripción del bloque de información';
        $this->content['icon'] = $this->content['icon'] ?? 'info';
        $this->content['colspan'] = $this->content['colspan'] ?? 1;
        $this->content['imageUrl'] = $this->content['imageUrl'] ?? '';
    }
    
    public function updatedImage()
    {
        $this->validate([
            'image' => 'image|max:2048', // 2MB Max
        ]);
        
        $this->image->store('images', 'public');
        $this->content['imageUrl'] = asset('storage/images/' . $this->image->hashName());
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.info');
    }
} 