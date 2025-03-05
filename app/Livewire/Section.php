<?php

namespace App\Livewire;

use Livewire\Component;

class Section extends Component
{
    public $data;
    public $path;

    public function mount()
    {
        if (!isset($this->data['data'])) {
            $this->data['data'] = [];
        }
    }

    public function addSubSection()
    {
        $newSection = [
            'type' => 'section',
            'colspan' => 1,
            'columns' => 1,
            'data' => [],
        ];

        if (!isset($this->data['data'])) {
            $this->data['data'] = [];
        }
        
        $this->data['data'][] = $newSection;

        $this->dispatch('section-updated', [
            'path' => $this->path,
            'data' => $this->data
        ]);
    }

    public function render()
    {
        return view('livewire.section');
    }
}
