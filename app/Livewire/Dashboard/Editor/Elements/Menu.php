<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Menu extends Component
{
    use WithFileUploads;
    
    public $content;
    public $icon;
    public $title;
    public $redirect;
    public $colspan;
    public $hoverColor;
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
            $this->content['items'] = [];
        }
        
        $this->colspan = $this->content['colspan'] ?? 1;
        $this->hoverColor = $this->content['hoverColor'] ?? '#39a900';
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
    }
    
    public function addItem()
    {
        $this->validate([
            'icon' => 'nullable|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',
            'title' => 'required|string',
            'redirect' => 'nullable|string',
        ]);
        
        $iconPath = null;
        
        if ($this->icon) {
            $this->icon->store('menu', 'public');
            $storedPath = $this->icon->store('menu', 'public');
        $iconPath = request()->getSchemeAndHttpHost() . '/storage/' . $storedPath;
        } elseif ($this->selectedImageFromManager) {
            $iconPath = $this->selectedImageFromManager;
        }
        
        if (!$iconPath) {
            session()->flash('error', 'Debes seleccionar una imagen para el icono');
            return;
        }
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'icon' => $iconPath,
            'title' => $this->title,
            'redirect' => $this->redirect,
        ];
        
        $this->reset(['icon', 'title', 'redirect', 'selectedImageFromManager']);
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->title = $item['title'];
        $this->redirect = $item['redirect'] ?? '';
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'icon' => 'nullable|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',
            'title' => 'required|string',
            'redirect' => 'nullable|string',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        
        if ($this->icon) {
            $this->icon->store('menu', 'public');
            $storedPath = $this->icon->store('menu', 'public');
            $item['icon'] = request()->getSchemeAndHttpHost() . '/storage/' . $storedPath;
        } elseif ($this->selectedImageFromManager) {
            $item['icon'] = $this->selectedImageFromManager;
        }
        
        $item['title'] = $this->title;
        $item['redirect'] = $this->redirect;
        
        $this->reset(['icon', 'title', 'redirect', 'editingIndex', 'selectedImageFromManager']);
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
    
    public function updateHoverColor()
    {
        $this->content['hoverColor'] = $this->hoverColor;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        // Enviar todos los cambios de una sola vez
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'], 
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor
        ]);
        
        // Reiniciar estado de cambios
        $this->hasChanges = false;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.menu');
    }
}
