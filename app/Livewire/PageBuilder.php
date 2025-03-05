<?php

namespace App\Livewire;

use Livewire\Component;

class PageBuilder extends Component
{
    public $page;
    public $view;

    protected $listeners = ['section-updated' => 'handleSectionUpdate'];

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
        
        $this->view[] = $newSection;
    }

    public function handleSectionUpdate($payload)
    {
        $path = explode('.', $payload['path']);
        $current = &$this->view;
        
        foreach ($path as $key) {
            if (!isset($current[$key])) {
                return;
            }
            $current = &$current[$key];
        }
        
        $current = $payload['data'];
    }

    public function render()
    {
        return view('livewire.page-builder');
    }
}
