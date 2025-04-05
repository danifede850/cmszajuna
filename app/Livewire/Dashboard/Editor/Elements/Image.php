<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Image extends Component
{
    public $content;

    public $parentId;

    public $src;


    public function updatedSrc()
    {
        $this->dispatch('image-uploaded', [
            'url' => $this->src
        ]);
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.image');
    }
}
