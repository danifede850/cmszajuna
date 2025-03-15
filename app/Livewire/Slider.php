<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Models\Slide;

class Slider extends Component
{
    use WithFileUploads;

    public $image;
    public $preview;
    public $imageLink;
    public $slides = [];
    public $previewMode = false; // Para activar/desactivar la previsualización

    public function mount()
    {
        // Cargar los slides desde la base de datos
        $this->slides = Slide::all()->toArray();
    }

    public function updatedImage()
    {
        $this->validate([
            'image' => 'image|max:2048',
        ]);
        $this->preview = $this->image->temporaryUrl();
    }

    public function addSlide()
    {
        $this->validate([
            'image' => 'required|image|max:1024',
            'imageLink' => 'nullable|url',
        ]);

        $path = $this->image->store('uploads', 'public');

        // Guardar en la base de datos
        $slide = Slide::create([
            'image_path' => Storage::url($path),
            'image_link' => $this->imageLink,
        ]);

        // Actualizar lista de slides
        $this->slides[] = $slide->toArray();

        // Resetear campos
        session()->flash('message', 'Imagen añadida al slider.');
        $this->reset('image', 'preview', 'imageLink');
    }

    public function removeSlide($index)
    {
        $slide = Slide::find($this->slides[$index]['id']);

        if ($slide) {
            // Eliminar imagen del almacenamiento
            Storage::delete(str_replace('/storage/', '', $slide->image_path));

            // Eliminar de la base de datos
            $slide->delete();
        }

        // Recargar los slides desde la base de datos
        $this->slides = Slide::all()->toArray();
    }

    public function togglePreview()
    {
        $this->previewMode = !$this->previewMode;
    }

    public function render()
    {
        return view('livewire.slider', [
            'previewMode' => $this->previewMode,
        ]);
    }
}
