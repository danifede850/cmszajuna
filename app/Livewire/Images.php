<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;

class Images extends Component
{
    use WithFileUploads;

    public $images = [];
    public $imageLinks = [];
    public $newImageLink = [];
    public $transitionEffect = 'fade';

    public function updatedImages()
    {
        // Validar imágenes si es necesario
    }

    public function addImageLink($index)
    {
        if (!empty($this->newImageLink[$index])) {
            $this->imageLinks[$index] = $this->newImageLink[$index];
            $this->newImageLink[$index] = '';
        }
    }

    public function removeImage($index)
    {
        unset($this->images[$index]);
        unset($this->imageLinks[$index]);
        $this->images = array_values($this->images);
        $this->imageLinks = array_values($this->imageLinks);
    }

    public function render()
    {
        return view('livewire.images', [
            'transitionEffect' => $this->transitionEffect
        ]);
    }
}

