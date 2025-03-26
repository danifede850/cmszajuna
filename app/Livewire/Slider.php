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
    public $previewMode = false;
    public $currentSlide = 0;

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
            'image' => 'required|image|max:2048',
            'imageLink' => 'nullable|url',
        ]);

        $path = $this->image->store('uploads', 'public');

        // Guardar en la base de datos - guardamos la ruta relativa
        $slide = Slide::create([
            'image_path' => 'storage/' . $path,  // Guardamos la ruta relativa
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
            // Eliminar imagen del almacenamiento - ajustamos la ruta
            Storage::delete('public/' . str_replace('storage/', '', $slide->image_path));

            // Eliminar de la base de datos
            $slide->delete();
        }

        // Recargar los slides desde la base de datos
        $this->slides = Slide::all()->toArray();
        
        // Ajustar el currentSlide si es necesario
        if ($this->currentSlide >= count($this->slides)) {
            $this->currentSlide = max(0, count($this->slides) - 1);
        }
    }

    public function togglePreview()
    {
        $this->previewMode = !$this->previewMode;
        $this->currentSlide = 0;
        $this->dispatch('preview-toggled');
    }

    public function nextSlide()
    {
        if (count($this->slides) > 1) {
            $this->currentSlide = ($this->currentSlide + 1) % count($this->slides);
        }
    }

    public function previousSlide()
    {
        if (count($this->slides) > 1) {
            $this->currentSlide = ($this->currentSlide - 1 + count($this->slides)) % count($this->slides);
        }
    }

    public function goToSlide($index)
    {
        if ($index >= 0 && $index < count($this->slides)) {
            $this->currentSlide = $index;
        }
    }

    public function render()
    {
        return view('livewire.slider');
    }
}
