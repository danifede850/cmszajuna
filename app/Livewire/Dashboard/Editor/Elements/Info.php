<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Info extends Component
{
    use WithFileUploads;
    
    public $content;
    public $image;
    public $title;
    public $description;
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
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            // If no items exist, convert current content to first item
            if (isset($this->content['title']) || isset($this->content['description']) || isset($this->content['imageUrl'])) {
                $this->content['items'] = [
                    [
                        'id' => uniqid(),
                        'title' => $this->content['title'] ?? '¿Qué es English Does Work?',
                        'description' => $this->content['description'] ?? 'Es el programa de formación de inglés virtual que ofrece el SENA, una alternativa en línea cuyo, objetivo principal es llegar a todas las regiones del país y fortalecer las habilidades lingüísticas y comunicativas en inglés de los colombianos.',
                        'imageUrl' => $this->content['imageUrl'] ?? '',
                    ]
                ];
            } else {
                $this->content['items'] = [];
            }
        } else {
            // Asegurar que cada item tenga la clave 'description'
            foreach ($this->content['items'] as &$item) {
                if (!isset($item['description'])) {
                    $item['description'] = 'Es el programa de formación de inglés virtual que ofrece el SENA, una alternativa en línea cuyo, objetivo principal es llegar a todas las regiones del país y fortalecer las habilidades lingüísticas y comunicativas en inglés de los colombianos.';
                }
            }
        }
        
        $this->content['icon'] = $this->content['icon'] ?? 'info';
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
                        $fileUrl = asset('storage/' . $path);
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
    
    public function addItem()
    {
        $this->validate([
            'image' => 'nullable|image|max:2048',
            'title' => 'required|string',
            'description' => 'required|string',
        ]);
        
        $imageUrl = '';
        if ($this->image) {
            $this->image->store('images', 'public');
            $imageUrl = asset('storage/images/' . $this->image->hashName());
        } elseif ($this->selectedImageFromManager) {
            $imageUrl = $this->selectedImageFromManager;
        }
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'title' => $this->title,
            'description' => $this->description,
            'imageUrl' => $imageUrl,
        ];
        
        $this->reset(['image', 'title', 'description', 'selectedImageFromManager']);
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->title = $item['title'];
        $this->description = $item['description'];
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'image' => 'nullable|image|max:2048',
            'title' => 'required|string',
            'description' => 'required|string',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        
        if ($this->image) {
            $this->image->store('images', 'public');
            $item['imageUrl'] = asset('storage/images/' . $this->image->hashName());
        } elseif ($this->selectedImageFromManager) {
            $item['imageUrl'] = $this->selectedImageFromManager;
        }
        
        $item['title'] = $this->title;
        $item['description'] = $this->description;
        
        $this->reset(['image', 'title', 'description', 'editingIndex', 'selectedImageFromManager']);
        $this->hasChanges = true;
    }
    
    public function removeItem($index)
    {
        array_splice($this->content['items'], $index, 1);
        $this->hasChanges = true;
    }
    
    public function moveItemUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index - 1];
        $this->content['items'][$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveItemDown($index)
    {
        if ($index >= count($this->content['items']) - 1) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index + 1];
        $this->content['items'][$index + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function updateColspan()
    {
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'], 
            'colspan' => $this->colspan
        ]);
        
        $this->hasChanges = false;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.info');
    }
} 