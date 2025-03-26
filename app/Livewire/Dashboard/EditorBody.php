<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Livewire\Attributes\On;
use Flux\Flux;

class EditorBody extends Component
{
    public $page = [];

    //Esta funcion debe ser un evento
    
    #[On('addContent')]
    public function addContent($item, $parentId)
    {
        // Inicializar $page como un arreglo si es null
        if ($this->page === null) {
            $this->page = [];
        }

        dd($parentId);

        $item['id'] = uniqid();
        $this->page[] = $item;
        
        Flux::modal('add-content')->close();
        $this->dispatch('showToastMessage', ['text' => 'Contenido agregado correctamente', 'duration' => 3000 ]);
    }
    
    // Método para limpiar la página y el localStorage
    public function clearPage()
    {
        $this->page = [];
        $this->dispatch('clearLocalStorage');
    }

    public function render()
    {
        return view('livewire.dashboard.editor-body');
    }
}
