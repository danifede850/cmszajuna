<?php

namespace App\Livewire;

use Livewire\Component;

class Section extends Component
{
    public $data;
    
    protected $keepAlive = true;  // Esto ayuda a mantener el estado del componente

    public function mount()
    {
        if (!isset($this->data['id'])) {
            $this->data['id'] = uniqid();
        }
        
        if (!isset($this->data['data'])) {
            $this->data['data'] = [];
        }
    }

    public function addSubSection()
    {
        $newSection = [
            'id' => uniqid('subsection-'), // Prefijo para subsecciones
            'type' => 'section',
            'columns' => 1,
            'colspan' => 1,
            'data' => []
        ];
        
        $this->data['data'] = array_values([...($this->data['data'] ?? []), $newSection]);
        
        // Quitamos el ->self() para permitir que el evento se propague
        $this->dispatch('section-updated', [
            'sectionId' => $this->data['id'],
            'newData' => $this->data
        ]);
    }

    public function render()
    {
        return view('livewire.section')->with([
            'subsections' => collect($this->data['data'] ?? [])->values()
        ]);
    }
}
