<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class Video extends Component
{
    public $content;
    public $parentId;
    
    public function mount()
    {
        // Inicializar valores por defecto si no existen
        $this->content['videoUrl'] = $this->content['videoUrl'] ?? '';
        $this->content['title'] = $this->content['title'] ?? 'Video';
        $this->content['autoplay'] = $this->content['autoplay'] ?? false;
        $this->content['controls'] = $this->content['controls'] ?? true;
        $this->content['loop'] = $this->content['loop'] ?? false;
        $this->content['muted'] = $this->content['muted'] ?? false;
        $this->content['colspan'] = $this->content['colspan'] ?? 1;
        $this->content['icon'] = $this->content['icon'] ?? 'video';
    }
    
    public function render()
    {
        return view('livewire.landing.elements.video');
    }
}
