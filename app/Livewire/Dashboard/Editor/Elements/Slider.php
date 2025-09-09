<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;

class Slider extends Component
{
    use WithFileUploads;
    
    public $content;
    public $parentId;
    public $pageId;
    public $image;
    public $alt;
    public $redirect;
    public $colspan;
    public $editingIndex = null;
    public $hasChanges = false;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    public function mount()
    {
        if (!isset($this->content['slides'])) {
            $this->content['slides'] = [];
        }
        
        $this->colspan = $this->content['colspan'] ?? 1;
        $this->refreshFiles();
    }
    
    public function refreshFiles()
    {
        $this->files = [];
        $this->directories = [];
        
        try {
            $contents = Storage::disk($this->disk)->files($this->currentPath);
            $directories = Storage::disk($this->disk)->directories($this->currentPath);
            
            // Procesar archivos (sólo imágenes)
            foreach ($contents as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                try {
                    $extension = pathinfo($path, PATHINFO_EXTENSION);
                    
                    // Solo procesamos imágenes
                    $validExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                    if (!in_array(strtolower($extension), $validExtensions)) {
                        continue;
                    }
                    
                    $fileUrl = '';
                    // Solo generar URL si el disco es público
                    if ($this->disk === 'public') {
                        $fileUrl = Storage::disk($this->disk)->url($path);
                    }
                    
                    $this->files[] = [
                        'name' => basename($path),
                        'path' => $path,
                        'url' => $fileUrl,
                    ];
                } catch (\Exception $e) {
                    continue;
                }
            }
            
            // Procesar directorios
            foreach ($directories as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                $this->directories[] = [
                    'name' => basename($path),
                    'path' => $path,
                ];
            }
        } catch (\Exception $e) {
            if (!empty($this->currentPath)) {
                $this->currentPath = '';
                $this->refreshFiles();
            }
        }
    }
    
    public function navigateTo($path)
    {
        $this->currentPath = $path;
        $this->refreshFiles();
    }
    
    public function goToParentDirectory()
    {
        if (empty($this->currentPath)) {
            return;
        }
        
        $parentPath = Str::beforeLast($this->currentPath, '/');
        $this->navigateTo($parentPath);
    }
    
    public function selectImageFromManager($url)
    {
        $this->selectedImageFromManager = $url;
        $this->showFileManager = false;
    }
    
    public function addSlide()
    {
        $this->validate([
            'image' => 'nullable|image|max:2048',
            'alt' => 'nullable|string',
            'redirect' => 'nullable|string',
        ]);
        
        $imagePath = null;
        
        if ($this->image) {
            $storedPath = FileUpload::storeWithOriginalName($this->image, 'slider', 'public');
            $imagePath = Storage::url($storedPath);
        } elseif ($this->selectedImageFromManager) {
            $imagePath = $this->selectedImageFromManager;
        }
        
        if (!$imagePath) {
            session()->flash('error', 'Debes seleccionar una imagen para el slider');
            return;
        }
        
        $this->content['slides'][] = [
            'id' => uniqid(),
            'image' => $imagePath,
            'alt' => $this->alt,
            'redirect' => $this->redirect,
        ];
        
        $this->reset(['image', 'alt', 'redirect', 'selectedImageFromManager']);
        $this->hasChanges = true;
    }
    
    public function editSlide($index)
    {
        $this->editingIndex = $index;
        $slide = $this->content['slides'][$index];
        $this->alt = $slide['alt'];
        $this->redirect = $slide['redirect'];
    }
    
    public function updateSlide()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'image' => 'nullable|image|max:2048',
            'alt' => 'nullable|string',
            'redirect' => 'nullable|string',
        ]);
        
        $slide = &$this->content['slides'][$this->editingIndex];
        
        if ($this->image) {
            $storedPath = FileUpload::storeWithOriginalName($this->image, 'slider', 'public');
            $slide['image'] = Storage::url($storedPath);
        } elseif ($this->selectedImageFromManager) {
            $slide['image'] = $this->selectedImageFromManager;
        }
        
        $slide['alt'] = $this->alt;
        $slide['redirect'] = $this->redirect;
        
        $this->reset(['image', 'alt', 'redirect', 'editingIndex', 'selectedImageFromManager']);
        $this->hasChanges = true;
    }
    
    public function removeSlide($index)
    {
        array_splice($this->content['slides'], $index, 1);
        $this->hasChanges = true;
    }
    
    public function moveSlideUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['slides'][$index];
        $this->content['slides'][$index] = $this->content['slides'][$index - 1];
        $this->content['slides'][$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveSlideDown($index)
    {
        if ($index >= count($this->content['slides']) - 1) return;
        
        $temp = $this->content['slides'][$index];
        $this->content['slides'][$index] = $this->content['slides'][$index + 1];
        $this->content['slides'][$index + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
        public function updateColspan()
    {
        $maxColspan = $this->getMaxColspanFromParent();
        
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > $maxColspan) {
            $this->colspan = $maxColspan;
            session()->flash('colspan-warning', "El ancho se ha limitado a {$maxColspan} columnas para evitar desbordamiento en la sección.");
        }
        
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        // Enviar todos los cambios de una sola vez
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'slides' => $this->content['slides'], 
            'colspan' => $this->colspan
        ]);
        
        // Reiniciar estado de cambios
        $this->hasChanges = false;
        
    }
    
    
    public function getMaxColspanFromParent()
    {
        // Valor conservador para evitar desbordamiento
        return 6;
    }
    
    public function getValidColspan()
    {
        $maxColspan = $this->getMaxColspanFromParent();
        return min($this->content['colspan'] ?? 1, $maxColspan);
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.slider');
    }
}
