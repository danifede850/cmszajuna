<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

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
        // Inicializar con un array vacío de slides (solo en memoria)
        $this->slides = [];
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

        // Guardar la imagen en una carpeta específica para el slider (temporal)
        $path = $this->image->store('slider/temp', 'public');

        // Create a unique ID for this slide
        $slideId = uniqid();
        
        // Add to slides array (in memory only)
        $this->slides[] = [
            'id' => $slideId,
            'image_path' => 'storage/' . $path,
            'original_path' => $path, // Guardar la ruta original para borrar el archivo después
            'image_link' => $this->imageLink,
        ];

        // Reset fields
        session()->flash('message', 'Imagen añadida al slider.');
        $this->reset('image', 'preview', 'imageLink');
    }

    public function removeSlide($index)
    {
        if (isset($this->slides[$index])) {
            // Eliminar el archivo de imagen del almacenamiento
            if (isset($this->slides[$index]['original_path'])) {
                Storage::disk('public')->delete($this->slides[$index]['original_path']);
            }
            
            // Remove from array
            array_splice($this->slides, $index, 1);
            
            // Adjust currentSlide if needed
            if ($this->currentSlide >= count($this->slides)) {
                $this->currentSlide = max(0, count($this->slides) - 1);
            }
            
            session()->flash('message', 'Imagen eliminada del slider.');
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

    // Alias para mantener compatibilidad con el componente frontend
    public function prevSlide()
    {
        $this->previousSlide();
    }

    public function goToSlide($index)
    {
        if ($index >= 0 && $index < count($this->slides)) {
            $this->currentSlide = $index;
        }
    }

    public function updateSlidesOrder($slideIds)
    {
        // Reorganize slides array based on new order
        $orderedSlides = [];
        
        foreach ($slideIds as $idOrTemp) {
            // Check if it's a temporary ID (starting with 'temp-')
            if (strpos($idOrTemp, 'temp-') === 0) {
                $index = intval(str_replace('temp-', '', $idOrTemp));
                if (isset($this->slides[$index])) {
                    $orderedSlides[] = $this->slides[$index];
                }
            } else {
                // Find by ID
                foreach ($this->slides as $slide) {
                    if ($slide['id'] == $idOrTemp) {
                        $orderedSlides[] = $slide;
                        break;
                    }
                }
            }
        }
        
        // Update slides array if all slides are accounted for
        if (count($orderedSlides) === count($this->slides)) {
            $this->slides = $orderedSlides;
            session()->flash('message', 'Orden actualizado.');
        }
    }
    
    public function saveOrder()
    {
        // Solo mostrar un mensaje de confirmación (sin guardar nada)
        session()->flash('message', 'Orden guardado correctamente (solo en memoria).');
    }
    
    // Método que se ejecuta cuando el componente se destruye
    public function dehydrate()
    {
        // No hacemos nada aquí, lo que significa que los slides no se guardarán entre sesiones
    }

    public function render()
    {
        return view('livewire.slider');
    }
}
