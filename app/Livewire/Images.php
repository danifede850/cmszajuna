<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Images extends Component
{
    use WithFileUploads;

    public $images = [];
    public $imageLinks = [];
    public $newImageLink = [];
    public $uploadedImages = []; // Guarda imágenes subidas con sus URLs
    public $newImages = []; // Para almacenar temporalmente las nuevas imágenes a reemplazar

    public function updatedImages()
    {
        foreach ($this->images as $image) {
            if (!in_array($image, $this->images, true)) {
                $this->images[] = $image;
                $this->imageLinks[] = ''; // Inicializamos el link vacío
            }
        }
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
        if (isset($this->uploadedImages[$index])) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $this->uploadedImages[$index]['path']));
            unset($this->uploadedImages[$index]);
        }

        $this->uploadedImages = array_values($this->uploadedImages);
    }

    public function uploadImages()
    {
        foreach ($this->images as $index => $image) {
            $path = $image->store('images', 'public');
            $this->uploadedImages[] = [
                'path' => Storage::url($path),
                'url' => $this->imageLinks[$index] ?? ''
            ];
        }

        $this->images = []; // Limpiar el input de selección de archivos
        session()->flash('message', 'Imágenes subidas correctamente.');
    }

    public function updateImageUrl($index)
    {
        if (!empty($this->newImageLink[$index])) {
            $this->uploadedImages[$index]['url'] = $this->newImageLink[$index];
            $this->newImageLink[$index] = '';
        }
    }

    public function replaceImage($index)
    {
        if (isset($this->uploadedImages[$index]) && isset($this->newImages[$index])) {
            // Eliminar la imagen anterior del almacenamiento
            Storage::disk('public')->delete(str_replace('/storage/', '', $this->uploadedImages[$index]['path']));

            // Guardar la nueva imagen
            $path = $this->newImages[$index]->store('images', 'public');

            // Reemplazar la imagen en el array sin agregar una nueva entrada
            $this->uploadedImages[$index]['path'] = Storage::url($path);

            // Limpiar la imagen seleccionada
            unset($this->newImages[$index]);
        }
    }

    public function render()
    {
        return view('livewire.images');
    }
}
