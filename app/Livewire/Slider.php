<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;

class Slider extends Component
{
    use WithFileUploads;

    public $image;
    public $imageUrl;
    public $preview;

    // Método para subir imágenes
    public function updatedImage()
    {
        $this->validate([
            'image' => 'image|max:2048', // Máximo 2MB
        ]);

        $this->preview = $this->image->temporaryUrl();
    }

    // Método para agregar imagen desde URL
    public function addImageFromUrl()
    {
        if (filter_var($this->imageUrl, FILTER_VALIDATE_URL)) {
            $this->preview = $this->imageUrl;
        } else {
            session()->flash('error', 'URL inválida.');
        }
    }

    public function render()
    {
        return view('livewire.slider');
    }
}
