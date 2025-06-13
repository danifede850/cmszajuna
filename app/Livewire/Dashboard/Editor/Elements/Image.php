<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Image extends Component
{
    use WithFileUploads;

    public $content;
    public $src;
    public $alt;
    public $redirect;
    public $colspan;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $hasChanges = false;
    
    // Propiedades para el tamaño personalizado
    public $width;
    public $widthUnit;
    public $height;
    public $heightUnit;
    public $useCustomSize;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';

    public function mount()
    {
        $this->alt = $this->content['alt'] ?? '';
        $this->redirect = $this->content['redirect'] ?? '';
        $this->colspan = $this->content['colspan'] ?? 12;
        
        // Inicializar propiedades de tamaño
        $this->width = $this->content['width'] ?? '';
        $this->widthUnit = $this->content['widthUnit'] ?? 'px';
        $this->height = $this->content['height'] ?? '';
        $this->heightUnit = $this->content['heightUnit'] ?? 'px';
        $this->useCustomSize = $this->content['useCustomSize'] ?? false;
        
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
                        $fileUrl = request()->getSchemeAndHttpHost() . '/storage/' . $path;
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
        $this->content['src'] = $url;
        $this->hasChanges = true;
    }

    public function updatedSrc()
    {
        $this->validate([
            'src' => 'required|mimes:jpg,jpeg,png,gif,webp,svg|max:5120',
        ]);

        $imagePath = $this->src->store('images', 'public');
        $this->content['src'] = request()->getSchemeAndHttpHost() . '/storage/' . $imagePath;
        $this->hasChanges = true;
    }

    public function updateColspan()
    {
        $this->validate([
            'colspan' => 'required|integer|min:1|max:12',
        ]);
        
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function updateSize()
    {
        $this->hasChanges = true;
    }

    public function saveChanges()
    {
        $this->validate([
            'alt' => 'nullable|string',
            'redirect' => 'nullable|string',
            'colspan' => 'required|integer|min:1|max:12',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'widthUnit' => 'nullable|string|in:px,%,rem,em,vw,vh',
            'heightUnit' => 'nullable|string|in:px,%,rem,em,vw,vh',
        ]);
        
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'src' => $this->content['src'],
            'alt' => $this->alt,
            'redirect' => $this->redirect,
            'colspan' => $this->colspan,
            'width' => $this->width,
            'widthUnit' => $this->widthUnit,
            'height' => $this->height,
            'heightUnit' => $this->heightUnit,
            'useCustomSize' => $this->useCustomSize,
        ]);
        
        $this->hasChanges = false;
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.image');
    }
}
