<?php

namespace App\Livewire\Dashboard\Editor;

use Livewire\Component;

class Body extends Component
{
    public array $pageContent = [];
    public $pageId; // Para pasar a los elementos hijos
    
    protected $listeners = ['pageIdChanged' => 'updatePageId'];
    
    public function mount()
    {
        // Obtener pageId inicial del localStorage vía JavaScript
        $this->js("
            const savedPageId = localStorage.getItem('editor-selected-page-id');
            if (savedPageId) {
                \$wire.set('pageId', savedPageId);
            }
        ");
    }
    
    public function updatePageId($pageId)
    {
        $this->pageId = $pageId;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.body');
    }
}
