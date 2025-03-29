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
    
    // File where we'll store slides data
    protected $slidesFilePath = 'slider/slides.json';

    public function mount()
    {
        // Load slides from JSON file
        $this->loadSlides();
    }

    protected function loadSlides()
    {
        if (Storage::disk('public')->exists($this->slidesFilePath)) {
            $this->slides = json_decode(Storage::disk('public')->get($this->slidesFilePath), true) ?: [];
        } else {
            $this->slides = [];
        }
    }

    protected function saveSlides()
    {
        // Create the directory if it doesn't exist
        Storage::disk('public')->makeDirectory(dirname($this->slidesFilePath), 0755, true, true);
        
        // Save slides to JSON file
        Storage::disk('public')->put($this->slidesFilePath, json_encode($this->slides));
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

        // Create a unique ID for this slide
        $slideId = uniqid();
        
        // Add to slides array
        $this->slides[] = [
            'id' => $slideId,
            'image_path' => 'storage/' . $path,
            'image_link' => $this->imageLink,
        ];

        // Save slides to file
        $this->saveSlides();

        // Reset fields
        session()->flash('message', 'Imagen añadida al slider.');
        $this->reset('image', 'preview', 'imageLink');
    }

    public function removeSlide($index)
    {
        if (isset($this->slides[$index])) {
            // Delete the image file
            Storage::delete('public/' . str_replace('storage/', '', $this->slides[$index]['image_path']));
            
            // Remove from array
            array_splice($this->slides, $index, 1);
            
            // Save updated slides
            $this->saveSlides();
            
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
            session()->flash('message', 'Orden actualizado. Haga clic en "Guardar Orden" para guardar permanentemente.');
        }
    }
    
    public function saveOrder()
    {
        // Save current slides order
        $this->saveSlides();
        session()->flash('message', 'Orden guardado correctamente.');
    }

    public function render()
    {
        return view('livewire.slider');
    }
}
