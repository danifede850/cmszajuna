<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class CampesenaRadial extends Component
{
    public $content;
    public $title;
    public $text;
    public $videoUrl;

    public function mount()
    {
        $this->content['icon'] = $this->content['icon'] ?? 'radio';
        $this->content['type'] = $this->content['type'] ?? 'campesena-radial';
        
        // Cargar datos existentes
        $this->title = $this->content['title'] ?? '¿Qué es Campesena Radial?';
        $this->text = $this->content['text'] ?? 'Es una iniciativa transformadora para nuestros campesinos y campesinas.';
        $this->videoUrl = $this->content['videoUrl'] ?? '';
    }

    public function updateContent()
    {
        $this->content['title'] = $this->title;
        $this->content['text'] = $this->text;
        $this->content['videoUrl'] = $this->videoUrl;
    }

    public function updatedTitle()
    {
        $this->updateContent();
    }

    public function updatedText()
    {
        $this->updateContent();
    }

    public function updatedVideoUrl()
    {
        $this->updateContent();
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.campesena-radial');
    }
} 