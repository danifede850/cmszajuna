<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;

class IconText extends Component
{
    use WithFileUploads;

    public $content;
    
    // Propiedades para edición
    public $description;
    public $image;
    public $textColor;
    public $colspan;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $hasChanges = false;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';

    public function mount()
    {
        // Asegurar que $content es un array
        if (!is_array($this->content)) {
            $this->content = [];
        }
        
        // Asegurar que tiene un ID único
        if (!isset($this->content['id'])) {
            $this->content['id'] = random_int(10000000, 99999999);
        }
        
        // Asegurar que tiene un tipo
        if (!isset($this->content['type'])) {
            $this->content['type'] = 'icon-text';
        }
        
        // Inicializar valores por defecto
        $this->content['description'] = $this->content['description'] ?? '';
        $this->content['image'] = $this->content['image'] ?? '';
        $this->content['textColor'] = $this->content['textColor'] ?? '#374151';
        $this->colspan = $this->content['colspan'] ?? 3;
        
        // Cargar valores en las propiedades de edición
        $this->description = $this->content['description'];
        $this->image = $this->content['image'];
        $this->textColor = $this->content['textColor'];
        
        // Inicializar arrays
        $this->files = [];
        $this->directories = [];
        
        // Inicializar gestor de archivos
        try {
            $this->refreshFiles();
        } catch (\Exception $e) {
            // Si hay error, mantener arrays vacíos
            $this->files = [];
            $this->directories = [];
        }
    }
    
    public function updatedDescription()
    {
        $this->content['description'] = $this->description;
        $this->hasChanges = true;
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
        $this->content['image'] = $url;
        $this->hasChanges = true;
    }

    public function updatedImage()
    {
        if ($this->image && is_object($this->image)) {
            // Es un archivo subido
            $this->validate([
                'image' => 'required|mimes:jpg,jpeg,png,gif,webp,svg|max:5120',
            ]);

            $imagePath = FileUpload::storeWithOriginalName($this->image, 'images', 'public');
            $this->content['image'] = request()->getSchemeAndHttpHost() . '/storage/' . $imagePath;
            $this->hasChanges = true;
        } elseif (is_string($this->image)) {
            // Es una URL o string
            $this->content['image'] = $this->image;
            $this->hasChanges = true;
        }
    }
    
    public function updatedTextColor()
    {
        $this->content['textColor'] = $this->textColor;
        $this->hasChanges = true;
    }
    
    public function updateColspan()
    {
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > 12) $this->colspan = 12;
        
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->validate([
            'description' => 'required|string',
            'textColor' => 'required|string',
        ]);
        
        // Actualizar el contenido local
        $this->content['description'] = $this->description;
        $this->content['textColor'] = $this->textColor;
        $this->content['colspan'] = $this->colspan;
        
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'description' => $this->description,
            'image' => $this->content['image'], // Usar la imagen del contenido
            'textColor' => $this->textColor,
            'colspan' => $this->colspan
        ]);
        
        $this->hasChanges = false;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.icon-text');
    }
} 