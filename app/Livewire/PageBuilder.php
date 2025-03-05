<?php

namespace App\Livewire;

use Livewire\Component;

class PageBuilder extends Component
{
    public $page;
    public $view;

    public function mount()
    {
        $this->view = json_decode($this->page->view, true) ?? [];
    }

    public function addSection()
    {
        $newSection = [
            'type' => 'section',
            'colspan' => 1,
            'columns' => 1,
            'data' => [],
        ];
        
        // Crear una nueva copia del array y añadir la nueva sección
        $currentView = $this->view;
        $currentView[] = $newSection;
        $this->view = $currentView;
    }

    public function render()
    {
        return view('livewire.page-builder');
    }
}
